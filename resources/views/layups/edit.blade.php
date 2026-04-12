<x-app-layout>
<div class="p-6">
<h2>Edit Layup</h2>

<form action="{{ route('suppliers.layups.update', [$supplier->id,$layup->id]) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="name" value="{{ $layup->name }}" class="border p-2 w-full">

<button class="bg-blue-500 text-white px-4 py-2 mt-2">Update</button>
</form>
</div>
</x-app-layout>