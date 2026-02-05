<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h2 class="text-lg font-bold mb-4">Add New Category</h2>
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block font-bold">Category Name</label>
                        <input type="text" name="name" class="w-full border-gray-300 rounded-md">
                    </div>
                    <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Save Category</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
