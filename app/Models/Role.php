<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'label'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public const USER = 3;
    public const ADMIN = 2;
    public const SUPER_ADMIN = 1;
}
