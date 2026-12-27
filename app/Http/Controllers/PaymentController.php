<?php

namespace App\Http\Controllers;

use App\Models\Salesman;
use App\Models\SalesmanPayment;
use Illuminate\Http\Request;

class PaymentController extends CrudController
{
    protected string $model = SalesmanPayment::class;
    protected string $route = 'payments';
    protected string $title = 'Advance / Settlement';

    protected function fields(): array
    {
        return [
            'payment_date' => ['Date', 'date'],
            'salesman_id' => ['Salesman', 'select', Salesman::orderBy('name')->pluck('name', 'id')->all()],
            'type' => ['Type', 'select', ['advance' => 'Advance', 'settlement' => 'Settlement']],
            'amount' => ['Amount', 'number'],
            'note' => ['Note', 'text'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Date' => fn ($r) => $r->payment_date,
            'Salesman' => fn ($r) => $r->salesman->name,
            'Type' => fn ($r) => ucfirst($r->type),
            'Amount' => fn ($r) => $r->amount,
            'Note' => fn ($r) => $r->note,
        ];
    }

    protected function rules(Request $request, $row): array
    {
        return [
            'payment_date' => 'required|date',
            'salesman_id' => ['required', $this->own('salesmen')],
            'type' => 'required|in:advance,settlement',
            'amount' => 'required|numeric|min:0.01',
            'note' => 'nullable|string|max:255',
        ];
    }
}
