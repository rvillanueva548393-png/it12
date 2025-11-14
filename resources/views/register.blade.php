<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Englesa BBQ Stall</title>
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

    <div class="gradient-background min-h-screen flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-md p-8 md:p-10 rounded-2xl shadow-xl">
            <!-- Header -->
            <div class="text-center">
                <div class="inline-block bg-purple-100 text-purple-600 p-3 rounded-xl mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-gray-900">Create Admin Account</h1>
                <p class="text-gray-500 mt-1">Register the first administrator</p>
            </div>

            <!-- Display Validation Errors -->
            @if ($errors->any())
                <div class="mt-6 bg-red-50 border border-red-200 text-red-700 p-3 rounded-lg">
                    <p class="font-bold">Error:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Registration Form -->
            <form id="registerForm" class="mt-6 space-y-4" method="POST" action="{{ route('register') }}">
                @csrf <!-- Laravel CSRF Protection -->
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="fname" class="text-sm font-medium text-gray-700">First Name</label>
                        <input type="text" id="fname" name="fname" class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm" value="{{ old('fname') }}" required autofocus>
                    </div>
                    <div>
                        <label for="lname" class="text-sm font-medium text-gray-700">Last Name</label>
                        <input type="text" id="lname" name="lname" class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm" value="{{ old('lname') }}" required>
                    </div>
                </div>

                <div>
                    <label for="username" class="text-sm font-medium text-gray-700">Username</label>
                    <input type="text" id="username" name="username" class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm" value="{{ old('username') }}" required>
                </div>

                <div>
                    <label for="password" class="text-sm font-medium text-gray-700">Password</label>
                    <input type="password" id="password" name="password" class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm" required>
                </div>

                <div>
                    <label for="password_confirmation" class="text-sm font-medium text-gray-700">Confirm Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm" required>
                </div>
                
                <button type="submit" class="w-full text-white py-3 px-4 rounded-lg font-semibold shadow-lg transition-all duration-300 ease-in-out" style="background-image: linear-gradient(to right, #667eea 0%, #764ba2 100%); background-size: 200% 100%;" onmouseover="this.style.backgroundPosition='right center'" onmouseout="this.style.backgroundPosition='left center'">
                    Register and Login
                </button>
            </form>

            <!-- Footer Link -->
            <div class="text-center mt-6">
                <a href="{{ route('login') }}" class="text-sm font-medium text-purple-600 hover:text-purple-500">
                    Already have an account? Login
                </a>
            </div>
        </div>
    </div>

</body>
</html>