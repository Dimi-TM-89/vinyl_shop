<div>
    <x-slot:title>iTunes</x-slot:title>
    <x-slot:description>The most played albums and songs on iTunes</x-slot:description>

    {{-- Filter section --}}
    <div class="flex flex-col md:flex-row md:items-end gap-4 mb-4">
        <div class="flex-1">
            <h2 class="text-xl italic mb-2">Top {{ $limit }} {{ strtolower($this::TYPES[$type] ?? 'albums') }} - {{ $this::COUNTRIES[$country] ?? strtoupper($country) }}</h2>
            @if($this->feed['updated'])
                <p class="text-sm text-zinc-500">Last updated: {{ $this->feed['updated']->format('F d Y') }}</p>
            @endif
        </div>
        <div class="grid grid-cols-3 gap-4 md:w-[32rem]">
            <flux:select wire:model.live="country" label="Country">
                @foreach($this::COUNTRIES as $code => $name)
                    <flux:select.option value="{{ $code }}">{{ $name }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:select wire:model.live="limit" label="Number of items">
                @foreach($this::LIMITS as $value)
                    <flux:select.option value="{{ $value }}">{{ $value }} items</flux:select.option>
                @endforeach
            </flux:select>
            <flux:select wire:model.live="type" label="Type">
                @foreach($this::TYPES as $value => $label)
                    <flux:select.option value="{{ $value }}">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
    </div>

    <flux:separator variant="subtle" class="my-4"/>

    {{-- Loading indicator while the iTunes API is being called --}}
    <div wire:loading.flex class="items-center gap-2 p-3 my-4 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800">
        <flux:icon.loading class="size-5"/>
        <p>Loading iTunes ...</p>
    </div>

    <div wire:loading.remove>
        @if($this->feed['error'])
            <x-itf.alert variant="error">{{ $this->feed['error'] }}</x-itf.alert>
        @endif

        <div class="@container">
            <div class="grid grid-cols-1 @4xl:grid-cols-2 @7xl:grid-cols-3 gap-8 mt-8">
                @foreach($this->feed['items'] as $item)
                    <div
                        wire:key="{{ $item['id'] }}"
                        class="flex border border-zinc-200 dark:border-zinc-700 shadow-md rounded-lg overflow-hidden">
                        <img class="w-40 h-40 border-r border-zinc-200 dark:border-zinc-700 object-cover"
                             src="{{ str_replace('100x100bb', '300x300bb', $item['artworkUrl100'] ?? '') }}"
                             alt="{{ $item['name'] }}"
                             title="{{ $item['name'] }}"/>
                        <div class="flex-1 flex flex-col min-w-0">
                            <div class="flex-1 p-4">
                                <p class="text-lg font-medium truncate">{{ $item['artistName'] }}</p>
                                <p class="text-sm italic pb-2">{{ $item['name'] }}</p>
                                <p class="italic font-thin text-right">
                                    {{ collect($item['genres'] ?? [])->pluck('name')->reject(fn ($name) => $name === 'Music')->join(', ') }}
                                </p>
                            </div>
                            <div
                                class="flex items-center justify-between border-t border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800 px-4 py-2">
                                <div class="flex-1 text-sm">
                                    @isset($item['releaseDate'])
                                        Released: {{ \Illuminate\Support\Carbon::parse($item['releaseDate'])->format('d/m/Y') }}
                                    @endisset
                                </div>
                                <flux:button
                                    href="{{ $item['url'] }}" target="_blank"
                                    icon="arrow-top-right-on-square" tooltip="Open in Apple Music" variant="subtle"
                                    class="border border-zinc-200 dark:border-zinc-700"/>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
