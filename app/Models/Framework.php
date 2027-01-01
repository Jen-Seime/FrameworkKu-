<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'language', 'description'])]
class Framework extends Model
{
    public function expertValues(): HasMany
    {
        return $this->hasMany(ExpertValue::class);
    }
}
