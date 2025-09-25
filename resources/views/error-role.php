<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white shadow-lg rounded-lg p-8 max-w-md text-center">
       
        <div class="mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" 
                 class="w-16 h-16 text-red-500 mx-auto" 
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 9v2m0 4h.01M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9
                         4.03-9 9-9 9 4.03 9 9z" />
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-2">Access Denied</h1>
        
        <p class="text-gray-600 mb-6">
            You tried to access <span class="font-semibold">an admin page</span>, 
            but you are not logged in or your role is not authorized.
        </p>

        <div class="flex justify-center gap-4">
            <a href="{{ route('home') }}"
               class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300 text-gray-700 font-medium">
                Go Home
            </a>
            <a href="{{ route('login') }}" 
               class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 font-medium">
                Login
            </a>
        </div>
    </div>
</body>
</html>
