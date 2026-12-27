<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends CrudController
{
    protected string $model = Product::class;
    protected string $route = 'products';
    protected string $title = 'Products';

    protected function fields(): array
    {
        return [
            'product_name' => ['Product name', 'text'],
            'mc' => ['MC (purchase amount)', 'number'],
            'cd' => ['CD (manager commission)', 'number'],
            'td' => ['TD (trainee commission)', 'number'],
            'is_active' => ['Active', 'select', [1 => 'Yes', 0 => 'No']],
        ];
    }

    protected function columns(): array
    {
        return [
            'Product' => fn ($r) => $r->product_name,
            'MC' => fn ($r) => $r->mc,
            'CD' => fn ($r) => $r->cd,
            'TD' => fn ($r) => $r->td,
            'MRP' => fn ($r) => $r->mrp,
        ];
    }

    protected function rules(Request $request, $row): array
    {
        return [
            'product_name' => ['required', 'string', 'max:200', Rule::unique('products')
                ->where('company_id', auth()->user()->company_id)->ignore($row->id)],
            'mc' => 'required|numeric|min:0',
            'cd' => 'required|numeric|min:0',
            'td' => 'required|numeric|min:0',
            'is_active' => 'required|boolean',
        ];
    }
}
