<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Product Detail
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('products.edit', $product) }}"
                   class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition">
                    Edit
                </a>
                <a href="{{ route('products.index') }}"
                   class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-200 transition">
                    ← Back
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Product Info --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ $product->name }}</h3>
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Type</dt>
                        <dd class="font-medium">{{ $product->type }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Price</dt>
                        <dd class="font-medium">₱{{ number_format($product->price, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Supplier</dt>
                        <dd class="font-medium">{{ $product->supplier?->name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Total Stock</dt>
                        <dd class="font-medium">{{ $product->totalStock() }} pcs</dd>
                    </div>
                    @if ($product->description)
                        <div class="col-span-2">
                            <dt class="text-gray-500">Description</dt>
                            <dd class="font-medium">{{ $product->description }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- Stock History --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-700 mb-4">Stock History</h3>
                @if ($product->stocks->isEmpty())
                    <p class="text-gray-400 text-sm">No stock entries yet.</p>
                @else
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                            <tr>
                                <th class="px-3 py-2">Date</th>
                                <th class="px-3 py-2">Quantity</th>
                                <th class="px-3 py-2">Unit</th>
                                <th class="px-3 py-2">Supplier</th>
                                <th class="px-3 py-2">Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($product->stocks as $stock)
                                <tr>
                                    <td class="px-3 py-2 text-gray-500">
                                        {{ $stock->stocked_at?->format('M d, Y') ?? '—' }}
                                    </td>
                                    <td class="px-3 py-2 font-medium">{{ $stock->quantity }}</td>
                                    <td class="px-3 py-2">{{ $stock->unit }}</td>
                                    <td class="px-3 py-2">{{ $stock->supplier?->name ?? '—' }}</td>
                                    <td class="px-3 py-2 text-gray-500">{{ $stock->notes ?? '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>