<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use BelongsToCompany;

    protected $table = 'sales';
    protected $guarded = ['id', 'company_id'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function salesman()
    {
        return $this->belongsTo(Salesman::class);
    }
}
