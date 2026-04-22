<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Transactions
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="flex justify-end">
                <a href="{{ route('transactions.history') }}"
                   class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                    History Transaction
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Daftar item --}}
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                        Product List
                    </h3>

                    @if($errors->has('qty'))
                        <div
                            x-data="{ show: true }"
                            x-init="setTimeout(() => show = false, 500)"
                            x-show="show"
                            x-transition
                            class="mb-4 p-4 rounded-lg bg-red-100 text-red-800 border border-red-300"
                        >
                            {{ $errors->first('qty') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200 dark:border-gray-700">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Category</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Product</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Price</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Stock</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Qty</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($items as $item)
                                    <tr class="border-b border-gray-200 dark:border-gray-700">
                                        <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">
                                            {{ $item->category->name ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">
                                            {{ $item->name }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">
                                            {{ $item->stock }}
                                        </td>
                                        <td class="px-4 py-3 text-sm"
                                            x-data="{ qty: 1, stock: {{ $item->stock }}, error: '' }"
                                        >
                                            <form action="{{ route('transactions.cart.add') }}" method="POST" class="flex items-center gap-2" novalidate>
                                                @csrf
                                                <input type="hidden" name="item_id" value="{{ $item->id }}">

                                                <div class="flex flex-col">
                                                    <input
                                                        type="number"
                                                        name="qty"
                                                        min="1"
                                                        x-model="qty"
                                                        @input.debounce.500ms="
                                                            if (qty > stock) {
                                                                error = 'Qty melebihi stok (' + stock + ')';
                                                            } else {
                                                                error = '';
                                                            }
                                                        "
                                                        class="w-20 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                                    >
                                                </div>
                                        </td>
                                        <td class="px-4 py-3 text-sm">
                                                <button
                                                    class="px-3 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                                    Tambah
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                            Tidak ada item tersedia.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Keranjang --}}
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                        Shopping Cart
                    </h3>

                    @error('cart')
                        <p class="text-red-500 text-sm mb-3">{{ $message }}</p>
                    @enderror

                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200 dark:border-gray-700">
                            <thead class="bg-gray-100 dark:bg-gray-700">
                                <tr>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Product</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Price</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Qty</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Item Total</th>
                                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cart as $cartItem)
                                <tr class="border-b border-gray-200 dark:border-gray-700"
                                    x-data="{ qty: {{ $cartItem['qty'] }}, price: {{ $cartItem['price'] }} }"
                                >
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">
                                        {{ $cartItem['name'] }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">
                                        Rp {{ number_format($cartItem['price'], 0, ',', '.') }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">
                                        <form action="{{ route('transactions.cart.update', $cartItem['id']) }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            @method('PUT')

                                            <input
                                                type="number"
                                                name="qty"
                                                min="1"
                                                x-model="qty"
                                                class="w-20 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                            >
                                        </form>
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">
                                        Rp <span x-text="new Intl.NumberFormat('id-ID').format(qty * price)"></span>
                                    </td>

                                    <td class="px-4 py-3 text-sm">
                                        <form action="{{ route('transactions.cart.remove', $cartItem['id']) }}" method="POST" onsubmit="return confirm('Hapus item dari keranjang?')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                        Keranjang kosong
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-gray-100 dark:bg-gray-700">
                                    <td colspan="3" class="px-4 py-3 text-right font-semibold text-gray-800 dark:text-gray-100">
                                        Total
                                    </td>
                                    <td colspan="2" class="px-4 py-3 font-semibold text-gray-800 dark:text-gray-100">
                                        Rp {{ number_format($total, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-6">
                        <form action="{{ route('transactions.checkout') }}" method="POST" class="space-y-4">
                            @csrf

                            <div>
                                <label for="pay_total" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    Pay Amount
                                </label>
                                <input
                                    type="number"
                                    name="pay_total"
                                    id="pay_total"
                                    value="{{ old('pay_total') }}"
                                    min="0"
                                    class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100"
                                    placeholder="Enter payment amount"
                                >
                                @error('pay_total')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                                Pay / Complete Transaction
                            </button>
                        </form>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>