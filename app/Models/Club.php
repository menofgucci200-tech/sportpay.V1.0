<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    use HasFactory;

    protected $fillable = [
        'sport_id',
        'federation_id',
        'name',
        'logo_path',
        'primary_color',
        'secondary_color',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    public function federation()
    {
        return $this->belongsTo(Federation::class);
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
