<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    protected $fillable = ['categorie'];

    public function publications()
    {
        return $this->hasMany(Publication::class);
    }
}
