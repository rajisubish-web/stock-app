<?php
// app/Models/Concerns/BelongsToCompany.php
namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToCompany
{
    protected static function bootBelongsToCompany(): void
    {
        static::addGlobalScope('company', function (Builder $q) {
            if (auth()->check()) {
                $q->where($q->getModel()->getTable().'.company_id', auth()->user()->company_id);
            }
        });

        static::creating(function ($model) {
            if (auth()->check()) {
                $model->company_id = auth()->user()->company_id;
            }
        });
    }
}
