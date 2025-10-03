<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Models\Menu;
use App\Models\Order;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page; // Penting: Pastikan ini adalah Page, bukan EditRecord jika Anda tidak meng-extends EditRecord
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class MakeOrderPage extends Page
{
    public static function canCreate(): bool
    {
        return auth()->user()?->can('create_order');
    }
    protected static string $resource = OrderResource::class;
    protected static string $view = 'filament.resources.order-resource.pages.make-order-page';


    public $tableNumber = '';
    public $quantities = [];
    public $recordId = null;

    public $description = '';
    public $existingOrderItems = [];

    public string $searchQuery = '';
    public string $currentSearchTerm = '';

    // ... (rules() method Anda yang sudah ada)
    protected function rules(): array
    {
        return [
            'tableNumber' => [
                $this->recordId ? 'nullable' : 'required',
                'string',
                'max:255',
            ],
            'quantities' => [
                'required',
                'array',
                function ($attribute, $value, $fail) {
                    $selectedNewItems = array_filter($value, fn($qty) => $qty > 0);
                    if (!$this->recordId && empty($selectedNewItems)) {
                        $fail('Please add at least one menu item to the order.');
                    }
                    if ($this->recordId && empty($selectedNewItems) && empty($this->existingOrderItems)) {
                        $fail('An order must have at least one item. Add items or consider deleting the order if empty.');
                    }
                },
            ],

            'description' => ['nullable', 'string', 'max:500'], 
        ];
    }

    // ... (getFilteredMenuItemsProperty() dan mount() methods Anda yang sudah ada)
    public function getFilteredMenuItemsProperty()
    {
        return Menu::query()
            ->when($this->currentSearchTerm, function ($query) {
                $query->where('name', 'like', '%' . $this->currentSearchTerm . '%');
            })
            ->get();
    }

    public function mount($recordId = null): void
    {
        $this->recordId = $recordId;

        if ($recordId) {
            $order = Order::findOrFail($recordId);
            $this->tableNumber = $order->no_table;
            $this->existingOrderItems = json_decode($order->item, true) ?? [];
            $this->description = $order->description;
            // ✅ Do NOT prefill $this->quantities
            // This ensures the form is fresh (all quantities = 0)
        }
    }

    // ... (performSearch(), addItem(), decreaseItem() methods Anda yang sudah ada)
    public function performSearch(): void
    {
        $this->currentSearchTerm = $this->searchQuery;
    }

    public function addItem($menuId): void
    {
        $menu = Menu::find($menuId);
        if (!$menu || $menu->quantity <= 0) {
            Notification::make()
                ->title('Out of Stock')
                ->body($menu ? $menu->name . ' is out of stock.' : 'Item not found.')
                ->warning()
                ->send();
            return;
        }

        $this->quantities[$menuId] = ($this->quantities[$menuId] ?? 0) + 1;
        $menu->decrement('quantity');
    }

    public function decreaseItem($menuId): void
    {
        if (!isset($this->quantities[$menuId]) || $this->quantities[$menuId] <= 0)
            return;

        $this->quantities[$menuId]--;
        Menu::find($menuId)?->increment('quantity');

        if ($this->quantities[$menuId] <= 0) {
            unset($this->quantities[$menuId]);
        }
    }


    // **********************************************
    // TAMBAHKAN METODE INI UNTUK REDIRECT SETELAH SUBMIT
    // **********************************************
    protected function getRedirectUrl(): string
    {
        // Akan kembali ke halaman 'index' (daftar) dari OrderResource
        return $this->getResource()::getUrl('index');
    }

    public function submit(): void
    {
        try {
            $this->validate();

            $newItems = [];
            foreach ($this->quantities as $menuId => $qty) {
                if ($qty > 0) {
                    $menu = Menu::find($menuId);
                    if ($menu) {
                        $newItems[] = [
                            'name' => $menu->name,
                            'qty' => $qty,
                            'checked' => false,
                        ];
                    }
                }
            }


            $finalItems = array_values(
                array_filter(array_merge(
                    $this->existingOrderItems, // keep existing as-is
                    $newItems // just append new items, even if same name
                ), fn($item) => $item['qty'] > 0)
            );


            if (empty($finalItems)) {
                throw ValidationException::withMessages([
                    'quantities' => 'The order must contain at least one item.'
                ]);
            }

            $total = 0;
            foreach ($finalItems as $item) {
                $menu = Menu::where('name', $item['name'])->first();
                if ($menu) {
                    $total += $menu->price * $item['qty'];
                }
            }

            if ($this->recordId) {
                Order::find($this->recordId)->update([
                    'item' => json_encode($finalItems),
                    'total_price' => $total,
                    'description' => $this->description,
                ]);
            } else {
                Order::create([
                    'kode' => str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT),
                    'item' => json_encode($finalItems),
                    'total_price' => $total,
                    'no_table' => $this->tableNumber,
                    'status' => 'pending',
                    'user_id' => Auth::id(),
                    'description' => $this->description,
                ]);
            }

            $this->reset(['quantities']);

            Notification::make()
                ->title($this->recordId ? 'Order Updated' : 'Order Created')
                ->success()
                ->send();

            // PENTING: Redirect setelah notifikasi sukses
            // Karena Anda tidak meng-extends EditRecord/CreateRecord,
            // metode submit Anda bertanggung jawab untuk mengarahkan pengguna.
            // Panggil getRedirectUrl() di sini.
            redirect()->to('/admin/orders/pending');


        } catch (ValidationException $e) {  
            throw $e;
        } catch (\Exception $e) {
            Notification::make()
                ->title('Error')
                ->body('An error occurred: ' . $e->getMessage())
                ->danger()
                ->send();
        }
    }
}