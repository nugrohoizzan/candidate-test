<x-app-layout>
    <div class="p-6">
        <h2 class="text-xl mb-4">Create Supplier</h2>

        <form action="{{ route('suppliers.store') }}" method="POST">
            @csrf

            <input type="text" name="name"
                   placeholder="Supplier Name"
                   class="border p-2 w-full">

            <button class="mt-4 bg-green-500 text-white px-4 py-2">
                Save
            </button>
        </form>
    </div>
</x-app-layout>