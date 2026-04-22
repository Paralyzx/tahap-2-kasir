<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Items
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Form tambah / edit item --}}
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                    {{ isset($item) ? 'Edit Item' : 'Add Item' }}
                </h3>

                <div x-data="{ show: true }"
                    x-init="setTimeout(() => show = false, 1000)"
                    x-show="show"
                    x-transition
                >

                    @if(session('success'))
                        <div class="mb-4 p-4 rounded-lg bg-green-100 text-green-800 border border-green-300">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="mb-4 p-4 rounded-lg bg-blue-100 text-blue-800 border border-blue-300">
                            {{ session('info') }}
                        </div>
                    @endif

                    @if(session('danger'))
                        <div class="mb-4 p-4 rounded-lg bg-red-100 text-red-800 border border-red-300">
                            {{ session('danger') }}
                        </div>
                    @endif

                </div>

                <form action="{{ isset($item) ? route('items.update', $item->id) : route('items.store') }}" method="POST" class="space-y-4">
                    @csrf
                    @if(isset($item))
                        @method('PUT')
                    @endif

                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Category
                        </label>
                        <select
                            name="category_id"
                            id="category_id"
                            class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 shadow-sm focus:ring focus:ring-indigo-200"
                        >
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id', isset($item) ? $item->category_id : '') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Item Name
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', isset($item) ? $item->name : '') }}"
                            class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 shadow-sm focus:ring focus:ring-indigo-200"
                            placeholder="Enter item name"
                        >
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Price
                            </label>
                            <input
                                type="number"
                                name="price"
                                id="price"
                                value="{{ old('price', isset($item) ? $item->price : '') }}"
                                class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 shadow-sm focus:ring focus:ring-indigo-200"
                                placeholder="Enter price"
                            >
                            @error('price')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="stock" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                Stock
                            </label>
                            <input
                                type="number"
                                name="stock"
                                id="stock"
                                value="{{ old('stock', isset($item) ? $item->stock : '') }}"
                                class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 shadow-sm focus:ring focus:ring-indigo-200"
                                placeholder="Enter stock"
                            >
                            @error('stock')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <button
                            type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700"
                        >
                            {{ isset($item) ? 'Update' : 'Save' }}
                        </button>

                        @if(isset($item))
                            <a
                                href="{{ route('items.index') }}"
                                class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600"
                            >
                                Cancel
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel daftar item --}}
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">
                    Item List
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 dark:border-gray-700">
                        <thead class="bg-gray-100 dark:bg-gray-700">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200 border-b border-gray-200 dark:border-gray-600">
                                    No
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200 border-b border-gray-200 dark:border-gray-600">
                                    Category
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200 border-b border-gray-200 dark:border-gray-600">
                                    Name
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200 border-b border-gray-200 dark:border-gray-600">
                                    Price
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200 border-b border-gray-200 dark:border-gray-600">
                                    Stock
                                </th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 dark:text-gray-200 border-b border-gray-200 dark:border-gray-600">
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $index => $data)
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">
                                        {{ $data->category->name }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">
                                        {{ $data->name }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">
                                        Rp {{ number_format($data->price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-sm text-gray-800 dark:text-gray-100">
                                        {{ $data->stock }}
                                    </td>
                                    <td class="px-4 py-3 text-sm">
                                        <div class="flex items-center gap-2">
                                            <a
                                                href="{{ route('items.edit', $data->id) }}"
                                                class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600"
                                            >
                                                Edit
                                            </a>

                                            <form action="{{ route('items.destroy', $data->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus item ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700"
                                                >
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                        No items yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>