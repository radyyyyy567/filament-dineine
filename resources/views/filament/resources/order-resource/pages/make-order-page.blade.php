<x-filament::page>
    {{-- Table Select for Create --}}
    @if (!$recordId)
        <div class="mb-6 max-w-sm">
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Select Table <span class="text-danger-600">*</span> {{-- Indicate required --}}
            </label>
            <x-filament::input.wrapper>
                <x-filament::input.select wire:model="tableNumber">
                    <option value="">-- Select Table --</option>
                    <option value="A1">Table A1</option>
                    <option value="A2">Table A2</option>
                    <option value="A3">Table A3</option>
                    <option value="A4">Table A4</option>
                    <option value="A5">Table A5</option>
                </x-filament::input.select>
            </x-filament::input.wrapper>
            @error('tableNumber')
                <p class="text-danger-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
    @endif

    {{-- Order Summary Section --}}
    @php
        $hasSelectedItems = false;
        $totalPrice = 0;
        foreach ($quantities as $menuId => $qty) {
            if ($qty > 0) {
                $hasSelectedItems = true;
            
                
            }
        }
    @endphp

    @if ($hasSelectedItems || !empty($existingOrderItems))
        <div class="mb-6 p-4 bg-gray-50 rounded-lg border">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Order Summary</h3>
            
            {{-- Existing Order Items (for edit mode) --}}
            @if (!empty($existingOrderItems))
                <div class="mb-4">
                    <h4 class="text-sm font-medium text-gray-600 mb-2">Current Items:</h4>
                    @foreach ($existingOrderItems as $item)
                        <div class="flex justify-between items-center py-1 text-sm">
                            <span>{{ $item['name'] }}</span>
                            <span class="text-gray-600">{{ $item['qty'] }}x</span>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- New Selected Items --}}
            @if ($hasSelectedItems)
                <div class="mb-4">
                    <h4 class="text-sm font-medium text-gray-600 mb-2">{{ !empty($existingOrderItems) ? 'Adding:' : 'Selected Items:' }}</h4>
                    @foreach ($quantities as $menuId => $qty)
                        @if ($qty > 0)
                            @php
                                $menu = \App\Models\Menu::find($menuId);
                            @endphp
                            @if ($menu)
                                <div class="flex justify-between items-center py-1 text-sm">
                                    <span>{{ $menu->name }}</span>
                                    <div class="flex items-center gap-2">
                                        <span class="text-gray-600">{{ $qty }}x</span>
                                        
                                    </div>
                                </div>
                            @endif
                        @endif
                    @endforeach
                </div>
            @endif

          
          
        </div>
    @endif
    
    <div class="mt-4 max-w-lg">
    <label class="block text-sm font-medium text-gray-700 mb-2">
        Catatan
    </label>
    <textarea
        wire:model="description"
        placeholder="Enter order notes..."
        class="filament-input block w-full rounded-lg border-gray-300 shadow-sm 
               focus:border-primary-500 focus:ring-primary-500 sm:text-sm"
        rows="3"
    ></textarea>
    @error('note')
        <p class="text-danger-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
        <x-filament::button wire:click="submit" color="success">
            {{ $recordId ? 'Update Order' : 'Submit Order' }}
        </x-filament::button>
    </div>
    <div class="mb-4 max-w-sm flex items-end gap-2">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Search Menu</label>
            <input
                type="text"
                wire:model="searchQuery"
                wire:keydown.enter="performSearch"
                placeholder="Search by name..."
                class="filament-input block w-full rounded-lg border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm"
            />
        </div>
        <x-filament::button
            wire:click="performSearch"
            icon="heroicon-o-magnifying-glass"
            color="primary"
        >
            Search
        </x-filament::button>
    </div>

    {{-- Validation error for quantities --}}
    @error('quantities')
        <p class="text-danger-600 text-sm mt-1 mb-4">{{ $message }}</p>
    @enderror

    {{-- New Items --}}
    <div class="grid grid-cols-1 gap-6">
        @foreach ($this->filteredMenuItems->groupBy('kategori') as $kategori => $items)
            <div class="mb-4">
                <h2 class="text-lg font-bold mb-2 text-gray-700">{{ $kategori }}</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach ($items as $item)
                        <div class="p-4 border rounded-xl shadow bg-white opacity-{{ $item->quantity > 0 ? '100' : '50' }}">
                            @if ($item->image)
                                <img
                                    src="{{ asset('storage/' . $item->image) }}"
                                    alt="{{ $item->name }}"
                                    class="w-full object-cover rounded-md mb-3"
                                    style="height: 200px;"
                                />
                            @endif

                            <h3 class="font-bold text-lg text-black">{{ $item->name }}</h3>
                            <p class="text-sm text-gray-500">
                                Price: {{ number_format($item->price, 2) }}<br>
                                Stock: {{ $item->quantity }}
                            </p>

                            <div class="mt-3 flex items-center gap-2">
                                <x-filament::button
                                    size="sm"
                                    wire:click="decreaseItem({{ $item->id }})"
                                    icon="heroicon-o-minus"
                                    color="gray"
                                    :disabled="!isset($quantities[$item->id]) || $quantities[$item->id] <= 0"
                                />
                                <span class="px-2 font-semibold">{{ $quantities[$item->id] ?? 0 }}</span>
                                <x-filament::button
                                    size="sm"
                                    wire:click="addItem({{ $item->id }})"
                                    icon="heroicon-o-plus"
                                    color="primary"
                                    :disabled="$item->quantity <= 0"
                                />
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    
</x-filament::page>