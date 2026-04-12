<x-app-layout>
<div class="min-h-screen bg-gray-50 pt-16 flex justify-center">

    <div class="w-[1200px]">

        {{-- HEADER --}}
        <div class="flex justify-between items-start px-6 py-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Suppliers
                </h1>
                <p class="text-sm text-gray-500 mt-1">
                    Manage timber suppliers and material sourcing.
                </p>
            </div>

            <a href="{{ route('suppliers.create') }}"
               class="flex items-center gap-2 bg-[#3F7A5C] hover:bg-[#35694e] text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm">
                + Add Supplier
            </a>
        </div>

        {{-- SEARCH & ACTION --}}
        <div class="flex justify-between items-center px-6 mb-6">

            <div class="relative w-[320px]">
                <input type="text"
                       placeholder="Search suppliers by name..."
                       class="w-full pl-10 pr-3 py-2 rounded-lg border border-gray-300 shadow-sm text-sm focus:outline-none focus:ring-1 focus:ring-gray-400">
                <span class="absolute left-3 top-2.5 text-gray-400 text-sm">
                    🔍
                </span>
            </div>

            <div class="flex gap-2">
                <button class="flex items-center gap-2 border px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
                    ⚙️ Filter
                </button>

                <a href="{{ route('suppliers.exportAll') }}"
                   class="flex items-center gap-2 border px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-100">
                    ⬇ Export
                </a>
            </div>

        </div>

        {{-- TABLE --}}
        <div class="px-6 pb-8">
            <div class="bg-white border rounded-xl shadow-sm overflow-hidden">

                <table class="w-full">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-600">
                        <tr>
                            <th class="px-6 py-4 text-left">Name</th>
                            <th class="px-6 py-4 text-left">Total Layups</th>
                            <th class="px-6 py-4 text-left">Created At</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">
                        @foreach($suppliers as $supplier)
                        <tr class="hover:bg-gray-50 transition">

                            {{-- NAME --}}
                            <td class="px-6 py-4 flex items-center gap-4">

                                @php
                                    $colors = [
                                        'bg-red-100 text-red-600',
                                        'bg-green-100 text-green-600',
                                        'bg-blue-100 text-blue-600',
                                        'bg-yellow-100 text-yellow-600',
                                        'bg-purple-100 text-purple-600'
                                    ];
                                    $color = $colors[$supplier->id % count($colors)];
                                    $initials = strtoupper(substr($supplier->name,0,2));
                                @endphp

                                <div class="w-10 h-10 flex items-center justify-center rounded-full {{ $color }} font-bold text-sm">
                                    {{ $initials }}
                                </div>

                                <div>
                                    <div class="font-semibold text-gray-800 text-sm">
                                        {{ $supplier->name }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        ID: SUP-{{ $supplier->created_at->format('Y') }}-{{ $supplier->id }}
                                    </div>
                                </div>

                            </td>

                            {{-- LAYUPS --}}
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $supplier->layups_count ?? $supplier->layups->count() }}
                            </td>

                            {{-- DATE --}}
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $supplier->created_at->format('M d, Y') }}
                            </td>

                            {{-- ACTION --}}
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">

                                    <a href="{{ route('suppliers.layups.index', $supplier->id) }}"
                                       class="text-green-600 hover:underline text-sm">
                                        View
                                    </a>

                                    <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                       class="text-blue-500 hover:underline text-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('suppliers.destroy', $supplier->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-500 hover:underline text-sm">
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- FOOTER --}}
                <div class="flex justify-between items-center px-6 py-4 border-t text-sm text-gray-600">
                    <div>
                        Showing {{ $suppliers->count() }} results
                    </div>

                    <div class="flex gap-2">
                        <button class="border px-3 py-1 rounded hover:bg-gray-100">‹</button>
                        <button class="border px-3 py-1 rounded hover:bg-gray-100">›</button>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
</x-app-layout>