<?php

namespace App\Models;

use App\Models\Concerns\BelongsToCompany;
use Illuminate\Database\Eloquent\Model;

class SalesmanPayment extends Model
{
    use BelongsToCompany;

    protected $table = 'salesman_payments';
    protected $guarded = ['id', 'company_id'];

    public function salesman()
    {
        return $this->belongsTo(Salesman::class);
    }
}
