<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($product) ? 'Edit Product' : 'Add Product' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-50 text-red-700 rounded-md text-sm">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}">
                        @csrf
                        @if (isset($product))
                            @method('PUT')
                        @endif

                        {{-- Product Name --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1" for="name">
                                Product Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name', $product->name ?? '') }}"
                                   placeholder="Enter product name"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('name') border-red-400 @enderror">
                        </div>

                        {{-- Product Type --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1" for="type">
                                Product Type <span class="text-red-500">*</span>
                            </label>
                            <select id="type" name="type"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('type') border-red-400 @enderror">
                                <option value="">Select product type</option>
                                @foreach (['Consumer', 'Shopping', 'Convenience'] as $type)
                                    <option value="{{ $type }}"
                                        {{ old('type', $product->type ?? '') === $type ? 'selected' : '' }}>
                                        {{ $type }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Description --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1" for="description">
                                Description
                            </label>
                            <textarea id="description" name="description" rows="3"
                                      placeholder="Optional description..."
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">{{ old('description', $product->description ?? '') }}</textarea>
                        </div>

                        {{-- Price --}}
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1" for="price">
                                Price (₱)
                            </label>
                            <input type="number" id="price" name="price" step="0.01" min="0"
                                   value="{{ old('price', $product->price ?? '') }}"
                                   placeholder="0.00"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 @error('price') border-red-400 @enderror">
                        </div>

                        {{-- Supplier --}}
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1" for="supplier_id">
                                Supplier
                            </label>
                            <select id="supplier_id" name="supplier_id"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                                <option value="">— No supplier —</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}"
                                        {{ old('supplier_id', $product->supplier_id ?? '') == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex items-center gap-3">
                            <button type="submit"
                                    class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition">
                                {{ isset($product) ? 'Update Product' : 'Save Product' }}
                            </button>
                            <a href="{{ route('products.index') }}"
                               class="px-5 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-200 transition">
                                Cancel
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>