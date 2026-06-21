@extends('layouts.public')

@section('title', 'Criar conta — ' . config('app.name'))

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
            <h1 class="mt-5 text-2xl font-semibold text-gray-800">Crie sua conta</h1>
            <p class="text-sm text-gray-500 mt-2">Comece a controlar suas finanças hoje</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-10">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Nome --}}
                <div class="mb-6">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nome completo</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        autocomplete="name"
                        required
                        class="w-full px-4 py-3 rounded-lg border @error('name') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                        placeholder="Seu nome"
                    >
                    @error('name')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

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
                <div class="mb-6">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Senha</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="new-password"
                        required
                        class="w-full px-4 py-3 rounded-lg border @error('password') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                        placeholder="Mínimo 8 caracteres"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirmação de Senha --}}
                <div class="mb-8">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirmar senha</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        autocomplete="new-password"
                        required
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                        placeholder="Repita a senha"
                    >
                </div>

                {{-- Submit --}}
                <button type="submit" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-sm cursor-pointer transition-colors">
                    Criar conta
                </button>
            </form>
        </div>

        {{-- Link para login --}}
        <p class="text-center text-sm text-gray-500 mt-8">
            Já tem uma conta?
            <a href="{{ route('login') }}" class="text-indigo-600 hover:underline font-medium cursor-pointer">Entrar</a>
        </p>
    </div>
</div>
@endsection
