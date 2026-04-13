<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Stocks') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Add Stock Form --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-700 mb-4">Add Stock Entry</h3>

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-50 text-red-700 text-sm rounded-md">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('stocks.store') }}">
                    @csrf
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Product *</label>
                            <select name="product_id" required
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                                <option value="">Select product</option>
                                @foreach (\App\Models\Product::orderBy('name')->get() as $product)
                                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Supplier</label>
                            <select name="supplier_id"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                                <option value="">— None —</option>
                                @foreach (\App\Models\Supplier::orderBy('name')->get() as $supplier)
                                    <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Quantity *</label>
                            <input type="number" name="quantity" min="1"
                                   value="{{ old('quantity') }}" placeholder="e.g. 50"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Unit</label>
                            <input type="text" name="unit" value="{{ old('unit', 'pcs') }}"
                                   placeholder="pcs"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Date Stocked</label>
                            <input type="date" name="stocked_at" value="{{ old('stocked_at', date('Y-m-d')) }}"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Notes</label>
                            <input type="text" name="notes" value="{{ old('notes') }}"
                                   placeholder="Optional notes..."
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit"
                                class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition">
                            Add Stock
                        </button>
                    </div>
                </form>
            </div>

            {{-- Stock Table --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-700 mb-4">Stock Entries</h3>
                @if ($stocks->isEmpty())
                    <p class="text-gray-400 text-sm text-center py-6">No stock entries yet.</p>
                @else
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3">Product</th>
                                <th class="px-4 py-3">Quantity</th>
                                <th class="px-4 py-3">Unit</th>
                                <th class="px-4 py-3">Supplier</th>
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3">Notes</th>
                                <th class="px-4 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($stocks as $stock)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-medium">{{ $stock->product->name }}</td>
                                    <td class="px-4 py-3">{{ $stock->quantity }}</td>
                                    <td class="px-4 py-3">{{ $stock->unit }}</td>
                                    <td class="px-4 py-3 text-gray-500">{{ $stock->supplier?->name ?? '—' }}</td>
                                    <td class="px-4 py-3 text-gray-500">
                                        {{ $stock->stocked_at?->format('M d, Y') ?? '—' }}
                                    </td>
                                    <td class="px-4 py-3 text-gray-500">{{ $stock->notes ?? '—' }}</td>
                                    <td class="px-4 py-3">
                                        <form action="{{ route('stocks.destroy', $stock) }}" method="POST"
                                              onsubmit="return confirm('Remove this stock entry?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:underline text-xs">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $stocks->links() }}</div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>