<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management System - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#1B1B29] h-screen flex items-center justify-center font-sans">

    <div x-data="{ showModal: {{ session('error') ? 'true' : 'false' }} }" class="relative w-full max-w-5xl h-[600px] bg-white rounded-lg shadow-2xl overflow-hidden flex flex-col items-center justify-center">

        <div class="absolute bottom-0 right-0 w-[80%] h-[70%] bg-[#8B1A40] rounded-tl-[100%] z-0"></div>
        <div class="absolute top-0 right-0 w-[40%] h-[100%] bg-[#1B1B29] rounded-bl-[100%] z-0"></div>

        <div class="relative z-10 text-center -mt-20">
            <h1 class="text-3xl font-bold text-[#1B1B29] mb-2">Inventory Management System</h1>
            <p class="text-gray-500 mb-8">Efficient tracking for ICT Laboratory assets</p>

            <button @click="showModal = true" class="bg-[#1B1B29] text-white px-8 py-2 rounded-full font-semibold hover:bg-gray-800 transition">
                Ready to Work?
            </button>
        </div>

        <div class="relative z-10 mt-6 flex justify-center">
            <img src="{{ asset('img/login-bg.png') }}" alt="Login Illustration" class="w-[450px] h-auto object-contain">
        </div>

        <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div @click.away="showModal = false" class="bg-white w-full max-w-md rounded-2xl p-8 relative shadow-xl">

                <button @click="showModal = false" class="absolute top-4 right-4 text-gray-500 hover:text-black">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="flex items-center space-x-3 mb-6 border-b pb-4">
                    <div class="w-8 h-8 rounded-full bg-blue-900 flex items-center justify-center text-white text-xs font-bold">ICT</div>
                    <div>
                        <h2 class="text-lg font-bold text-blue-900 leading-tight">Inventory</h2>
                        <p class="text-xs text-gray-500">Laboratorium ICT</p>
                    </div>
                </div>

                <h3 class="text-2xl font-bold text-center text-[#1B1B29] mb-6">LOGIN</h3>

                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm text-center">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <div class="flex items-center border rounded-lg px-3 py-2 bg-white outline-none focus-within:ring-2 focus-within:ring-blue-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            <input type="text" name="username" placeholder="Enter your username..." value="{{ old('username') }}" required class="w-full focus:outline-none bg-transparent">
                        </div>
                    </div>

                    <div class="mb-8" x-data="{ showPassword: false }">
                        <div class="flex items-center border rounded-lg px-3 py-2 bg-white outline-none focus-within:ring-2 focus-within:ring-blue-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Enter your password..." required class="w-full focus:outline-none bg-transparent">
                            <button type="button" @click="showPassword = !showPassword" class="text-gray-400 focus:outline-none">
                                <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showPassword" style="display: none;" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex justify-between space-x-4">
                        <button type="button" @click="showModal = false" class="w-1/2 py-2 border border-gray-300 rounded-lg text-gray-700 font-semibold hover:bg-gray-50 transition">
                            Cancel
                        </button>
                        <button type="submit" class="w-1/2 py-2 bg-[#1B1B29] text-white rounded-lg font-semibold hover:bg-gray-800 transition">
                            Login
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>
</body>
</html>
