<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class AppSetting extends Model
{
    public const SETTING_KEY_EXCLUDED_OPDS = 'dashboard_excluded_opd_ids';
    public const LOGIN_ANNOUNCEMENT = 'login_announcement';

    public static function loginAnnouncement(): array
    {
        $saved = json_decode((string) static::getValue(self::LOGIN_ANNOUNCEMENT), true);
        $content = [];
        foreach (config('announcement') as $key => [, $default]) {
            $content[$key] = $saved[$key] ?? $default;
        }

        return $content;
    }

    public static function excludedOpdIds(): array
    {
        $raw = static::getValue(self::SETTING_KEY_EXCLUDED_OPDS, '[]');
        $decoded = json_decode((string) $raw, true);

        if (!is_array($decoded)) {
            return [];
        }

        return array_values(array_unique(array_map('intval', array_filter($decoded, 'is_numeric'))));
    }

    protected $fillable = [
        'key',
        'value',
        'updated_by',
    ];

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        if (!Schema::hasTable('app_settings')) {
            return $default;
        }

        $record = static::where('key', $key)->first();

        return $record !== null ? $record->value : $default;
    }

    public static function getFloat(string $key, float $default): float
    {
        $val = static::getValue($key, null);

        return ($val !== null && is_numeric($val)) ? (float) $val : $default;
    }

    public static function setValue(string $key, mixed $value, ?int $updatedBy = null): static
    {
        return static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value !== null ? (string) $value : null,
                'updated_by' => $updatedBy,
            ]
        );
    }
}
