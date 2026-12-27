<?php

namespace App\Http\Controllers;

use App\Models\Salesman;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SalesmanController extends CrudController
{
    protected string $model = Salesman::class;
    protected string $route = 'salesmen';
    protected string $title = 'Salesmen';

    protected function fields(): array
    {
        return [
            'name' => ['Name', 'text'],
            'phone' => ['Phone', 'text'],
            'designation' => ['Designation', 'select', ['trainee' => 'Trainee', 'manager' => 'Manager']],
            'manager_id' => ['Manager (for trainee)', 'select', ['' => '-'] + Salesman::where('designation', 'manager')->pluck('name', 'id')->all()],
            'joined_date' => ['Joined date', 'date'],
            'is_active' => ['Active', 'select', [1 => 'Yes', 0 => 'No']],
        ];
    }

    protected function columns(): array
    {
        return [
            'Name' => fn ($r) => $r->name,
            'Phone' => fn ($r) => $r->phone,
            'Designation' => fn ($r) => ucfirst($r->designation),
            'Manager' => fn ($r) => $r->manager?->name,
            'Active' => fn ($r) => $r->is_active ? 'Yes' : 'No',
        ];
    }

    protected function rules(Request $request, $row): array
    {
        return [
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:20',
            'designation' => 'required|in:manager,trainee',
            'manager_id' => ['nullable', 'required_if:designation,trainee',
                $this->own('salesmen')->where('designation', 'manager'),
                Rule::notIn(array_filter([$row->id]))],
            'joined_date' => 'nullable|date',
            'is_active' => 'required|boolean',
        ];
    }

    protected function prepare(array $data, $row): array
    {
        if ($data['designation'] === 'manager') {
            $data['manager_id'] = null;
        }

        return $data;
    }
}
