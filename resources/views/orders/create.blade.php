<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <h3 class="text-lg font-bold mb-4">Record a New Transaction</h3>
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block font-bold">Select Customer</label>
                        <select name="customer_id" class="w-full border-gray-300 rounded-md">
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold">Select Product</label>
                        <select name="product_id" class="w-full border-gray-300 rounded-md">
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">
                                    {{ $product->name }} (In Stock: {{ $product->stock_quantity }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold">Quantity</label>
                        <input type="number" name="quantity" value="1" min="1" class="w-full border-gray-300 rounded-md">
                    </div>

                    <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded font-bold">Process Sale</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
