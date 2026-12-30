<?php

use LaraZeus\Bolt\Fields\Classes\TextInput;
use LaraZeus\Bolt\Livewire\FillForms;
use LaraZeus\Bolt\Models\Field;
use LaraZeus\Bolt\Models\Form;
use LaraZeus\Bolt\Models\Response;
use LaraZeus\Bolt\Models\Section;
use LaraZeus\Bolt\Tests\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Livewire\livewire;

it('forbids guest submission via store() when require-login is enabled', function () {
    auth()->logout();

    $form = Form::factory()->create([
        'is_active' => true,
        'start_date' => null,
        'end_date' => null,
        'options' => ['require-login' => true],
    ]);
    $section = Section::factory()->create(['form_id' => $form->id]);
    $field = Field::factory()->create([
        'section_id' => $section->id,
        'type' => '\\' . TextInput::class,
    ]);

    livewire(FillForms::class, ['slug' => $form->slug])
        ->assertSee(__('zeus-bolt::messages.login_required'))
        ->set('zeusData.' . $field->id, 'hello')
        ->call('store')
        ->assertForbidden();

    expect(Response::where('form_id', $form->id)->count())->toBe(0);
});

it('forbids submission via store() outside the form date window', function () {
    $form = Form::factory()->create([
        'is_active' => true,
        'start_date' => now()->subDays(6),
        'end_date' => now()->subDay(),
    ]);
    $section = Section::factory()->create(['form_id' => $form->id]);
    $field = Field::factory()->create([
        'section_id' => $section->id,
        'type' => '\\' . TextInput::class,
    ]);

    livewire(FillForms::class, ['slug' => $form->slug])
        ->assertSee(__('zeus-bolt::messages.date_not_available'))
        ->set('zeusData.' . $field->id, 'hello')
        ->call('store')
        ->assertForbidden();

    expect(Response::where('form_id', $form->id)->count())->toBe(0);
});

it('forbids duplicate submission via store() when one-entry-per-user is enabled', function () {
    $user = User::query()->firstOrFail();
    actingAs($user);

    $form = Form::factory()->create([
        'is_active' => true,
        'start_date' => null,
        'end_date' => null,
        'options' => [
            'require-login' => true,
            'one-entry-per-user' => true,
        ],
    ]);
    $section = Section::factory()->create(['form_id' => $form->id]);
    $field = Field::factory()->create([
        'section_id' => $section->id,
        'type' => '\\' . TextInput::class,
    ]);

    Response::create([
        'form_id' => $form->id,
        'user_id' => $user->id,
        'status' => 'NEW',
        'notes' => '',
    ]);

    livewire(FillForms::class, ['slug' => $form->slug])
        ->assertSee(__('zeus-bolt::messages.one_entry_per_user'))
        ->set('zeusData.' . $field->id, 'second attempt')
        ->call('store')
        ->assertForbidden();

    expect(Response::where('form_id', $form->id)->count())->toBe(1);
});

it('forbids submission via store() if form is deactivated after mount', function () {
    $form = Form::factory()->create([
        'is_active' => true,
        'start_date' => null,
        'end_date' => null,
    ]);
    $section = Section::factory()->create(['form_id' => $form->id]);
    $field = Field::factory()->create([
        'section_id' => $section->id,
        'type' => '\\' . TextInput::class,
    ]);

    $component = livewire(FillForms::class, ['slug' => $form->slug])
        ->set('zeusData.' . $field->id, 'late submission');

    $form->update(['is_active' => false]);

    $component->call('store')
        ->assertForbidden();

    expect(Response::where('form_id', $form->id)->count())->toBe(0);
});

it('returns false from onePerUser() for guests without throwing', function () {
    auth()->logout();

    $form = Form::factory()->create([
        'options' => [
            'require-login' => true,
            'one-entry-per-user' => true,
        ],
    ]);

    expect($form->onePerUser())->toBeFalse();
});
