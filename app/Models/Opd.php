<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Opd extends Model
{
    use HasFactory;

    protected $fillable = ['nama_opd', 'singkatan', 'kode_unit'];

    public function sp2d(): HasMany
    {
        return $this->hasMany(Sp2d::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function auditorAssignments(): HasMany
    {
        return $this->hasMany(AuditorOpdAssignment::class, 'opd_id');
    }
}
