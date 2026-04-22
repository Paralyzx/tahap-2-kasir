<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Card Categories -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                            Categories
                        </h3>
                        <span class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $categoryCount }}
                        </span>
                    </div>
                </div>

                <!-- Card Items -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                            Items
                        </h3>
                        <span class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $itemCount }}
                        </span>
                    </div>
                </div>

                <!-- Card Transactions -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                            Transactions
                        </h3>
                        <span class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                            {{ $transactionCount }}
                        </span>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>