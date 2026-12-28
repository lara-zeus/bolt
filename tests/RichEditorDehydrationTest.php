<?php

use LaraZeus\Bolt\Fields\Classes\RichEditor;
use LaraZeus\Bolt\Filament\Resources\FormResource\Pages\EditForm;
use LaraZeus\Bolt\Models\Field;
use LaraZeus\Bolt\Models\FieldResponse;
use LaraZeus\Bolt\Models\Form;
use LaraZeus\Bolt\Models\Response;
use LaraZeus\Bolt\Models\Section;

use function Pest\Livewire\livewire;

function createBoltFormWithRichEditorData(array $attributes = []): Form
{
    $form = Form::factory()->create($attributes);
    $section = Section::factory()->create(['form_id' => $form->id]);
    Field::factory()->create(['section_id' => $section->id]);

    return $form;
}

it('saves empty rich editor fields as null without throwing TypeError in Filament v5', function () {
    $form = createBoltFormWithRichEditorData([
        'details' => '<p>Old details</p>',
        'options' => [
            'confirmation-message' => '<p>Old confirmation</p>',
        ],
    ]);

    livewire(EditForm::class, ['record' => $form->getRouteKey()])
        ->set('data.details', [
            'type' => 'doc',
            'content' => [
                ['type' => 'paragraph'],
            ],
        ])
        ->set('data.options.confirmation-message', [
            'type' => 'doc',
            'content' => [
                ['type' => 'paragraph'],
            ],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $form->refresh();

    expect($form->details)->toBeEmpty()
        ->and($form->options['confirmation-message'] ?? null)->toBeNull();
});

it('saves non-empty TipTap array rich editor fields without throwing TypeError in Filament v5', function () {
    $form = createBoltFormWithRichEditorData([
        'details' => null,
        'options' => [
            'confirmation-message' => null,
        ],
    ]);

    livewire(EditForm::class, ['record' => $form->getRouteKey()])
        ->fillForm([
            'details' => [
                'type' => 'doc',
                'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Updated form details'],
                        ],
                    ],
                ],
            ],
            'options.confirmation-message' => [
                'type' => 'doc',
                'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Thanks for submitting!'],
                        ],
                    ],
                ],
            ],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $form->refresh();

    expect($form->details)->toContain('Updated form details')
        ->and($form->options['confirmation-message'] ?? null)->toContain('Thanks for submitting!');
});

it('saves empty and non-empty HTML string rich editor fields', function () {
    $form = createBoltFormWithRichEditorData([
        'details' => '<p>Old details</p>',
        'options' => [
            'confirmation-message' => '<p>Old confirmation</p>',
        ],
    ]);

    livewire(EditForm::class, ['record' => $form->getRouteKey()])
        ->fillForm([
            'details' => '<p>   </p>',
            'options.confirmation-message' => '<p>HTML confirmation</p>',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $form->refresh();

    expect($form->details)->toBeEmpty()
        ->and($form->options['confirmation-message'] ?? null)->toContain('HTML confirmation');
});

it('handles null rich editor fields safely on save', function () {
    $form = createBoltFormWithRichEditorData([
        'details' => '<p>Old details</p>',
        'options' => [
            'confirmation-message' => '<p>Old confirmation</p>',
        ],
    ]);

    livewire(EditForm::class, ['record' => $form->getRouteKey()])
        ->fillForm([
            'details' => null,
            'options.confirmation-message' => null,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $form->refresh();

    expect($form->details)->toBeEmpty()
        ->and($form->options['confirmation-message'] ?? null)->toBeNull();
});

it('renders TipTap document arrays safely in RichEditor field getResponse', function () {
    $field = new Field(['options' => []]);
    $response = new FieldResponse;
    $response->setAttribute('response', [
        'type' => 'doc',
        'content' => [
            [
                'type' => 'paragraph',
                'content' => [
                    ['type' => 'text', 'text' => 'Rich text content'],
                ],
            ],
        ],
    ]);

    expect((new RichEditor)->getResponse($field, $response))
        ->toContain('Rich text content');
});

it('renders TipTap document arrays safely in the submitted confirmation view', function () {
    $form = Form::factory()->make([
        'options' => [
            'confirmation-message' => [
                'type' => 'doc',
                'content' => [
                    [
                        'type' => 'paragraph',
                        'content' => [
                            ['type' => 'text', 'text' => 'Saved from TipTap'],
                        ],
                    ],
                ],
            ],
        ],
    ]);

    $rendered = view('zeus::themes.zeus.bolt.submitted', [
        'zeusForm' => $form,
        'extensionData' => ['response' => new Response],
    ])->render();

    expect($rendered)->toContain('Saved from TipTap');
});
