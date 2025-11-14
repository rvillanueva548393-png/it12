<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Englesa BBQ Stall</title>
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
        /* Custom gradient from your login prototype */
        .gradient-background {
            background-image: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- 
      ======================================================================
      LOGIN SCREEN (Based on Figure 6)
      ======================================================================
    -->
    <div id="loginScreen" class="gradient-background min-h-screen flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md p-8 md:p-10 rounded-2xl shadow-xl">
            <!-- Header -->
            <div class="text-center">
                <div class="inline-block bg-purple-100 text-purple-600 p-3 rounded-xl mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.75-2.25A2.25 2.25 0 0 0 17.25 3H6.75a2.25 2.25 0 0 0-2.25 2.25L3.75 7.5m16.5 0v11.25c0 1.242-.984 2.25-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18.75V7.5m16.5 0c0-1.242-.984-2.25-2.25-2.25H5.25A2.25 2.25 0 0 0 3 7.5m16.5 0c0 1.242-.984 2.25-2.25-2.25H5.25A2.25 2.25 0 0 0 3 7.5M10.5 6a7.5 7.5 0 1 0 3 13.065M10.5 6a7.472 7.472 0 0 1 3 13.065" />
                    </svg>                      
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Welcome Back</h1>
                <p class="text-gray-500 mt-1">Inventory Management System</p>
            </div>

            <!-- Info Box -->
            <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded-lg mt-6 flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2 flex-shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 0 1-4.5-4.5V7.5a4.5 4.5 0 0 1 4.5-4.5h3.879a1.5 1.5 0 0 1 1.06.44l2.122 2.12a1.5 1.5 0 0 1 .44 1.06V9M9 15.185V18a1.5 1.5 0 0 0 1.5 1.5h3.879a1.5 1.5 0 0 0 1.06-.44l2.122-2.12a1.5 1.5 0 0 0 .44-1.06V11.25M9 15.185h1.5a1.5 1.5 0 0 1 1.5 1.5v.665a.75.75 0 0 0 .75.75h.666a.75.75 0 0 0 .75-.75v-.665a1.5 1.5 0 0 1 1.5-1.5H15M9 15.185h1.879a.75.75 0 0 1 .53.22l2.122 2.12a.75.75 0 0 1 .22.53V18a.75.75 0 0 1-.75.75h-.666a.75.75 0 0 1-.75-.75v-.665a.75.75 0 0 0-.75-.75h-.666a.75.75 0 0 0-.75.75v.665a.75.75 0 0 1-.75.75H9.75a.75.75 0 0 1-.75-.75V15.185Z" />
                </svg>
                <p class="text-sm">Streamline your inventory operations with our modern management system</p>
            </div>

            <!-- 
                This form will later POST to your login controller.
                Add @csrf directive inside for security.
            -->
            <form id="loginForm" class="mt-6 space-y-4" method="POST" action="{{ route('login') }}">
                @csrf <!-- Laravel CSRF Protection -->
                <div>
                    <label for="username" class="text-sm font-medium text-gray-700">Username or Email</label>
                    <!-- I removed the value="tan@gmail.com" from this input -->
                    <input type="text" id="username" name="username" class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500" placeholder="Username or Email" required>
                </div>
                <div>
                    <label for="password" class="text-sm font-medium text-gray-700">Password</label>
                    <!-- I removed the value="••••••••" from this input -->
                    <input type="password" id="password" name="password" class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500" placeholder="Password" required>
                </div>
                
                <button type="submit" class="w-full text-white py-3 px-4 rounded-lg font-semibold shadow-lg transition-all duration-300 ease-in-out" style="background-image: linear-gradient(to right, #667eea 0%, #764ba2 100%); background-size: 200% 100%;" onmouseover="this.style.backgroundPosition='right center'" onmouseout="this.style.backgroundPosition='left center'">
                    Login to Dashboard
                </button>
            </form>

            <!-- Footer Link -->
            <div class="text-center mt-6">
                <!-- Update this link to point to the 'register' route -->
                <a href="{{ route('register') }}" class="text-sm font-medium text-purple-600 hover:text-purple-500">
                    Register New Admin Account
                </a>
            </div>
        </div>
    </div>

</body>
</html>