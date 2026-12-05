<div>
    <x-slot:title>Shop</x-slot:title>
    <x-slot:description>Welcome to our shop</x-slot:description>

    {{-- Filter section will go here --}}
    <div class="grid grid-cols-10 gap-4 mb-4">
        {{-- Filter inputs will be added later --}}
        <div class="col-span-10 md:col-span-5 lg:col-span-3">
            <flux:input
                wire:model.live.debounce.500ms="filter"
                icon="magnifying-glass" placeholder="Search artist or title" label="Filter" clearable/>
        </div>
        <div class="col-span-5 md:col-span-3 lg:col-span-2">
            <flux:select
                wire:model.live="genre"
                label="Genre">
                <flux:select.option value="%">All genres</flux:select.option>
                @foreach($this->genres as $g)
                    <flux:select.option value="{{ $g->id }}">
                        {{ $g->name }} ({{ $g->records_count }})
                    </flux:select.option>
                @endforeach
            </flux:select>
        </div>
        <div class="col-span-5 md:col-span-2 lg:col-span-2">
            <flux:select
                wire:model.live="perPage"
                label="Records per page">
                @foreach ([3,6,9,12,15,18,24] as $value)
                    <flux:select.option value="{{ $value }}">{{ $value }}</flux:select.option>
                @endforeach
            </flux:select>
        </div>
        <div class="col-span-10 lg:col-span-3">
            <x-itf.range-slider
                wire:model="price"
                min="{{ $priceMin }}" max="{{ $priceMax }}"
                name="max_price" label="Price ≤" prefix="€"/>
        </div>
    </div>

    <flux:separator variant="subtle" class="my-4"/>

    {{-- Master section: cards with pagination links --}}
    <div class="@container">
        <div class="my-4">{{ $this->records->links() }}</div>
        <div
            wire:transition
            class="grid grid-cols-1 @4xl:grid-cols-2 @7xl:grid-cols-3 gap-8 mt-8">
            @foreach($this->records as $record)
                <div
                    wire:key="{{ $record->id }}"
                    class="flex border border-zinc-200 dark:border-zinc-700 shadow-md rounded-lg overflow-hidden">
                    <img class="w-52 h-52 border-r border-zinc-200 dark:border-zinc-700 object-cover"
                         src="{{ $record->cover }}"
                         alt="{{ $record->title }}"
                         title="{{ $record->title }}"/>
                    <div class="flex-1 flex flex-col">
                        <div class="flex-1 p-4">
                            <p class="text-lg font-medium">{{ $record->artist }}</p>
                            <p class="text-sm italic pb-2">{{ $record->title }}</p>
                            <p class="italic font-thin text-right">{{ $record->genre_name }}</p>
                        </div>
                        <div
                            class="flex items-center justify-between border-t border-zinc-200 dark:border-zinc-700 bg-zinc-50 dark:bg-zinc-800 px-4 py-2">
                            <div class="flex-1">{{ Number::currency($record->price, in: 'EUR', locale: 'nl') }}</div>
                            <div class="flex space-x-2">
                                <flux:button
                                    wire:click="addToBasket({{ $record->id }})"
                                    :tooltip="$record->stock > 0 ? 'Add to basket' : 'Out of stock'"
                                    icon="shopping-bag" variant="subtle"
                                    class="cursor-pointer  {{ $record->stock > 0 ?: 'text-red-200! dark:text-red-700/75' }}"
                                />
                                <flux:button
                                    wire:click="showTracks({{ $record->id }})"
                                    icon="musical-note" tooltip="Show tracks" variant="subtle"
                                    class="cursor-pointer border border-zinc-200 dark:border-zinc-700"/>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="my-4">{{ $this->records->links() }}</div>
    </div>

    {{-- Detail Modal will go here --}}
    <flux:modal name="tracksModal" class="w-[500px]">
        <div class="flex items-top border-b border-zinc-300 pb-2 gap-4">
            <img class="size-24"
                 src="{{ $selectedRecord?->cover }}" alt="">
            <div>
                <flux:heading size="lg">{{ $selectedRecord?->artist }}</flux:heading>
                <flux:subheading>{{ $selectedRecord?->title }}</flux:subheading>
            </div>
        </div>
        @isset($selectedRecord->tracks)
            <x-itf.table cols="w-8, w-auto, w-24">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Track</th>
                    <th>Length</th>
                </tr>
                </thead>
                <tbody>
                @foreach($selectedRecord->tracks as $track)
                    <tr class="border-t border-zinc-100">
                        <td>{{ $track['position'] }}</td>
                        <td>{{ $track['title'] }}</td>
                        <td>{{ $track['length'] }}</td>
                    </tr>
                @endforeach
                </tbody>
            </x-itf.table>
        @endif
    </flux:modal>


    {{-- No records found message will go here --}}
    @if($this->records->isEmpty())
        <x-itf.alert variant="error" dismissible>
            Can't find any artist or album
            @if($filter !== '')
                with <b>'{{ $filter }}'</b>
            @endif
            @if($genre !== '%')
                in the genre <b>{{ $this->genres->firstWhere('id', $genre)?->name }}</b>
            @endif
            with a price of <b>{{ Number::currency($price, in: 'EUR', locale: 'nl') }}</b> or less
        </x-itf.alert>
    @endif

    <x-itf.livewire-log />
</div>
