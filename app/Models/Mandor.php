<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mandor extends Model
{
    use HasFactory;

    protected $table = 'mandor';
    
    protected $fillable = [
        'nama',
        'no-hp',
        'foto'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Accessor untuk field no-hp
    public function getNoHpAttribute($value)
    {
        return $value;
    }

    // Mutator untuk field no-hp
    public function setNoHpAttribute($value)
    {
        $this->attributes['no-hp'] = $value;
    }
}
