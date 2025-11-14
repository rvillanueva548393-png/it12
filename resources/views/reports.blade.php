{{--
This file extends the main app layout.
It provides content for the @yield('title'),
@yield('header_title'), and @yield('content') sections
in resources/views/layouts/app.blade.php
--}}

@extends('layouts.app')

@section('title', 'Reports - Englesa BBQ Stall')

@section('header_title', 'System Reports')

@section('content')
    
    <h1 class="text-3xl font-bold text-gray-900">System Reports</h1>
    <p class="text-gray-500 mt-1">A comprehensive overview of your inventory data</p>

    <!-- Search and Actions -->
    <div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4">
        <input type="text" placeholder="Search across all reports..." class="w-full sm:w-1/2 px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
        <div class="flex gap-2">
            <button class="bg-green-600 text-white px-4 py-2 rounded-lg font-medium flex items-center hover:bg-green-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="icon mr-2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 8.25H7.5a2.25 2.25 0 0 0-2.25 2.25v9a2.25 2.25 0 0 0 2.25 2.25h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25H15m0-3-3-3m0 0-3 3m3-3v12" /></svg>
                Export All
            </button>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium flex items-center hover:bg-blue-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="icon mr-2"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.38.034-.744.086-1.087.158A2.25 2.25 0 0 0 3.75 16.5v.75c0 .414.336.75.75.75h15c.414 0 .75-.336.75-.75v-.75a2.25 2.25 0 0 0-1.883-2.362a48.51 48.51 0 0 0-1.087-.158A48.867 48.867 0 0 0 12 13.5c-2.286 0-4.437.15-6.502.434Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5a2.25 2.25 0 0 0-2.25 2.25v.75c0 .414.336.75.75.75h3c.414 0 .75-.336.75-.75v-.75A2.25 2.25 0 0 0 12 4.5Z" /></svg>
                Print All
            </button>
            <button class="bg-gray-700 text-white px-4 py-2 rounded-lg font-medium flex items-center hover:bg-gray-800">
                Auto Refresh: OFF
            </button>
        </div>
    </div>

    <!-- Report KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
        <!-- Total Products -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 text-center">
            <div class="card-icon bg-blue-100 text-blue-600 mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.75-2.25A2.25 2.25 0 0 0 17.25 3H6.75a2.25 2.25 0 0 0-2.25 2.25L3.75 7.5m16.5 0v11.25c0 1.242-.984 2.25-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18.75V7.5m16.5 0c0-1.242-.984-2.25-2.25-2.25H5.25A2.25 2.25 0 0 0 3 7.5m16.5 0c0 1.242-.984-2.25-2.25-2.25H5.25A2.25 2.25 0 0 0 3 7.5M10.5 6a7.5 7.5 0 1 0 3 13.065M10.5 6a7.472 7.472 0 0 1 3 13.065" /></svg>
            </div>
            <p class="text-4xl font-bold text-gray-900 mt-3">9</p>
            <p class="text-sm text-gray-500 mt-1">Total Products</p>
        </div>
        
        <!-- Stock Value -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 text-center">
            <div class="card-icon bg-green-100 text-green-600 mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6v-.75a.75.75 0 0 1 .75-.75Zm0 0H21M3.75 6v1.5c0 .621.504 1.125 1.125 1.125h1.5c.621 0 1.125-.504 1.125-1.125V6H3.75Zm3 13.5v-1.5c0-.621.504-1.125 1.125-1.125h1.5c.621 0 1.125.504 1.125 1.125V19.5h-3.75Zm0-1.5h.008v.008H6.75v-.008Zm0 0-.008.008.008-.008Zm0 0 .008.008-.008-.008Zm-3 0v-1.5c0-.621.504-1.125 1.125-1.125h1.5c.621 0 1.125.504 1.125 1.125V18h-3.75Zm0 0h.008v.008H3.75v-.008Zm0 0-.008.008.008-.008Zm0 0 .008.008-.008-.008ZM9 6v1.5c0 .621.504 1.125 1.125 1.125h1.5c.621 0 1.125-.504 1.125-1.125V6H9Zm3 13.5v-1.5c0-.621.504-1.125 1.125-1.125h1.5c.621 0 1.125.504 1.125 1.125V19.5h-3.75Zm0-1.5h.008v.008H12v-.008Zm0 0-.008.008.008-.008Zm0 0 .008.008-.008-.008Zm-3 0v-1.5c0-.621.504-1.125 1.125-1.125h1.5c.621 0 1.125.504 1.125 1.125V18H9Zm0 0h.008v.008H9v-.008Zm0 0-.008.008.008-.008Zm0 0 .008.008-.008-.008Zm6 1.5v-1.5c0-.621.504-1.125 1.125-1.125h1.5c.621 0 1.125.504 1.125 1.125V19.5h-3.75Zm0-1.5h.008v.008H15v-.008Zm0 0-.008.008.008-.008Zm0 0 .008.008-.008-.008Zm-3 0v-1.5c0-.621.504-1.125 1.125-1.125h1.5c.621 0 1.125.504 1.125 1.125V18h-3.75Zm0 0h.008v.008H12v-.008Zm0 0-.008.0When 008.008-.008Zm0 0 .008.008-.008-.008Z" /></svg>
            </div>
            <p class="text-4xl font-bold text-gray-900 mt-3">₱54,530.00</p>
            <p class="text-sm text-gray-500 mt-1">Stock Value</p>
        </div>

        <!-- Total Sales -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 text-center">
            <div class="card-icon bg-purple-100 text-purple-600 mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25v-6h9v6m-9 0a3 3 0 0 0 3 3h.218a3 3 0 0 0 3-3m-9 0H7.5m9 0h3.375c.621 0 1.125-.504 1.125-1.125V4.125c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v6.75c0 .621.504 1.125 1.125 1.125H7.5" /></svg>
            </div>
            <p class="text-4xl font-bold text-gray-900 mt-3">₱1,585.00</p>
            <p class="text-sm text-gray-500 mt-1">Total Sales</p>
        </div>
        
        <!-- Products in Shortage -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 text-center">
            <div class="card-icon bg-yellow-100 text-yellow-600 mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.03-1.5-3.896 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
            </div>
            <p class="text-4xl font-bold text-gray-900 mt-3">1</p>
            <p class="text-sm text-gray-500 mt-1">Products in Shortage</p>
        </div>

        <!-- Loss from Spoilage -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 text-center">
            <div class="card-icon bg-red-100 text-red-600 mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" /></svg>
            </div>
            <p class="text-4xl font-bold text-gray-900 mt-3">₱150.00</p>
            <p class="text-sm text-gray-500 mt-1">Loss from Spoilage</p>
        </div>

        <!-- Restock Value -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 text-center">
            <div class="card-icon bg-cyan-100 text-cyan-600 mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.181M19.015 4.356v4.992m0 0h-4.992m4.992 0-3.181-3.181" /></svg>
            </div>
            <p class="text-4xl font-bold text-gray-900 mt-3">₱75.00</p>
            <p class="text-sm text-gray-500 mt-1">Restock Value</p>
        </div>
    </div>

@endsection