<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\Salesman;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SaleController extends CrudController
{
    protected string $model = Sale::class;
    protected string $route = 'sales';
    protected string $title = 'Sales';

    protected function fields(): array
    {
        return [
            'sale_date' => ['Date', 'date'],
            'salesman_id' => ['Salesman', 'select', Salesman::orderBy('name')->pluck('name', 'id')->all()],
            'product_id' => ['Product', 'select', Product::orderBy('product_name')->pluck('product_name', 'id')->all()],
            'quantity' => ['Quantity', 'number'],
        ];
    }

    protected function columns(): array
    {
        return [
            'Date' => fn ($r) => $r->sale_date,
            'Salesman' => fn ($r) => $r->salesman->name,
            'Product' => fn ($r) => $r->product->product_name,
            'Qty' => fn ($r) => $r->quantity,
            'Total' => fn ($r) => $r->total_amount,
            'CD' => fn ($r) => $r->manager_commission,
            'TD' => fn ($r) => $r->trainee_commission,
        ];
    }

    protected function rules(Request $request, $row): array
    {
        return [
            'sale_date' => 'required|date',
            'salesman_id' => ['required', $this->own('salesmen')],
            'product_id' => ['required', $this->own('products')],
            'quantity' => 'required|integer|min:1',
        ];
    }

    protected function prepare(array $data, $row): array
    {
        // keep old manager and prices unless salesman / product is changed
        if (! $row->exists || $row->salesman_id != $data['salesman_id']) {
            $s = Salesman::findOrFail($data['salesman_id']);
            $data['manager_id'] = $s->designation === 'manager' ? $s->id : $s->manager_id;

            if (! $data['manager_id']) {
                throw ValidationException::withMessages(['salesman_id' => 'Set a manager for this trainee first']);
            }
        }

        if (! $row->exists || $row->product_id != $data['product_id']) {
            $data += Product::findOrFail($data['product_id'])->only(['mc', 'cd', 'td']);
        }

        return $data;
    }

    protected function check(array $productIds): void
    {
        $this->assertStock($productIds);
    }
}
