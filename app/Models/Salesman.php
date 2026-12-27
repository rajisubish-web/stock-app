<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class Salesman extends Model
{
    use BelongsToCompany;

    protected $table = 'salesmen';
    protected $guarded = ['id', 'company_id'];

    public function manager()
    {
        return $this->belongsTo(Salesman::class, 'manager_id');
    }
}
