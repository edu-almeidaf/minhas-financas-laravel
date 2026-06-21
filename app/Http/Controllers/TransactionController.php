<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = auth()->user();

        $transactions = $user->transactions()
            ->with('category')
            ->latest('date')
            ->paginate(15);

        return view('app.transactions.index', compact('transactions'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('app.transactions.create', compact('categories'));
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = auth()->user();

        $user->transactions()->create($request->validated());

        return redirect()->route('transactions.index')->with('success', 'Transação criada com sucesso.');
    }

    public function edit(Transaction $transaction): View
    {
        $categories = Category::orderBy('name')->get();

        return view('app.transactions.edit', compact('transaction', 'categories'));
    }

    public function update(StoreTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $transaction->update($request->validated());

        return redirect()->route('transactions.index')->with('success', 'Transação atualizada com sucesso.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        // Autorização via Policy na Task 5.2
        return redirect()->route('transactions.index');
    }
}
