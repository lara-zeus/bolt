<x-filament-widgets::widget>
    <x-filament::section>
        <div class="text-center font-semibold">
            {{ __('zeus-bolt::messages.collection_warning_1') }}
            <span class="text-primary-600">
                {{ $record !== null ? \LaraZeus\Bolt\BoltPlugin::getModel('Field')::whereJsonContains('options->dataSource', (string) $record->getKey())->count() : 0 }}
            </span>
            {{ __('zeus-bolt::messages.collection_warning_2') }}
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
