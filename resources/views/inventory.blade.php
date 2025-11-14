{{--
This file extends the main app layout.
It shows a table of all products.
--}}

@extends('layouts.app')

@section('title', 'Inventory - Englesa BBQ Stall')

@section('header_title', 'Inventory Management')

@section('content')
    
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Inventory</h1>
            <p class="text-gray-500 mt-1">Manage all your product stock levels.</p>
        </div>
        <button class="bg-purple-600 text-white px-5 py-3 rounded-lg font-semibold flex items-center hover:bg-purple-700 shadow-md transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5 mr-2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Add New Product
        </button>
    </div>

    <!-- Inventory Table -->
    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product ID</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product Name</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Measurement</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    
                    {{-- Loop through all products passed from the controller --}}
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $product->product_id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $product->product_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold {{ $product->product_stock < 10 ? 'text-red-600' : 'text-green-600' }}">
                                {{ $product->product_stock }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">₱{{ number_format($product->product_price, 2) }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $product->product_measurement }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="#" class="text-purple-600 hover:text-purple-900">Edit</a>
                                <a href="#" class="text-red-600 hover:text-red-900 ml-4">Delete</a>
                            </td>
                        </tr>
                    @empty
                        {{-- This shows if the $products variable is empty --}}
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                <div class="flex flex-col items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 text-gray-400 mb-2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.75-2.25A2.25 2.25 0 0 0 17.25 3H6.75a2.25 2.25 0 0 0-2.25 2.25L3.75 7.5m16.5 0v11.25c0 1.242-.984 2.25-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18.75V7.5m16.5 0c0-1.242-.984-2.25-2.25-2.25H5.25A2.25 2.25 0 0 0 3 7.5m16.5 0c0 1.242-.984-2.25-2.25-2.25H5.25A2.25 2.25 0 0 0 3 7.5M10.5 6a7.5 7.5 0 1 0 3 13.065M10.5 6a7.472 7.472 0 0 1 3 13.065" />
                                    </svg>
                                    <h3 class="text-lg font-semibold text-gray-700">No Products Found</h3>
                                    <p>Get started by adding your first product.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    
                </tbody>
            </table>
        </div>
    </div>
@endsection