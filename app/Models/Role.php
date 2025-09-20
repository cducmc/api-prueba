<?php

namespace App\Models;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    protected $fillable = ['name', 'permits'];
    protected $casts = ['permits' => 'json'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    
}
