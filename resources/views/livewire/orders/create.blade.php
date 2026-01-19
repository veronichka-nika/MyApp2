<?php

use App\Models\Order;
use Livewire\Volt\Component;

new class extends Component {
    public $furniture_type = '';
    public $quantity = 1;
    public $date = '';
    public $time = '';
    public $payment = '';

    // Цены за единицу
    private $prices = [
        'табурет' => 500,
        'стул' => 1500,
        'кресло' => 3000,
        'диван' => 10000,
    ];

    public function mount()
    {
        $this->date = date('Y-m-d');
    }

    public function save()
    {
        $validated = $this->validate([
            'furniture_type' => 'required|in:табурет,стул,кресло,диван',
            'quantity' => 'required|integer|min:1|max:10',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required',
            'payment' => 'required|in:наличными,безналичный расчет',
        ]);

        // Расчет суммы
        $unitPrice = $this->prices[$validated['furniture_type']];
        $totalPrice = $unitPrice * $validated['quantity'];

        Order::create([
            'furniture_type' => $validated['furniture_type'],
            'quantity' => $validated['quantity'],
            'date' => $validated['date'],
            'time' => $validated['time'],
            'payment' => $validated['payment'],
            'total_price' => $totalPrice,
            'user_id' => auth()->id(),
        ]);

        $this->reset();
        
        // Сообщение с суммой
        session()->flash('success', 
            "Ваша заявка принята! Вы выбрали ремонт {$validated['furniture_type']} " .
            "в количестве {$validated['quantity']} на общую сумму " . 
            number_format($totalPrice, 0, '', ' ') . " рублей."
        );
        
        $this->redirect(route('orders.index'));
    }
}; ?>

<div>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
            Создать заявку на реставрацию мебели
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form wire:submit="save" class="space-y-6">
                        <!-- Тип мебели -->
                        <div>
                            <label for="furniture_type" class="block text-sm font-medium">Тип мебели</label>
                            <select id="furniture_type" wire:model="furniture_type" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Выберите тип мебели</option>
                                <option value="табурет">Табурет - 500 ₽</option>
                                <option value="стул">Стул - 1 500 ₽</option>
                                <option value="кресло">Кресло - 3 000 ₽</option>
                                <option value="диван">Диван - 10 000 ₽</option>
                            </select>
                            @error('furniture_type') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <!-- Количество -->
                        <div>
                            <label for="quantity" class="block text-sm font-medium">Количество единиц (от 1 до 10)</label>
                            <input type="number" id="quantity" wire:model="quantity" min="1" max="10" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('quantity') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <!-- Дата и время -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="date" class="block text-sm font-medium">Желаемая дата начала работ</label>
                                <input type="date" id="date" wire:model="date" min="{{ date('Y-m-d') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @error('date') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label for="time" class="block text-sm font-medium">Желаемое время начала работ</label>
                                <input type="time" id="time" wire:model="time" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                @error('time') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- Способ оплаты -->
                        <div>
                            <label for="payment" class="block text-sm font-medium">Способ оплаты</label>
                            <select id="payment" wire:model="payment" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Выберите способ оплаты</option>
                                <option value="наличными">Наличными</option>
                                <option value="безналичный расчет">Безналичный расчет</option>
                            </select>
                            @error('payment') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                        </div>

                        <!-- Расчет суммы (live update) -->
                        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <div class="text-sm font-medium">Расчет стоимости:</div>
                            @if($furniture_type && $quantity)
                                @php
                                    $unitPrice = [
                                        'табурет' => 500,
                                        'стул' => 1500,
                                        'кресло' => 3000,
                                        'диван' => 10000,
                                    ][$furniture_type] ?? 0;
                                    $total = $unitPrice * $quantity;
                                @endphp
                                <div class="mt-2">
                                    <div>{{ ucfirst($furniture_type) }} x {{ $quantity }} шт. = {{ number_format($total, 0, '', ' ') }} ₽</div>
                                    <div class="text-xs text-gray-500">({{ number_format($unitPrice, 0, '', ' ') }} ₽ за единицу)</div>
                                </div>
                            @else
                                <div class="mt-2 text-gray-500">Выберите тип мебели и количество для расчета</div>
                            @endif
                        </div>

                        <!-- Кнопки -->
                        <div class="flex gap-4">
                            <button type="submit" 
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                                Создать заявку
                            </button>
                            <a href="{{ route('orders.index') }}" 
                                class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                                Отмена
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>