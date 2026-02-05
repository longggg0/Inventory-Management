<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h2 class="text-lg font-bold mb-4">Edit Category</h2>
                <form action="{{ route('categories.update', $category) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label class="block font-bold">Category Name</label>
                        <input type="text" name="name" value="{{ $category->name }}" class="w-full border-gray-300 rounded-md">
                    </div>
                    <button type="submit" class="bg-indigo-600 text-black px-4 py-2 rounded">Update</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
