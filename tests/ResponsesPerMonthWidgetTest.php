<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use LaraZeus\Bolt\BoltPlugin;
use LaraZeus\Bolt\Filament\Resources\FormResource\Widgets\ResponsesPerMonth;
use LaraZeus\Bolt\Models\Form;
use LaraZeus\Bolt\Models\Response;
use LaraZeus\Bolt\Tests\Fixtures\UuidResponse;
use LaraZeus\Bolt\Tests\Models\User;
use Livewire\Livewire;

it('scopes responses count chart to the current form', function () {
    $user = User::query()->first();
    $formA = Form::factory()->create(['user_id' => $user->id]);
    $formB = Form::factory()->create(['user_id' => $user->id]);

    Response::factory()->count(2)->create([
        'form_id' => $formA->id,
        'user_id' => $user->id,
        'created_at' => now(),
    ]);

    Response::factory()->count(5)->create([
        'form_id' => $formB->id,
        'user_id' => $user->id,
        'created_at' => now(),
    ]);

    $component = Livewire::test(ResponsesPerMonth::class, ['record' => $formA])
        ->set('filter', 'per_year');

    $method = new ReflectionMethod($component->instance(), 'getData');
    $data = $method->invoke($component->instance());

    $total = collect($data['datasets'][0]['data'])->sum();

    expect($total)->toBe(2);
});

it('returns zero counts when record is not set', function () {
    $user = User::query()->first();
    $form = Form::factory()->create(['user_id' => $user->id]);

    Response::factory()->count(3)->create([
        'form_id' => $form->id,
        'user_id' => $user->id,
        'created_at' => now(),
    ]);

    $component = Livewire::test(ResponsesPerMonth::class)
        ->set('filter', 'per_year');

    $method = new ReflectionMethod($component->instance(), 'getData');
    $data = $method->invoke($component->instance());

    $total = collect($data['datasets'][0]['data'])->sum();

    expect($total)->toBe(0);
});

it('scopes responses count chart to the current form when using uuid responses', function () {
    Schema::dropIfExists('bolt_uuid_responses');

    Schema::create('bolt_uuid_responses', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->unsignedBigInteger('form_id');
        $table->unsignedBigInteger('user_id')->nullable();
        $table->string('status')->default('NEW');
        $table->text('notes')->nullable();
        $table->integer('extension_item_id')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });

    config()->set('zeus-bolt.models.Response', UuidResponse::class);
    BoltPlugin::get()->models([
        'Response' => UuidResponse::class,
    ]);

    try {
        $user = User::query()->first();
        $formA = Form::factory()->create(['user_id' => $user->id]);
        $formB = Form::factory()->create(['user_id' => $user->id]);

        UuidResponse::create([
            'form_id' => $formA->id,
            'user_id' => $user->id,
            'created_at' => now(),
        ]);

        UuidResponse::create([
            'form_id' => $formB->id,
            'user_id' => $user->id,
            'created_at' => now(),
        ]);

        UuidResponse::create([
            'form_id' => $formB->id,
            'user_id' => $user->id,
            'created_at' => now(),
        ]);

        $component = Livewire::test(ResponsesPerMonth::class, ['record' => $formA])
            ->set('filter', 'per_year');

        $method = new ReflectionMethod($component->instance(), 'getData');
        $data = $method->invoke($component->instance());

        $total = collect($data['datasets'][0]['data'])->sum();

        expect($total)->toBe(1);
    } finally {
        Schema::dropIfExists('bolt_uuid_responses');
    }
});
