<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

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
        $user = Auth::user();

        $data = $request->validated();

        if ($request->hasFile('file')) {
            $hash = $request->file('file')->hashName();
            $request->file('file')->storeAs('receipts', $hash, 'public');
            $data['file'] = $hash;
        }

        $user->transactions()->create($data);

        return redirect()->route('transactions.index')->with('success', 'Transação criada com sucesso.');
    }

    public function edit(Transaction $transaction): View
    {
        $this->authorize('update', $transaction);

        $categories = Category::orderBy('name')->get();

        return view('app.transactions.edit', compact('transaction', 'categories'));
    }

    public function update(StoreTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->authorize('update', $transaction);

        $data = $request->validated();

        if ($request->hasFile('file')) {
            if ($transaction->file) {
                Storage::disk('public')->delete('receipts/'.$transaction->file);
            }

            $hash = $request->file('file')->hashName();
            $request->file('file')->storeAs('receipts', $hash, 'public');
            $data['file'] = $hash;
        } else {
            unset($data['file']);
        }

        $transaction->update($data);

        return redirect()->route('transactions.index')->with('success', 'Transação atualizada com sucesso.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $this->authorize('delete', $transaction);

        $transaction->delete();

        return redirect()->route('transactions.index')->with('success', 'Transação excluída com sucesso.');
    }
}
