<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Transaction Detail
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                    Transaction Information
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-800 dark:text-gray-100">
                    <div><strong>Date:</strong> {{ $transaction->date->format('d-m-Y H:i') }}</div>
                    <div><strong>Cashier:</strong> {{ $transaction->user->name ?? '-' }}</div>
                    <div><strong>Total:</strong> Rp {{ number_format($transaction->total, 0, ',', '.') }}</div>
                    <div><strong>Pay:</strong> Rp {{ number_format($transaction->pay_total, 0, ',', '.') }}</div>
                    <div><strong>Change:</strong> Rp {{ number_format($transaction->pay_total - $transaction->total, 0, ',', '.') }}</div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                    Shopping Detail
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 dark:border-gray-700">
                        <thead class="bg-gray-100 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">No</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Category</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Item</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Price</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Qty</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaction->details as $index => $detail)
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">{{ $detail->item->category->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">{{ $detail->item->name ?? '-' }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">Rp {{ number_format($detail->item->price ?? 0, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">{{ $detail->qty }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                        No transaction details.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-100 dark:bg-gray-700">
                                <td colspan="5" class="px-4 py-3 text-right font-semibold text-gray-800 dark:text-gray-100">
                                    Total
                                </td>
                                <td class="px-4 py-3 font-semibold text-gray-800 dark:text-gray-100">
                                    Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="mt-4">
                    <a href="{{ route('transactions.history') }}"
                       class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                        Back
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>