<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl mb-4">
            Layups - {{ $supplier->name }}
        </h2>

        <div class="flex justify-between mb-4">
            <a href="{{ route('suppliers.layups.create', $supplier->id) }}"
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                + Create Layup
            </a>

            <div class="flex gap-2 items-center">
                <a href="{{ route('suppliers.export', $supplier->id) }}"
                   class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded">
                    Export
                </a>

                <form action="{{ route('suppliers.import', $supplier->id) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="flex gap-2 items-center">
                    @csrf
                    <input type="file" name="file" class="border p-1 rounded" required>
                    <select name="mode" class="border p-1 rounded">
                        <option value="skip">Skip</option>
                        <option value="overwrite">Overwrite</option>
                        <option value="duplicate">Duplicate</option>
                    </select>
                    <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
                        Import
                    </button>
                </form>

                <form action="{{ route('suppliers.importCsv', $supplier->id) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="flex gap-2 items-center">
                    @csrf
                    <input type="file" name="file" class="border p-1 rounded" required>
                    <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                        Import CSV
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                {{ session('error') }}
            </div>
        @endif

        @if(session('conflicts'))
<div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
@foreach(session('conflicts') as $c)
<div class="mb-3 border p-3 bg-white">
<div class="font-bold">{{ $c['layup'] }} - Layer {{ $c['layer_order'] }}</div>

<table class="w-full mt-2 border">
<tr class="bg-gray-100">
<th class="p-2">Field</th>
<th class="p-2">Existing</th>
<th class="p-2">Incoming</th>
</tr>
<tr>
<td class="p-2">Thickness</td>
<td class="p-2">{{ $c['existing']['thickness'] }}</td>
<td class="p-2">{{ $c['incoming']['thickness'] }}</td>
</tr>
<tr>
<td class="p-2">Width</td>
<td class="p-2">{{ $c['existing']['width'] }}</td>
<td class="p-2">{{ $c['incoming']['width'] }}</td>
</tr>
<tr>
<td class="p-2">Angle</td>
<td class="p-2">{{ $c['existing']['angle'] }}</td>
<td class="p-2">{{ $c['incoming']['angle'] }}</td>
</tr>
</table>
</div>
@endforeach
</div>
@endif
        <table class="w-full border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">ID</th>
                    <th class="p-2 border">Name</th>
                    <th class="p-2 border">Layers</th>
                    <th class="p-2 border">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($layups as $layup)
                    <tr>
                        <td class="p-2 border">{{ $layup->id }}</td>
                        <td class="p-2 border">{{ $layup->name }}</td>
                        <td class="p-2 border">{{ $layup->layers->count() }}</td>
                        <td class="p-2 border">
                            <a href="{{ route('suppliers.layups.layers.index', [$supplier->id, $layup->id]) }}"
                               class="text-green-600 mr-2">
                                Layers
                            </a>

                            <a href="{{ route('suppliers.layups.edit', [$supplier->id, $layup->id]) }}"
                               class="text-blue-500 mr-2">
                                Edit
                            </a>

                            <form action="{{ route('suppliers.layups.destroy', [$supplier->id, $layup->id]) }}"
                                  method="POST"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center p-4">
                            No layups found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>