<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Federation extends Model
{
    use HasFactory;

    protected $fillable = [
        'sport_id',
        'name',
        'logo_path',
        'primary_color',
        'secondary_color',
        'theme_mode',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    public function clubs()
    {
        return $this->hasMany(Club::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function sport()
    {
        return $this->belongsTo(Sport::class);
    }

    public function publications()
    {
        return $this->morphMany(Publication::class, 'publisher');
    }
}
