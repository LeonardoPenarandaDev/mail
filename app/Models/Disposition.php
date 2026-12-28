<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disposition extends Model
{
    use HasFactory;
    protected $fillable = ['id_sm','kepada','isi_disposisi','mark'];

    /** Disposiciones que puede ver $user: todas, o solo las dirigidas a su cuenta. */
    public function scopeVisiblesPara(Builder $query, User $user): void
    {
        if (! $user->veTodo()) {
            $query->where('kepada', $user->id);
        }
    }
}
