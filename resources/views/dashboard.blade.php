<x-app-layout>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <style>
        body {
            font-family: 'Kantumruy Pro', sans-serif;
            background-color: #f3f4f6;
        }

        .stat-card {
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>

    <div class="flex min-h-screen">
        <div class="flex-1">
            <div class="py-8 px-4 sm:px-6 lg:px-8">

                <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-500">Dashboard Overview</h2>
                        <p class="text-sm text-gray-500">Inventory Management Collection Data</p>
                    </div>
                    {{-- <div class="mt-4 md:mt-0">
                        <button
                            class="flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 shadow-md shadow-red-200 transition">
                            <i class="ph ph-plus-circle"></i> add new product
                        </button>
                    </div> --}}
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                    <div
                        class="stat-card bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-2xl">
                            <i class="ph ph-package"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-bold">Total Products</p>
                            <p class="text-2xl font-black text-gray-800">{{ $products->count() }}</p>
                        </div>
                    </div>

                    <div
                        class="stat-card bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center text-2xl">
                            <i class="ph ph-squares-four"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-bold">Categories</p>
                            <p class="text-2xl font-black text-gray-800">{{ $categories->count() }}</p>
                        </div>
                    </div>

                    <div
                        class="stat-card bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-2xl">
                            <i class="ph ph-shopping-cart-simple"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-bold">Total Purchasing</p>
                            <p class="text-2xl font-black text-gray-800">{{ $orders->count() }}</p>
                        </div>
                    </div>

                    <div
                        class="stat-card bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div
                            class="w-12 h-12 bg-yellow-50 text-yellow-600 rounded-xl flex items-center justify-center text-2xl">
                            <i class="ph ph-users"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400 uppercase font-bold">Customer</p>
                            <p class="text-2xl font-black text-gray-800">{{ $customers->count() }}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                            <h3 class="font-bold text-gray-700">Latest Order</h3>
                            <a href="#" class="text-xs text-blue-600 hover:underline">view all</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50 text-gray-400 text-xs uppercase">
                                    <tr>
                                        <th class="px-6 py-4">Code</th>
                                        <th class="px-6 py-4">Customer</th>
                                        <th class="px-6 py-4 text-center">Status</th>
                                        <th class="px-6 py-4 text-right">Total Price</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($orders as $order)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-4 font-mono text-sm text-blue-600 font-bold">
                                                #{{ $order->order_number }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-600">{{ $order->customer->name }}
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span
                                                    class="px-3 py-1 rounded-full text-[10px] font-bold uppercase {{ $order->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                                    {{ $order->status }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-right font-bold text-gray-900">
                                                ${{ number_format($order->total_amount, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="p-6 border-b border-gray-50 flex justify-between items-center">
                            <h3 class="font-bold text-gray-700">New Product</h3>
                            <a href="#" class="text-xs text-blue-600 hover:underline">Manage Stocks</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50 text-gray-400 text-xs uppercase">
                                    <tr>
                                        <th class="px-6 py-4">Product Name</th>
                                        <th class="px-6 py-4">Category</th>
                                        <th class="px-6 py-4 text-center">Stock</th>
                                        <th class="px-6 py-4 text-right">Price</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($products as $product)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-6 py-4 text-sm text-gray-700 font-medium">
                                                {{ $product->name }}
                                            </td>
                                            <td class="px-6 py-4 text-xs">
                                                <span class="px-2 py-1 bg-gray-100 text-gray-500 rounded">
                                                    {{ $product->category->name }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span
                                                    class="text-sm font-bold {{ $product->stock_quantity < 10 ? 'text-red-600' : 'text-gray-600' }}">
                                                    {{ $product->stock_quantity }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-right text-sm font-bold text-gray-900">
                                                ${{ number_format($product->price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
