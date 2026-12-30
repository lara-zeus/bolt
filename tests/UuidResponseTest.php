<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use LaraZeus\Bolt\BoltPlugin;
use LaraZeus\Bolt\Filament\Resources\FormResource;
use LaraZeus\Bolt\Filament\Resources\FormResource\Pages\ViewResponse;
use LaraZeus\Bolt\Livewire\ShowEntry;
use LaraZeus\Bolt\Models\Form;
use LaraZeus\Bolt\Tests\Fixtures\UuidResponse;
use LaraZeus\Bolt\Tests\Models\User;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function () {
    Schema::create('bolt_uuid_responses', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->foreignId('form_id')->constrained(config('zeus-bolt.table-prefix') . 'forms');
        $table->foreignId('user_id')->nullable()->constrained('users');
        $table->string('status')->default('NEW');
        $table->text('notes')->nullable();
        $table->integer('extension_item_id')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });

    config()->set('auth.providers.users.model', User::class);
    config()->set('zeus-bolt.models.Response', UuidResponse::class);
    BoltPlugin::get()->models(['Response' => UuidResponse::class]);
});

it('accepts uuid response ids in ViewResponse page', function () {
    $user = User::query()->first();
    $form = Form::factory()->create(['user_id' => $user->id]);
    $uuid = '01a2c56b-47b4-7c20-8bfb-df3f1c542ef2';

    $response = UuidResponse::create([
        'id' => $uuid,
        'form_id' => $form->id,
        'user_id' => $user->id,
    ]);

    actingAs($user);

    $url = FormResource::getUrl('viewResponse', [
        'record' => $form->slug,
        'responseID' => $response->id,
    ]);

    get($url)->assertSuccessful();

    Livewire::test(ViewResponse::class, [
        'record' => $form->slug,
        'responseID' => $response->id,
    ])
        ->assertSet('responseID', $uuid)
        ->assertOk();
});

it('accepts uuid response ids in ShowEntry component', function () {
    $user = User::query()->first();
    $form = Form::factory()->create(['user_id' => $user->id]);
    $uuid = '01a2c56b-47b4-7c20-8bfb-df3f1c542ef2';

    $response = UuidResponse::create([
        'id' => $uuid,
        'form_id' => $form->id,
        'user_id' => $user->id,
    ]);

    actingAs($user);

    Livewire::test(ShowEntry::class, ['responseID' => $response->id])
        ->assertSet('response.id', $uuid)
        ->assertOk();
});
