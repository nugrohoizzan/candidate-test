<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl mb-4">
            Layers - {{ $layup->name }} ({{ $supplier->name }})
        </h2>

        <a href="{{ route('suppliers.layups.layers.create', [$supplier->id, $layup->id]) }}"
           class="bg-blue-500 text-white px-4 py-2 rounded">
            + Create Layer
        </a>

        @if(session('success'))
            <div class="mt-4 text-green-600">
                {{ session('success') }}
            </div>
        @endif

        <table class="mt-6 w-full border">
            <thead>
                <tr class="bg-gray-200">
                    <th class="p-2 border">Order</th>
                    <th class="p-2 border">Thickness</th>
                    <th class="p-2 border">Width</th>
                    <th class="p-2 border">Angle</th>
                    <th class="p-2 border">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($layers as $layer)
                    <tr>
                        <td class="p-2 border">{{ $layer->layer_order }}</td>
                        <td class="p-2 border">{{ $layer->thickness }}</td>
                        <td class="p-2 border">{{ $layer->width }}</td>
                        <td class="p-2 border">{{ $layer->angle }}</td>
                        <td class="p-2 border">

                            <a href="{{ route('suppliers.layups.layers.edit', [$supplier->id, $layup->id, $layer->id]) }}"
                               class="text-blue-500 mr-2">
                                Edit
                            </a>

                            <form action="{{ route('suppliers.layups.layers.destroy', [$supplier->id, $layup->id, $layer->id]) }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500">Delete</button>
                            </form>

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>