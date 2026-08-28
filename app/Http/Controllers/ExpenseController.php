<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ExpenseController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Auth::user()->expenses();

        $total = (clone $query)->sum('amount');
        $monthTotal = (clone $query)
            ->whereYear('spent_at', now()->year)
            ->whereMonth('spent_at', now()->month)
            ->sum('amount');

        $categoryTotals = (clone $query)
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $recentExpenses = (clone $query)
            ->latest('spent_at')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'total',
            'monthTotal',
            'categoryTotals',
            'recentExpenses'
        ));
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $category = trim((string) $request->get('category', ''));

        $expenses = Auth::user()->expenses()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('notes', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->orderByDesc('spent_at')
            ->paginate(10)
            ->withQueryString();

        return view('expenses.index', compact('expenses', 'search', 'category'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'category' => ['required', Rule::in(['Food', 'Transport', 'Housing', 'Shopping', 'Health', 'Education', 'Other'])],
            'spent_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        Auth::user()->expenses()->create($validated);

        return redirect()->route('expenses.index')->with('success', 'Expense created.');
    }

    public function edit(Expense $expense)
    {
        $this->authorizeOwner($expense);

        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $this->authorizeOwner($expense);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'category' => ['required', Rule::in(['Food', 'Transport', 'Housing', 'Shopping', 'Health', 'Education', 'Other'])],
            'spent_at' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $expense->update($validated);

        return redirect()->route('expenses.index')->with('success', 'Expense updated.');
    }

    public function destroy(Expense $expense)
    {
        $this->authorizeOwner($expense);

        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense deleted.');
    }

    private function authorizeOwner(Expense $expense): void
    {
        abort_unless($expense->user_id === Auth::id(), 403);
    }
}
