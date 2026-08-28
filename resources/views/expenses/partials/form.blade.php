@php
    $expense = $expense ?? null;
@endphp

<label>
    Title
    <input type="text" name="title" value="{{ old('title', $expense?->title) }}" required maxlength="160">
</label>

<div class="two-col">
    <label>
        Amount (€)
        <input type="number" step="0.01" min="0.01" name="amount"
               value="{{ old('amount', $expense?->amount) }}" required>
    </label>

    <label>
        Category
        <select name="category" required>
            @foreach(['Food', 'Transport', 'Housing', 'Shopping', 'Health', 'Education', 'Other'] as $option)
                <option value="{{ $option }}"
                    @selected(old('category', $expense?->category) === $option)>
                    {{ $option }}
                </option>
            @endforeach
        </select>
    </label>
</div>

<label>
    Date
    <input type="date" name="spent_at"
           value="{{ old('spent_at', $expense?->spent_at?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
           required>
</label>

<label>
    Notes
    <textarea name="notes" rows="5" maxlength="1000">{{ old('notes', $expense?->notes) }}</textarea>
</label>
