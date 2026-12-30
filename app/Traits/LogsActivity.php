<?php

namespace App\Traits;

use App\Services\ActivityLogger;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(function ($model) {
            if (app()->runningInConsole()) {
                return;
            }
            $module = class_basename($model);
            ActivityLogger::log(
                'created',
                $module,
                $model->getKey(),
                "{$module} #{$model->getKey()} created",
                null,
                $model->getAttributes()
            );
        });

        static::updated(function ($model) {
            if (app()->runningInConsole()) {
                return;
            }
            $changes = $model->getChanges();
            unset($changes['updated_at'], $changes['remember_token']);
            if (empty($changes)) {
                return;
            }

            $old = [];
            foreach (array_keys($changes) as $key) {
                $old[$key] = $model->getOriginal($key);
            }

            $module = class_basename($model);
            ActivityLogger::log(
                'updated',
                $module,
                $model->getKey(),
                "{$module} #{$model->getKey()} updated",
                $old,
                $changes
            );
        });

        static::deleted(function ($model) {
            if (app()->runningInConsole()) {
                return;
            }
            $module = class_basename($model);
            ActivityLogger::log(
                'deleted',
                $module,
                $model->getKey(),
                "{$module} #{$model->getKey()} deleted",
                $model->getOriginal(),
                null
            );
        });
    }
}
