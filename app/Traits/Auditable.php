<?php

namespace App\Traits;

use App\Models\Audit;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    public static function bootAuditable()
    {
        static::updated(function ($model) {
            static::logAudit($model, 'updated');
        });

        static::created(function ($model) {
            static::logAudit($model, 'created');
        });

        static::deleted(function ($model) {
            static::logAudit($model, 'deleted');
        });
    }

    protected static function logAudit($model, $action)
    {
        Audit::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'auditable_type' => get_class($model),
            'auditable_id' => $model->id,
            'changes' => $action === 'updated' ? $model->getChanges() : $model->getAttributes(),
            'ip_address' => request()->ip(),
        ]);
    }
}
