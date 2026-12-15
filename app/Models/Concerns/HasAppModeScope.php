<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

trait HasAppModeScope
{
    public static function bootHasAppModeScope(): void
    {
        static::addGlobalScope('app_mode', function (Builder $builder) {
            $table = $builder->getModel()->getTable();
            if (!Schema::hasColumn($table, 'is_practice')) {
                return;
            }
            $isPractice = session('app_mode', 'professional') === 'practice';
            $builder->where($table . '.is_practice', $isPractice);
        });

        static::creating(function ($model) {
            $table = $model->getTable();
            if (Schema::hasColumn($table, 'is_practice') && !isset($model->is_practice)) {
                $model->is_practice = (session('app_mode', 'professional') === 'practice');
            }
        });
    }
}