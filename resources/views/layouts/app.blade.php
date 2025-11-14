<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Englesa BBQ Stall')</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        /* Simple icon component */
        .icon {
            width: 1.25rem;
            height: 1.25rem;
            stroke-width: 1.5;
        }
        .sidebar-icon {
            width: 1.5rem;
            height: 1.5rem;
            stroke-width: 1.5;
        }
        .card-icon {
             width: 2.5rem;
             height: 2.5rem;
             padding: 0.5rem;
             border-radius: 0.5rem;
        }
        
        /* Custom scrollbar */
        .sidebar-nav::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar-nav::-webkit-scrollbar-track {
            background: #f8f7ff;
            border-radius: 10px;
        }
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: #dcd9f0;
            border-radius: 10px;
        }
        .sidebar-nav::-webkit-scrollbar-thumb:hover {
            background: #c9c5e0;
        }
    </style>
</head>
<body class="bg-gray-100">

    <div class="flex min-h-screen">
        <!-- 
          ==============================================================
          SIDEBAR
          ==============================================================
        -->
        <nav class="w-64 bg-white shadow-lg flex-shrink-0 flex flex-col" style="background-color: #f8f7ff;">
            <!-- Sidebar Header -->
            <div class="py-6 px-4" style="background-color: #4338ca;">
                <div class="flex items-center">
                    <div class="p-2 bg-purple-200 bg-opacity-50 rounded-lg">
                       <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.75-2.25A2.25 2.25 0 0 0 17.25 3H6.75a2.25 2.25 0 0 0-2.25 2.25L3.75 7.5m16.5 0v11.25c0 1.242-.984 2.25-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18.75V7.5m16.5 0c0-1.242-.984-2.25-2.25-2.25H5.25A2.25 2.25 0 0 0 3 7.5m16.5 0c0 1.242-.984-2.25-2.25-2.25H5.25A2.25 2.25 0 0 0 3 7.5M10.5 6a7.5 7.5 0 1 0 3 13.065M10.5 6a7.472 7.472 0 0 1 3 13.065" />
                       </svg>
                    </div>
                    <span class="ml-3 text-2xl font-bold text-white">Inventory</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <div class="p-4 space-y-2 flex-1 overflow-y-auto sidebar-nav">
                <span class="text-xs font-semibold text-gray-500 uppercase px-3">Main</span>
                
                <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-3 rounded-lg font-medium 
                    {{ request()->routeIs('dashboard') ? 'bg-purple-100 text-purple-700 font-semibold' : 'text-gray-600 hover:bg-purple-100 hover:text-purple-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="sidebar-icon mr-3"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25v-2.25ZM13.5 6A2.25 2.25 0 0 1 15.75 3.75h2.25A2.25 2.25 0 0 1 20.25 6v2.25a2.25 2.25 0 0 1-2.25 2.25h-2.25A2.25 2.25 0 0 1 13.5 8.25V6ZM13.5 15.75A2.25 2.25 0 0 1 15.75 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25h-2.25a2.25 2.25 0 0 1-2.25-2.25v-2.25Z" /></svg>
                    Dashboard
                </a>
                
                <!-- THIS LINK IS NOW FIXED -->
                <a href="{{ route('inventory') }}" class="flex items-center px-3 py-3 rounded-lg font-medium 
                    {{ request()->routeIs('inventory') ? 'bg-purple-100 text-purple-700 font-semibold' : 'text-gray-600 hover:bg-purple-100 hover:text-purple-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="sidebar-icon mr-3"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 7.125C2.25 6.504 2.754 6 3.375 6h6c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6A1.125 1.125 0 0 1 2.25 10.875v-3.75ZM14.25 8.625c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v8.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 0 1-1.125-1.125v-8.25ZM3.75 16.125c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v2.25c0 .621-.504 1.125-1.125 1.125h-5.25A1.125 1.125 0 0 1 3.75 18.375v-2.25Z" /></svg>
                    Inventory
                </a>

                <a href="#" class="flex items-center px-3 py-3 text-gray-600 rounded-lg hover:bg-purple-100 hover:text-purple-700 font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="sidebar-icon mr-3"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25v-6h9v6m-9 0a3 3 0 0 0 3 3h.218a3 3 0 0 0 3-3m-9 0H7.5m9 0h3.375c.621 0 1.125-.504 1.125-1.125V4.125c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v6.75c0 .621.504 1.125 1.125 1.125H7.5" /></svg>
                    POS
                </a>
                <a href="#" class="flex items-center px-3 py-3 text-gray-600 rounded-lg hover:bg-purple-100 hover:text-purple-700 font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="sidebar-icon mr-3"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-1.5h5.25m-5.25 0h5.25m-5.25 0H12m-6.75 0H12M3 12h18M3 12c0-1.24.99-2.25 2.25-2.25h13.5A2.25 2.25 0 0 1 21 12M3 12c0 1.24.99 2.25 2.25 2.25h13.5A2.25 2.25 0 0 0 21 12M3 12v6.75A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V12" /></svg>
                    Receipts
                </a>
                <a href="#" class="flex items-center px-3 py-3 text-gray-600 rounded-lg hover:bg-purple-100 hover:text-purple-700 font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="sidebar-icon mr-3"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h(1.5v.75m-1.5-6.75v.75m0 3v.75m0 3v.75M9 12h6v.75m-6-3v.75m0 3v.75m0 3v.75m-3-1.5h.75m-.75 3h.75m-.75 3h.75m3-1.5h.75m-.75 3h.75m-.75 3h.75M9 12h6M9 12H6m3 0h3M9 12v6.75m0-6.75v-2.25m0 9v-2.25M12 12v6.75m0-6.75v-2.25m0 9v-2.25m-3-6.75v-2.25m0 2.25v6.75m3-6.75v-2.25m0 2.25v6.75" /></svg>
                    Purchases
                </a>

                <span class="text-xs font-semibold text-gray-500 uppercase px-3 pt-4 inline-block">Analytics</span>

                <a href="#" class="flex items-center px-3 py-3 text-gray-600 rounded-lg hover:bg-purple-100 hover:text-purple-700 font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="sidebar-icon mr-3"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.75-2.25A2.25 2.25 0 0 0 17.25 3H6.75a2.25 2.25 0 0 0-2.25 2.25L3.75 7.5M10.5 14.25L12 12m0 0 1.5 2.25M12 12l-1.5 2.25M12 12l1.5-2.25M12 12l-1.5-2.25m-2.25 6.75m2.25 0L12 18.75m0 0l-1.5-2.25m1.5 2.25L12 15m0 3.75L13.5 15m0 0l1.5 2.25m-1.5-2.25L15 15m0 0l1.5-2.25m-1.5 2.25L15 12.75M3.75 7.5h16.5v11.25c0 1.242-1.008 2.25-2.25 2.25H6c-1.242 0-2.25-1.008-2.25-2.25V7.5Z" /></svg>
                    Spoilage
                </a>
                <a href="{{ route('reports') }}" class="flex items-center px-3 py-3 rounded-lg font-medium 
                    {{ request()->routeIs('reports') ? 'bg-purple-100 text-purple-700 font-semibold' : 'text-gray-600 hover:bg-purple-100 hover:text-purple-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="sidebar-icon mr-3"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" /></svg>

                    Reports
                </a>

                <span class="text-xs font-semibold text-gray-500 uppercase px-3 pt-4 inline-block">Administration</span>
                <a href="#" class="flex items-center px-3 py-3 text-gray-600 rounded-lg hover:bg-purple-100 hover:text-purple-700 font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="sidebar-icon mr-3"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.588A12.09 12.09 0 0 0 21 12c0-2.828-1.12-5.545-2.93-7.49a12.042 12.042 0 0 0-7.57-2.93c-2.828 0-5.545 1.12-7.49 2.93A12.042 12.042 0 0 0 1.5 12c0 2.828 1.12 5.545 2.93 7.49A12.042 12.042 0 0 0 9 21.43c2.828 0 5.545-1.12 7.49-2.93a12.042 12.042 0 0 0 1.51-1.78Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                    User Management
                </a>
            </div>

            <!-- Sidebar Footer (User Info & Logout) -->
            <div class="p-4 border-t border-gray-200" style="border-color: #e0ddef;">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-purple-600 text-white flex items-center justify-center font-bold text-lg">
                        {{-- Show the first letter of the user's first name --}}
                        {{ substr(Auth::user()->fname, 0, 1) }}
                    </div>
                    <div class="ml-3">
                        {{-- Show the user's full name --}}
                        <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->fname }} {{ Auth::user()->lname }}</p>
                        <p class="text-xs text-gray-500">{{ Auth::user()->user_type }}</p>
                    </div>
                </div>
                <!-- Logout Form -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left flex items-center mt-4 px-3 py-2 text-gray-600 rounded-lg hover:bg-red-100 hover:text-red-700 font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="sidebar-icon mr-3"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3h8.25" /></svg>
                        Logout
                    </button>
                </form>
            </div>
        </nav>

        <!-- 
          ==============================================================
          MAIN CONTENT AREA
          ==============================================================
        -->
        <main class="flex-1">
            <!-- Top Header Bar -->
            <header class="bg-white shadow-sm p-4 flex justify-between items-center">
                <div>
                    {{-- This title is now dynamic --}}
                    <h2 class="text-lg font-semibold text-gray-700">@yield('header_title', 'Dashboard')</h2>
                    <p class="text-sm text-gray-500" id="currentDate">Loading date...</p>
                </div>
                <div class="flex items-center">
                    <button class="p-2 rounded-full hover:bg-gray-100">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-gray-500">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.04 5.454 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                    </button>
                    <!-- User info is now in the sidebar footer, so this is removed -->
                </div>
            </header>

            <!-- 
              ==============================================================
              DYNAMIC CONTENT
              This @yield('content') is where your page (dashboard, reports, etc.)
              will be injected.
              ==============================================================
            -->
            <div class="p-6">
                @yield('content')
            </div>

        </main>
    </div>

    <script>
        // --- Date Update ---
        try {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                hour12: true
            };
            const formattedDate = now.toLocaleDateString('en-US', options).replace(' at', ' at');
            document.getElementById('currentDate').textContent = formattedDate;
        } catch (e) {
            console.error("Failed to update date:", e);
            document.getElementById('currentDate').textContent = "Error loading date.";
        }
    </script>

</body>
</html>