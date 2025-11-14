{{--
This file extends the main app layout.
It provides content for the @yield('title'),
@yield('header_title'), and @yield('content') sections
in resources/views/layouts/app.blade.php
--}}

@extends('layouts.app')

@section('title', 'Dashboard - Englesa BBQ Stall')

@section('header_title', 'Management Dashboard')

@section('content')
    
    <h1 class="text-3xl font-bold text-gray-900">Dashboard Overview</h1>
    <p class="text-gray-500 mt-1">Monitor your inventory performance and key metrics</p>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
        <button class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 flex items-center justify-center font-medium text-gray-700 hover:bg-gray-50">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="icon mr-2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
            Add Product
        </button>
        <button class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 flex items-center justify-center font-medium text-gray-700 hover:bg-gray-50">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="icon mr-2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25v-6h9v6m-9 0a3 3 0 0 0 3 3h.218a3 3 0 0 0 3-3m-9 0H7.5m9 0h3.375c.621 0 1.125-.504 1.125-1.125V4.125c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v6.75c0 .621.504 1.125 1.125 1.125H7.5" /></svg>
                            New Purchase
        </button>
        <button class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 flex items-center justify-center font-medium text-gray-700 hover:bg-gray-50">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="icon mr-2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.24-.22 2.45-.62 3.58a.75.75 0 0 1-.94.49l-1.31-.39a.75.75 0 0 0-.81.3l-.62 1.54a.75.75 0 0 1-.73.52h-2.18a.75.75 0 0 1-.73-.52l-.62-1.54a.75.75 0 0 0-.81-.3l-1.31.39a.75.75 0 0 1-.94-.49A11.902 11.902 0 0 1 3 12c0-1.24.22-2.45.62-3.58a.75.75 0 0 1 .94-.49l1.31.39a.75.75 0 0 0 .81-.3l.62-1.54a.75.75 0 0 1 .73-.52h2.18a.75.75 0 0 1 .73.52l.62 1.54a.75.75 0 0 0 .81.3l1.31-.39a.75.75 0 0 1 .94.49A11.902 11.902 0 0 1 21 12Z" /></svg>
            Point of Sale
        </a>
        <a href="{{ route('reports') }}" class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 flex items-center justify-center font-medium text-gray-700 hover:bg-gray-50">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="icon mr-2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" /></svg>
            View Reports
        </a>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-6">
        <!-- Total Products -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
            <div class="flex items-center">
                <div class="card-icon bg-blue-100 text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.75-2.25A2.25 2.25 0 0 0 17.25 3H6.75a2.25 2.25 0 0 0-2.25 2.25L3.75 7.5m16.5 0v11.25c0 1.242-.984 2.25-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18.75V7.5m16.5 0c0-1.242-.984-2.25-2.25-2.25H5.25A2.25 2.25 0 0 0 3 7.5m16.5 0c0 1.242-.984-2.25-2.25-2.25H5.25A2.25 2.25 0 0 0 3 7.5M10.5 6a7.5 7.5 0 1 0 3 13.065M10.5 6a7.472 7.472 0 0 1 3 13.065" /></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">TOTAL PRODUCTS</p>
                    <!-- FIX: Changed to $productCount (camelCase) -->
                    <p class="text-4xl font-bold text-gray-900">{{ $productCount }}</p>
                </div>
            </div>
            <div class="mt-4 text-green-600 text-sm font-medium flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4 mr-1"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                Live data
            </div>
        </div>

        <!-- Total Sales -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
            <div class="flex items-center">
                <div class="card-icon bg-green-100 text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.879M7.5 19.5l3.75-3.75M12 6V4.5m0 15V18m3-2.818-.879.879M16.5 19.5l-3.75-3.75M12 6V4.5m0 15V18" /></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">TOTAL SALES</p>
                    <!-- FIX: Changed to $salesCount (camelCase) -->
                    <p class="text-4xl font-bold text-gray-900">{{ $salesCount }}</p>
                </div>
            </div>
            <div class="mt-4 text-blue-600 text-sm font-medium flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4 mr-1"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                Transactions
            </div>
        </div>

        <!-- Total Purchases -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
            <div class="flex items-center">
                <div class="card-icon bg-purple-100 text-purple-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25v-6h9v6m-9 0a3 3 0 0 0 3 3h.218a3 3 0 0 0 3-3m-9 0H7.5m9 0h3.375c.621 0 1.125-.504 1.125-1.125V4.125c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v6.75c0 .621.504 1.125 1.125 1.125H7.5" /></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">TOTAL PURCHASES</p>
                    <!-- FIX: Changed to $purchaseCount (camelCase) -->
                    <p class="text-4xl font-bold text-gray-900">{{ $purchaseCount }}</p>
                </div>
            </div>
            <div class="mt-4 text-blue-600 text-sm font-medium flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4 mr-1"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                Items purchased
            </div>
        </div>

        <!-- Spoilage Events -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100">
            <div class="flex items-center">
                <div class="card-icon bg-yellow-100 text-yellow-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.03-1.5-3.896 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">SPOILAGE EVENTS</p>
                    <!-- FIX: Changed to $spoilageCount (camelCase) -->
                    <p class="text-4xl font-bold text-gray-900">{{ $spoilageCount }}</p>
                </div>
            </div>
            <div class="mt-4 text-red-600 text-sm font-medium flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4 mr-1"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.03-1.5-3.896 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                Events recorded
            </div>
        </div>
    </div>

    <!-- Placeholder for charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 h-64 flex items-center justify-center text-gray-400">
            Purchase Trends (Chart Placeholder)
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 h-64 flex items-center justify-center text-gray-400">
            Sales Performance (Chart Placeholder)
        </div>
    </div>

@endsection