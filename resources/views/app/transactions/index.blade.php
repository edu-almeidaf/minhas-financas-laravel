@extends('layouts.admin')

@section('title', 'Transações — ' . config('app.name'))

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Transações</h1>
        <p class="text-sm text-gray-500 mt-1">Histórico de receitas e despesas</p>
    </div>
    <a href="{{ route('transactions.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg cursor-pointer transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
        </svg>
        Nova transação
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
                <th class="text-left px-6 py-3 font-semibold text-gray-500 uppercase tracking-wider text-xs">Data</th>
                <th class="text-left px-6 py-3 font-semibold text-gray-500 uppercase tracking-wider text-xs">Descrição</th>
                <th class="text-left px-6 py-3 font-semibold text-gray-500 uppercase tracking-wider text-xs">Categoria</th>
                <th class="text-left px-6 py-3 font-semibold text-gray-500 uppercase tracking-wider text-xs">Tipo</th>
                <th class="text-right px-6 py-3 font-semibold text-gray-500 uppercase tracking-wider text-xs">Valor</th>
                <th class="px-6 py-3"></th>
                <th class="px-6 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse ($transactions as $transaction)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                        {{ $transaction->date->format('d/m/Y') }}
                    </td>
                    <td class="px-6 py-4 text-gray-800 font-medium">
                        {{ $transaction->description }}
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ $transaction->category->name }}
                    </td>
                    <td class="px-6 py-4">
                        @if ($transaction->type->value === 'income')
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                {{ $transaction->type->label() }}
                            </span>
                        @else
                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                {{ $transaction->type->label() }}
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right font-semibold whitespace-nowrap
                        {{ $transaction->type->value === 'income' ? 'text-green-600' : 'text-red-500' }}">
                        R$ {{ number_format($transaction->amount, 2, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if ($transaction->file)
                            <a href="{{ asset('storage/receipts/' . $transaction->file) }}" target="_blank"
                               title="Ver comprovante"
                               class="inline-flex text-gray-400 hover:text-indigo-600 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                </svg>
                            </a>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right whitespace-nowrap">
                        @can('update', $transaction)
                            <a href="{{ route('transactions.edit', $transaction) }}"
                               class="text-indigo-600 hover:text-indigo-800 text-xs font-medium cursor-pointer transition-colors mr-3">
                                Editar
                            </a>
                        @endcan
                        @can('delete', $transaction)
                            <form method="POST" action="{{ route('transactions.destroy', $transaction) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Excluir esta transação?')"
                                        class="text-red-500 hover:text-red-700 text-xs font-medium cursor-pointer transition-colors">
                                    Excluir
                                </button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-400 text-sm">
                        Nenhuma transação registrada ainda.
                        <a href="{{ route('transactions.create') }}" class="text-indigo-600 hover:underline ml-1">Adicionar a primeira</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($transactions->hasPages())
    <div class="mt-6">
        {{ $transactions->links() }}
    </div>
@endif
@endsection
