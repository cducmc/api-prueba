<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    protected $fillable = ['title', 'content', 'seller_id'];

    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'publication_users');
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }
}
