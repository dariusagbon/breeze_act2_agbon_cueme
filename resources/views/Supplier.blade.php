<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Suppliers') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Add Supplier Form --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-700 mb-4">Add Supplier</h3>

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-50 text-red-700 text-sm rounded-md">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('suppliers.store') }}">
                    @csrf
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Supplier Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   placeholder="Company or supplier name" required
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Contact Person</label>
                            <input type="text" name="contact_person" value="{{ old('contact_person') }}"
                                   placeholder="Full name"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   placeholder="supplier@email.com"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                   placeholder="+63 9XX XXX XXXX"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Address</label>
                            <input type="text" name="address" value="{{ old('address') }}"
                                   placeholder="Street, City, Province"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit"
                                class="px-5 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition">
                            Save Supplier
                        </button>
                    </div>
                </form>
            </div>

            {{-- Supplier Table --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-base font-semibold text-gray-700 mb-4">Supplier List</h3>
                @if ($suppliers->isEmpty())
                    <p class="text-gray-400 text-sm text-center py-6">No suppliers added yet.</p>
                @else
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Contact Person</th>
                                <th class="px-4 py-3">Email</th>
                                <th class="px-4 py-3">Phone</th>
                                <th class="px-4 py-3">Products</th>
                                <th class="px-4 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($suppliers as $supplier)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 font-medium text-gray-800">{{ $supplier->name }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $supplier->contact_person ?? '—' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $supplier->email ?? '—' }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $supplier->phone ?? '—' }}</td>
                                    <td class="px-4 py-3">{{ $supplier->products_count }}</td>
                                    <td class="px-4 py-3">
                                        <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST"
                                              onsubmit="return confirm('Delete this supplier?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:underline text-xs">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $suppliers->links() }}</div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>