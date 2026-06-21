<header class="bg-white shadow-sm">
    <div class="container mx-auto max-w-6xl px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-8">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-indigo-600 font-semibold text-lg cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ config('app.name') }}
            </a>

            <nav class="flex items-center gap-1">
                <a href="{{ route('dashboard') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium cursor-pointer transition-colors
                          {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                    Dashboard
                </a>
                <a href="{{ route('transactions.index') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium cursor-pointer transition-colors
                          {{ request()->routeIs('transactions.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50' }}">
                    Transações
                </a>
            </nav>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-gray-500 hover:text-red-600 cursor-pointer transition-colors">
                Sair
            </button>
        </form>
    </div>
</header>
