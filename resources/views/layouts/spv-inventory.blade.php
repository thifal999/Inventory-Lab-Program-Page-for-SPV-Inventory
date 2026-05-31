<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SPV Inventory')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('head')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#f3f4f6] font-sans h-screen flex p-4">
    <div class="bg-white w-full rounded-2xl shadow-2xl flex overflow-hidden min-h-0 h-full max-h-[calc(100vh-2rem)]">
        <aside class="w-64 bg-white border-r flex flex-col p-6 shrink-0">
            <div class="mb-10">
                <h2 class="text-xl font-bold text-[#0b1f5f]">Inventory</h2>
                <p class="text-xs text-gray-500">Laboratory ICT</p>
            </div>

            <nav class="flex-1 space-y-2 text-sm">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg {{ ($activeMenu ?? '') === 'dashboard' ? 'bg-[#0b1f5f] text-white' : 'hover:bg-gray-100 text-gray-700' }}">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('users.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg {{ ($activeMenu ?? '') === 'users' ? 'bg-[#0b1f5f] text-white' : 'hover:bg-gray-100 text-gray-700' }}">
                    <i class="fa-solid fa-users"></i>
                    <span>User</span>
                </a>
                {{-- Tambahkan ini setelah link "User" --}}
                <a href="{{ route('laboratory.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg {{ ($activeMenu ?? '') === 'laboratory' ? 'bg-[#0b1f5f] text-white' : 'hover:bg-gray-100 text-gray-700' }}">
                    <i class="fa-solid fa-flask"></i>
                    <span>Laboratory</span>
                </a>
                <a href="{{ route('lab-request.index') }}"
                    class="flex items-center gap-3 px-3 py-2 rounded-lg {{ ($activeMenu ?? '') === 'lab-request' ? 'bg-[#0b1f5f] text-white' : 'hover:bg-gray-100 text-gray-700' }}">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <span>Lab Request</span>
                </a>
            </nav>

            <form action="{{ route('logout') }}" method="POST" class="pt-6 border-t">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-red-600 hover:bg-red-50">
                    <i class="fa-solid fa-right-from-bracket mr-2"></i>Logout
                </button>
            </form>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden min-w-0">
            <header class="px-6 py-4 border-b flex items-center justify-between shrink-0">
                <h1 class="text-3xl font-bold text-gray-900">@yield('page-title', 'Admin Dashboard')</h1>
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->nama ?? 'SPV' }}</p>
                        <p class="text-xs text-gray-500">{{ auth()->user()->role ?? 'SPV Inventory' }}</p>
                    </div>
                    <form action="{{ route('profile.upload') }}" method="POST" enctype="multipart/form-data" x-data>
                        @csrf
                        <input type="file" name="foto_profil" class="hidden" x-ref="photoInput" @change="$el.form.submit()">
                        <img
                            @click="$refs.photoInput.click()"
                            src="{{ auth()->user()->foto_profil ? asset('storage/' . auth()->user()->foto_profil) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->nama ?? 'SPV') . '&background=0b1f5f&color=fff' }}"
                            alt="Profile"
                            class="w-10 h-10 rounded-full object-cover cursor-pointer border hover:opacity-80"
                        >
                    </form>
                </div>
            </header>

            <main class="flex-1 p-6 overflow-y-auto">
                @if(session('success'))
                    <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    @stack('modals')
    @stack('scripts')
</body>
</html>
