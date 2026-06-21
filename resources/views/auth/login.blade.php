@extends('layouts.public')

@section('title', 'Entrar — ' . config('app.name'))

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 px-4 py-16">
    <div class="w-full max-w-md">

        {{-- Logo / Brand --}}
        <div class="text-center mb-10">
            <a href="/" class="inline-flex flex-col items-center gap-3 cursor-pointer">
                <span class="flex items-center justify-center w-14 h-14 rounded-2xl bg-indigo-600 shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
                <span class="text-xl font-bold text-gray-900">{{ config('app.name') }}</span>
            </a>
            <h1 class="mt-5 text-2xl font-semibold text-gray-800">Acesse sua conta</h1>
            <p class="text-sm text-gray-500 mt-2">Informe suas credenciais para continuar</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-10">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- E-mail --}}
                <div class="mb-6">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">E-mail</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                        class="w-full px-4 py-3 rounded-lg border @error('email') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                        placeholder="voce@email.com"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Senha --}}
                <div class="mb-8">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Senha</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="current-password"
                        required
                        class="w-full px-4 py-3 rounded-lg border @error('password') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                        placeholder="••••••••"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-sm cursor-pointer transition-colors">
                    Entrar
                </button>
            </form>
        </div>

        {{-- Link para registro --}}
        <p class="text-center text-sm text-gray-500 mt-8">
            Não tem uma conta?
            <a href="{{ route('register') }}" class="text-indigo-600 hover:underline font-medium cursor-pointer">Criar conta</a>
        </p>
    </div>
</div>
@endsection
