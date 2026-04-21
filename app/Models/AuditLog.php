<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\Request;

class AuditLog extends Model
{
    /**
     * Available audit actions.
     */
    public const ACTION_LOGIN = 'login';

    public const ACTION_LOGOUT = 'logout';

    public const ACTION_CREATE = 'create';

    public const ACTION_UPDATE = 'update';

    public const ACTION_DELETE = 'delete';

    public const ACTION_APPROVE = 'approve';

    public const ACTION_REJECT = 'reject';

    public const ACTION_VIEW = 'view';

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'json',
            'new_values' => 'json',
        ];
    }

    /**
     * Get the user who performed the action.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the audited model.
     */
    public function auditable(): MorphTo
    {
        return $this->morphTo('model');
    }

    /**
     * Record an audit log entry.
     */
    public static function record(
        string $action,
        ?Model $model = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?Request $request = null
    ): self {
        $request ??= request();

        return self::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => $model?->getMorphClass(),
            'model_id' => $model?->getKey(),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }

    /**
     * Record a login event.
     */
    public static function login(?Request $request = null): self
    {
        return self::record(self::ACTION_LOGIN, null, null, null, $request);
    }

    /**
     * Record a logout event.
     */
    public static function logout(?Request $request = null): self
    {
        return self::record(self::ACTION_LOGOUT, null, null, null, $request);
    }

    /**
     * Scope to filter by user.
     */
    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope to filter by action.
     */
    public function scopeByAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope to filter by model type.
     */
    public function scopeForModel($query, string $modelClass, ?int $modelId = null)
    {
        $query->where('model_type', $modelClass);

        if ($modelId !== null) {
            $query->where('model_id', $modelId);
        }

        return $query;
    }

    /**
     * Get a human-readable description of the action.
     */
    public function getDescriptionAttribute(): string
    {
        $userName = $this->user?->name ?? 'System';
        $modelName = $this->model_type ? class_basename($this->model_type) : '';
        $modelId = $this->model_id ? "#{$this->model_id}" : '';

        return match ($this->action) {
            self::ACTION_LOGIN => "{$userName} logged in",
            self::ACTION_LOGOUT => "{$userName} logged out",
            self::ACTION_CREATE => "{$userName} created {$modelName} {$modelId}",
            self::ACTION_UPDATE => "{$userName} updated {$modelName} {$modelId}",
            self::ACTION_DELETE => "{$userName} deleted {$modelName} {$modelId}",
            self::ACTION_APPROVE => "{$userName} approved {$modelName} {$modelId}",
            self::ACTION_REJECT => "{$userName} rejected {$modelName} {$modelId}",
            self::ACTION_VIEW => "{$userName} viewed {$modelName} {$modelId}",
            default => "{$userName} performed {$this->action} on {$modelName} {$modelId}",
        };
    }
}
