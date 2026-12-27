<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

abstract class CrudController extends Controller
{
    protected string $model;
    protected string $route;
    protected string $title;

    abstract protected function fields(): array;

    abstract protected function columns(): array;

    abstract protected function rules(Request $request, $row): array;

    protected function prepare(array $data, $row): array
    {
        return $data;
    }

    protected function check(array $productIds): void
    {
    }

    public function index()
    {
        return view('crud.index', [
            'title' => $this->title,
            'route' => $this->route,
            'columns' => $this->columns(),
            'rows' => $this->model::latest('id')->paginate(25),
        ]);
    }

    public function create()
    {
        return $this->form(new $this->model);
    }

    public function edit($id)
    {
        return $this->form($this->model::findOrFail($id));
    }

    public function store(Request $request)
    {
        return $this->save($request, new $this->model);
    }

    public function update(Request $request, $id)
    {
        return $this->save($request, $this->model::findOrFail($id));
    }

    public function destroy($id)
    {
        $row = $this->model::findOrFail($id);

        try {
            DB::transaction(function () use ($row) {
                $ids = array_filter([$row->product_id]);
                $this->lock($ids);
                $row->delete();
                $this->check($ids);
            });
        } catch (QueryException $e) {
            return back()->withErrors('Cannot delete: this record is used elsewhere');
        }

        return back()->with('ok', 'Deleted');
    }

    private function form($row)
    {
        return view('crud.form', [
            'title' => $this->title,
            'route' => $this->route,
            'fields' => $this->fields(),
            'row' => $row,
        ]);
    }

    private function save(Request $request, $row)
    {
        $data = $request->validate($this->rules($request, $row));

        DB::transaction(function () use ($data, $row) {
            $ids = array_unique(array_filter([$row->product_id, $data['product_id'] ?? null]));
            $this->lock($ids);
            $row->fill($this->prepare($data, $row))->save();
            $this->check($ids);
        });

        return redirect()->route($this->route.'.index')->with('ok', 'Saved');
    }

    private function lock(array $productIds): void
    {
        if ($productIds) {
            Product::whereIn('id', $productIds)->orderBy('id')->lockForUpdate()->get();
        }
    }

    protected function assertStock(array $productIds): void
    {
        foreach ($productIds as $id) {
            $stock = Purchase::where('product_id', $id)->sum('total_count')
                - Sale::where('product_id', $id)->sum('quantity');

            if ($stock < 0) {
                throw ValidationException::withMessages(['stock' => 'Not enough stock (short by '.abs($stock).')']);
            }
        }
    }

    protected function own(string $table)
    {
        return Rule::exists($table, 'id')->where('company_id', auth()->user()->company_id);
    }
}
