@php $record = $getRecord(); @endphp

<livewire:order-status-dropdown
    :order-id="$record->id"
    :current-status="$record->status"
    wire:key="order-status-{{ $record->id }}"
/>