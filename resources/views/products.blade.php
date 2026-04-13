<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Products') }}
            </h2>
            <a href="{{ route('products.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition">
                + Add Product
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if ($products->isEmpty())
                        <p class="text-gray-500 text-center py-8">No products found. <a href="{{ route('products.create') }}" class="text-indigo-600 underline">Add one now.</a></p>
                    @else
                        <table class="w-full text-sm text-left">
                            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                                <tr>
                                    <th class="px-4 py-3">#</th>
                                    <th class="px-4 py-3">Name</th>
                                    <th class="px-4 py-3">Type</th>
                                    <th class="px-4 py-3">Price</th>
                                    <th class="px-4 py-3">Supplier</th>
                                    <th class="px-4 py-3">Total Stock</th>
                                    <th class="px-4 py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($products as $product)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 text-gray-400">{{ $product->id }}</td>
                                        <td class="px-4 py-3 font-medium text-gray-800">
                                            <a href="{{ route('products.show', $product) }}" class="hover:text-indigo-600">
                                                {{ $product->name }}
                                            </a>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                                @if($product->type === 'Consumer') bg-blue-100 text-blue-700
                                                @elseif($product->type === 'Shopping') bg-green-100 text-green-700
                                                @else bg-orange-100 text-orange-700 @endif">
                                                {{ $product->type }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">₱{{ number_format($product->price, 2) }}</td>
                                        <td class="px-4 py-3 text-gray-600">{{ $product->supplier?->name ?? '—' }}</td>
                                        <td class="px-4 py-3">{{ $product->stocks_sum_quantity ?? 0 }} pcs</td>
                                        <td class="px-4 py-3 flex items-center gap-2">
                                            <a href="{{ route('products.edit', $product) }}"
                                               class="text-indigo-600 hover:underline text-xs">Edit</a>
                                            <form action="{{ route('products.destroy', $product) }}" method="POST"
                                                  onsubmit="return confirm('Delete this product?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:underline text-xs">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mt-4">
                            {{ $products->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>