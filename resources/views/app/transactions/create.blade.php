@extends('layouts.admin')

@section('title', 'Nova Transação — ' . config('app.name'))

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('transactions.index') }}"
       class="text-gray-400 hover:text-gray-600 cursor-pointer transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Nova Transação</h1>
        <p class="text-sm text-gray-500 mt-0.5">Preencha os dados da receita ou despesa</p>
    </div>
</div>

<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-8 max-w-2xl">
    <form method="POST" action="{{ route('transactions.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Tipo --}}
            <div>
                <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Tipo</label>
                <select id="type" name="type"
                        class="w-full px-4 py-3 rounded-lg border @error('type') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
                    <option value="">Selecione...</option>
                    <option value="income" {{ old('type') === 'income' ? 'selected' : '' }}>Entrada</option>
                    <option value="expense" {{ old('type') === 'expense' ? 'selected' : '' }}>Saída</option>
                </select>
                @error('type')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Categoria --}}
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Categoria</label>
                <select id="category_id" name="category_id" disabled
                        class="w-full px-4 py-3 rounded-lg border @error('category_id') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition disabled:opacity-50 disabled:cursor-not-allowed">
                    <option value="">Selecione o tipo primeiro...</option>
                    @forelse ($categories as $category)
                        <option value="{{ $category->id }}"
                                data-type="{{ $category->type->value }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @empty
                        <option disabled>Nenhuma categoria cadastrada</option>
                    @endforelse
                </select>
                @error('category_id')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Descrição --}}
            <div class="md:col-span-2">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Descrição</label>
                <input type="text" id="description" name="description"
                       value="{{ old('description') }}"
                       class="w-full px-4 py-3 rounded-lg border @error('description') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                       placeholder="Ex: Supermercado, Salário de julho...">
                @error('description')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Valor --}}
            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Valor (R$)</label>
                <input type="text" id="amount" name="amount"
                       value="{{ old('amount') }}"
                       inputmode="decimal" autocomplete="off"
                       class="w-full px-4 py-3 rounded-lg border @error('amount') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition"
                       placeholder="0,00">
                @error('amount')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Data --}}
            <div>
                <label for="date" class="block text-sm font-medium text-gray-700 mb-2">Data</label>
                <input type="date" id="date" name="date"
                       value="{{ old('date', now()->format('Y-m-d')) }}"
                       class="w-full px-4 py-3 rounded-lg border @error('date') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition">
                @error('date')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Comprovante --}}
            <div class="md:col-span-2">
                <label for="file" class="block text-sm font-medium text-gray-700 mb-2">
                    Comprovante <span class="text-gray-400 font-normal">(opcional — JPG, PNG ou PDF, máx. 2 MB)</span>
                </label>
                <input type="file" id="file" name="file" accept=".jpg,.jpeg,.png,.pdf"
                       class="w-full px-4 py-3 rounded-lg border @error('file') border-red-400 bg-red-50 @else border-gray-300 @enderror text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-indigo-400 transition file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                @error('file')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="flex items-center gap-3 mt-8 pt-6 border-t border-gray-100">
            <button type="submit"
                    class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg text-sm cursor-pointer transition-colors">
                Salvar transação
            </button>
            <a href="{{ route('transactions.index') }}"
               class="px-6 py-2.5 text-gray-600 hover:text-gray-800 text-sm font-medium cursor-pointer transition-colors">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const amountInput = document.getElementById('amount');

        function formatCurrency(raw) {
            const digits = String(raw).replace(/\D/g, '');
            if (!digits) return '';
            const padded  = digits.padStart(3, '0');
            const intPart = parseInt(padded.slice(0, -2), 10)
                .toString()
                .replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            return intPart + ',' + padded.slice(-2);
        }

        function toNumeric(display) {
            return display.replace(/\./g, '').replace(',', '.');
        }

        amountInput.addEventListener('input', function () {
            const pos = this.selectionStart;
            const before = this.value.length;
            this.value = formatCurrency(this.value);
            const diff = this.value.length - before;
            this.setSelectionRange(pos + diff, pos + diff);
        });

        amountInput.closest('form').addEventListener('submit', function () {
            amountInput.value = toNumeric(amountInput.value);
        });

        if (amountInput.value) {
            amountInput.value = formatCurrency(
                String(parseFloat(amountInput.value) * 100 | 0)
            );
        }
    })();

    (function () {
        const typeSelect     = document.getElementById('type');
        const categorySelect = document.getElementById('category_id');
        const allOptions     = Array.from(categorySelect.querySelectorAll('option[data-type]'));
        const placeholder    = categorySelect.querySelector('option:not([data-type])');

        function filterCategories(type) {
            allOptions.forEach(opt => opt.remove());

            if (!type) {
                categorySelect.disabled = true;
                placeholder.textContent = 'Selecione o tipo primeiro...';
                categorySelect.value = '';
                return;
            }

            categorySelect.disabled = false;
            placeholder.textContent = 'Selecione...';

            allOptions
                .filter(opt => opt.dataset.type === type)
                .forEach(opt => categorySelect.appendChild(opt));

            if (!categorySelect.value) {
                categorySelect.value = '';
            }
        }

        typeSelect.addEventListener('change', function () {
            filterCategories(this.value);
        });

        filterCategories(typeSelect.value);
    })();
</script>
@endpush
