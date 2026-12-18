<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewGuide extends Model
{
    use HasFactory;

    protected $fillable = ['kode_rekening', 'nama_belanja', 'required_documents', 'notes', 'is_active', 'created_by'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getRequiredDocumentsAttribute($value): array
    {
        // Data lama dapat berupa JSON berlapis atau daftar dipisahkan koma.
        for ($level = 0; $level < 2 && is_string($value); $level++) {
            $decoded = json_decode($value, true);
            if (! is_array($decoded) && ! is_string($decoded)) {
                break;
            }
            $value = $decoded;
        }

        return self::documents($value ?? '');
    }

    public static function documents(array|string $value): array
    {
        $items = is_array($value) ? $value : preg_split('/[,\r\n]+/', $value);

        return collect($items)->filter(fn ($item) => is_string($item))->map(fn ($item) => trim($item))
            ->reject(fn ($item) => $item === '')->uniqueStrict()->values()->all();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
