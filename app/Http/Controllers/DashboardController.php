<?php

namespace App\Http\Controllers;

use App\Enums\CategoryType;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $incomeThisMonth = $user->transactions()
            ->where('type', CategoryType::Income)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount');

        $expenseThisMonth = $user->transactions()
            ->where('type', CategoryType::Expense)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->sum('amount');

        $balance = $user->transactions()->where('type', CategoryType::Income)->sum('amount')
            - $user->transactions()->where('type', CategoryType::Expense)->sum('amount');

        return view('app.dashboard', compact('incomeThisMonth', 'expenseThisMonth', 'balance'));
    }
}
