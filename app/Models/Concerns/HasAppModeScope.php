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
            if ($isPractice) {
                $builder->where($table . '.is_practice', true);
            } else {
                $builder->where(function (Builder $q) use ($table) {
                    $q->where($table . '.is_practice', false)
                      ->orWhereNull($table . '.is_practice');
                });
            }
        });

        static::creating(function ($model) {
            $table = $model->getTable();
            if (Schema::hasColumn($table, 'is_practice') && !isset($model->is_practice)) {
                $model->is_practice = (session('app_mode', 'professional') === 'practice');
            }
        });
    }
}