<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Product') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form action="{{ route('products.update', $product) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Product Name</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border-gray-300 rounded-md">
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold mb-2">Category</label>
                        <select name="category_id" class="w-full border-gray-300 rounded-md">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="mb-4">
                            <label class="block font-bold mb-2">Price ($)</label>
                            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="w-full border-gray-300 rounded-md">
                        </div>
                        <div class="mb-4">
                            <label class="block font-bold mb-2">Stock</label>
                            <input type="number" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}" class="w-full border-gray-300 rounded-md">
                        </div>
                    </div>

                    <div class="flex justify-end mt-4">
                        <a href="{{ route('products.index') }}" class="mr-4 text-gray-600 pt-2">Cancel</a>
                        <button type="submit" class="bg-indigo-600 text-black px-4 py-2 rounded shadow">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
