<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl mb-4">
            Create Layer - {{ $layup->name }}
        </h2>

        <form action="{{ route('suppliers.layups.layers.store', [$supplier->id, $layup->id]) }}" method="POST">
            @csrf

            <input type="number" name="layer_order" placeholder="Order"
                   class="border p-2 w-full mb-2">

            <input type="number" name="thickness" placeholder="Thickness"
                   class="border p-2 w-full mb-2">

            <input type="number" name="width" placeholder="Width"
                   class="border p-2 w-full mb-2">

            <input type="number" name="angle" placeholder="Angle"
                   class="border p-2 w-full mb-2">

            <button class="mt-4 bg-green-500 text-white px-4 py-2">
                Save
            </button>
        </form>
    </div>
</x-app-layout>