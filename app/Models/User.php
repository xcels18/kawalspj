<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = ['name', 'jabatan', 'nip', 'email', 'password', 'opd_id', 'role', 'parent_irban_id'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canViewAllOpds(): bool
    {
        return $this->hasRole('admin') || $this->hasRole('inspektur') || $this->hasRole('sekretaris');
    }

    public function opd(): BelongsTo
    {
        return $this->belongsTo(Opd::class, 'opd_id');
    }

    public function auditorOpdAssignments(): HasMany
    {
        return $this->hasMany(AuditorOpdAssignment::class, 'user_id');
    }

    /**
     * Irban induk dari akun Operator Irban ini (null untuk role lain).
     */
    public function parentIrban(): BelongsTo
    {
        return $this->belongsTo(User::class, 'parent_irban_id');
    }

    /**
     * True untuk role irban maupun operator_irban, karena keduanya dibatasi
     * pada wilayah kerja (bukan admin/inspektur yang tanpa batas, atau
     * opd_admin/kepala_opd yang terikat pada satu OPD sendiri).
     */
    public function isIrbanLike(): bool
    {
        return $this->hasRole('irban') || $this->hasRole('operator_irban');
    }

    /**
     * ID user irban yang menjadi acuan wilayah kerja (auditor_opd_assignments).
     * Untuk role irban, acuannya diri sendiri. Untuk operator_irban, acuannya
     * adalah Irban induk yang dipilih saat pembuatan akun. Selain itu null.
     */
    public function irbanScopeUserId(): ?int
    {
        if ($this->hasRole('irban')) {
            return $this->id;
        }

        if ($this->hasRole('operator_irban')) {
            return $this->parent_irban_id;
        }

        return null;
    }
}