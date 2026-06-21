@extends('layouts.admin')

@section('title', 'Dashboard — ' . config('app.name'))

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Olá, {{ auth()->user()->name }} 👋</h1>
    <p class="text-sm text-gray-500 mt-1">Bem-vindo ao seu painel financeiro.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    {{-- Saldo --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Saldo atual</p>
        <p class="text-3xl font-bold {{ $balance >= 0 ? 'text-gray-800' : 'text-red-500' }}">
            R$ {{ number_format($balance, 2, ',', '.') }}
        </p>
    </div>

    {{-- Receitas --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Receitas no mês</p>
        <p class="text-3xl font-bold text-green-600">R$ {{ number_format($incomeThisMonth, 2, ',', '.') }}</p>
    </div>

    {{-- Despesas --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Despesas no mês</p>
        <p class="text-3xl font-bold text-red-500">R$ {{ number_format($expenseThisMonth, 2, ',', '.') }}</p>
    </div>
</div>

<div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Atalho: Ver transações --}}
    <a href="{{ route('transactions.index') }}"
       class="group bg-white rounded-xl border border-gray-100 shadow-sm p-6 flex items-center gap-5 hover:border-indigo-200 hover:shadow-md transition-all cursor-pointer">
        <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-indigo-50 flex items-center justify-center group-hover:bg-indigo-100 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
        </div>
        <div>
            <p class="font-semibold text-gray-800 group-hover:text-indigo-700 transition-colors">Ver transações</p>
            <p class="text-sm text-gray-500 mt-0.5">Histórico completo de receitas e despesas</p>
        </div>
    </a>

    {{-- Atalho: Nova transação --}}
    <a href="{{ route('transactions.create') }}"
       class="group bg-white rounded-xl border border-gray-100 shadow-sm p-6 flex items-center gap-5 hover:border-green-200 hover:shadow-md transition-all cursor-pointer">
        <div class="flex-shrink-0 w-12 h-12 rounded-lg bg-green-50 flex items-center justify-center group-hover:bg-green-100 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
        </div>
        <div>
            <p class="font-semibold text-gray-800 group-hover:text-green-700 transition-colors">Nova transação</p>
            <p class="text-sm text-gray-500 mt-0.5">Registrar uma nova receita ou despesa</p>
        </div>
    </a>
</div>
@endsection
