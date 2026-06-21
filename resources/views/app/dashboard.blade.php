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
        <p class="text-3xl font-bold text-gray-800">R$ 0,00</p>
    </div>

    {{-- Receitas --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Receitas no mês</p>
        <p class="text-3xl font-bold text-green-600">R$ 0,00</p>
    </div>

    {{-- Despesas --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Despesas no mês</p>
        <p class="text-3xl font-bold text-red-500">R$ 0,00</p>
    </div>
</div>

<div class="mt-8 bg-white rounded-xl border border-gray-100 shadow-sm p-6 text-center text-gray-400 text-sm">
    Nenhuma transação registrada ainda. As transações aparecerão aqui em breve.
</div>
@endsection
