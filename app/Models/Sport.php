<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sport extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'icon_path',
        'theme_color',
        'ui_config',
    ];

    protected $casts = [
        'ui_config' => 'array',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function federations()
    {
        return $this->hasMany(Federation::class);
    }

    public function clubs()
    {
        return $this->hasMany(Club::class);
    }
}
