<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\Request;

class PurchaseController extends CrudController
{
    protected string $model = Purchase::class;
    protected string $route = 'purchases';
    protected string $title = 'Purchases';

    protected function fields(): array
    {
        return [
            'product_id' => ['Product', 'select', Product::orderBy('product_name')->pluck('product_name', 'id')->all()],
            'purchase_date' => ['Purchase date', 'date'],
            'total_count' => ['Total count', 'number'],
            'mc' => ['MC per piece (empty = product MC)', 'number'],
            'paid_amount' => ['Paid amount', 'number'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Date' => fn ($r) => $r->purchase_date,
            'Product' => fn ($r) => $r->product->product_name,
            'Count' => fn ($r) => $r->total_count,
            'MC' => fn ($r) => $r->mc,
            'Total' => fn ($r) => $r->total_amount,
            'Paid' => fn ($r) => $r->paid_amount,
            'Status' => fn ($r) => ucfirst($r->payment_status),
        ];
    }

    protected function rules(Request $request, $row): array
    {
        return [
            'product_id' => ['required', $this->own('products')],
            'purchase_date' => 'required|date',
            'total_count' => 'required|integer|min:1',
            'mc' => 'nullable|numeric|min:0',
            'paid_amount' => 'nullable|numeric|min:0',
        ];
    }

    protected function prepare(array $data, $row): array
    {
        $data['mc'] ??= Product::findOrFail($data['product_id'])->mc;
        $data['paid_amount'] ??= 0;

        $total = round($data['total_count'] * $data['mc'], 2);
        $data['payment_status'] = $data['paid_amount'] >= $total ? 'paid'
            : ($data['paid_amount'] > 0 ? 'partial' : 'pending');

        return $data;
    }

    protected function check(array $productIds): void
    {
        $this->assertStock($productIds);
    }
}
