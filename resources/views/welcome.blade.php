@extends('layouts.public')

@section('title', 'Minhas Finanças')

@section('content')
<div class="min-h-screen flex flex-col">
    {{-- Navbar --}}
    <nav class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4 flex items-center justify-between">
            <a href="/" class="flex items-center gap-2 text-indigo-600 font-bold text-xl cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ config('app.name') }}
            </a>
            @if (Route::has('login'))
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/app/dashboard') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700 cursor-pointer transition-colors">
                            Painel
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-indigo-600 transition-colors cursor-pointer">
                            Entrar
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-lg hover:bg-indigo-700 cursor-pointer transition-colors">
                                Criar conta
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </nav>

    {{-- Hero --}}
    <section class="flex-1 flex items-center bg-gradient-to-br from-indigo-50 to-white">
        <div class="container mx-auto px-4 py-20 text-center">
            <span class="inline-block px-3 py-1 mb-6 text-xs font-semibold text-indigo-700 bg-indigo-100 rounded-full uppercase tracking-wider">
                Controle financeiro pessoal
            </span>
            <h1 class="text-4xl font-bold text-gray-900 mb-4 leading-tight">
                Organize suas finanças<br>
                <span class="text-indigo-600">com simplicidade</span>
            </h1>
            <p class="text-gray-500 text-lg mb-10 max-w-xl mx-auto">
                Registre receitas e despesas, categorize suas transações e acompanhe seu saldo em tempo real.
            </p>
            @auth
                <a href="{{ url('/app/dashboard') }}" class="inline-block px-8 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow hover:bg-indigo-700 cursor-pointer transition-colors text-lg">
                    Ir para o painel
                </a>
            @else
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-indigo-600 text-white font-semibold rounded-lg shadow hover:bg-indigo-700 cursor-pointer transition-colors text-lg">
                        Começar agora — é grátis
                    </a>
                @endif
            @endauth
        </div>
    </section>

    {{-- Features --}}
    <section class="bg-white py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-10">Tudo que você precisa</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6 rounded-xl bg-gray-50 border border-gray-100">
                    <div class="flex justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Registre receitas</h3>
                    <p class="text-sm text-gray-500">Cadastre suas fontes de renda e acompanhe quanto entra todo mês.</p>
                </div>
                <div class="text-center p-6 rounded-xl bg-gray-50 border border-gray-100">
                    <div class="flex justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Controle despesas</h3>
                    <p class="text-sm text-gray-500">Registre seus gastos por categoria e identifique onde economizar.</p>
                </div>
                <div class="text-center p-6 rounded-xl bg-gray-50 border border-gray-100">
                    <div class="flex justify-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-800 mb-2">Visualize o saldo</h3>
                    <p class="text-sm text-gray-500">Veja seu saldo atualizado e o histórico de transações no painel.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-gray-100 text-center py-6 text-sm text-gray-400">
        &copy; {{ date('Y') }} {{ config('app.name') }}. Projeto de PDI.
    </footer>
</div>
@endsection
