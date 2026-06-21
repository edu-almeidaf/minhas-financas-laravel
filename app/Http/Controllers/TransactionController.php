<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        $transactions = auth()->user()
            ->transactions()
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

    public function store(Request $request): RedirectResponse
    {
        // Validação isolada na Task 4.2 via StoreTransactionRequest
        return redirect()->route('transactions.index');
    }

    public function edit(Transaction $transaction): View
    {
        $categories = Category::orderBy('name')->get();

        return view('app.transactions.edit', compact('transaction', 'categories'));
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        // Validação isolada na Task 4.2 via StoreTransactionRequest
        return redirect()->route('transactions.index');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        // Autorização via Policy na Task 5.2
        return redirect()->route('transactions.index');
    }
}
