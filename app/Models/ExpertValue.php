<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['framework_id', 'criterion_id', 'score', 'mb', 'md', 'cf_pakar'])]
class ExpertValue extends Model
{
    public function framework(): BelongsTo
    {
        return $this->belongsTo(Framework::class);
    }

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(Criterion::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'score' => 'decimal:1',
            'mb' => 'decimal:2',
            'md' => 'decimal:2',
            'cf_pakar' => 'decimal:2',
        ];
    }
}
