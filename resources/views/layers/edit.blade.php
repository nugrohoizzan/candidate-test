<x-app-layout>
<div class="p-6">
<h2>Edit Layer</h2>

<form action="{{ route('suppliers.layups.layers.update', [$supplier->id,$layup->id,$layer->id]) }}" method="POST">
@csrf
@method('PUT')

<input type="number" name="layer_order" value="{{ $layer->layer_order }}" class="border p-2 w-full mb-2">
<input type="number" name="thickness" value="{{ $layer->thickness }}" class="border p-2 w-full mb-2">
<input type="number" name="width" value="{{ $layer->width }}" class="border p-2 w-full mb-2">
<input type="number" name="angle" value="{{ $layer->angle }}" class="border p-2 w-full mb-2">

<button class="bg-blue-500 text-white px-4 py-2">Update</button>
</form>
</div>
</x-app-layout>