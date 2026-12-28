<div>
    <div class="max-w-4xl mx-auto px-4">
        <x-filament::section>
            @if(!empty($zeusForm->options['confirmation-message']))
                @php
                    $confirmationMessage = $zeusForm->options['confirmation-message'];
                    $confirmationHtml = is_array($confirmationMessage)
                        ? \Filament\Forms\Components\RichEditor\RichContentRenderer::make($confirmationMessage)->toHtml()
                        : (is_string($confirmationMessage) ? str($confirmationMessage)->sanitizeHtml()->toString() : '');
                @endphp
                <span class="text-md text-gray-600">
                    {!! $confirmationHtml !!}
                </span>
            @else
                <span class="text-md text-gray-600">
                    {{ __('zeus-bolt::messages.the_form') }}
                    <span class="font-semibold">{{ $zeusForm->name ?? '' }}</span>
                    {{ __('zeus-bolt::messages.submitted_successfully') }}.
                </span>
            @endif

                {!! \LaraZeus\Bolt\Facades\Extensions::init($zeusForm, 'SubmittedRender', [
                    'extensionData' => $extensionData['extInfo']['itemId'] ?? 0,
                    'response' => $extensionData['response'],
                ]) !!}

        </x-filament::section>
    </div>
</div>
