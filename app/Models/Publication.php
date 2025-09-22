<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publication extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    protected $fillable = [
        'title',
        'description',
        'price',
        'visibility',
        'seller_id',
        'category_id'
    ];

    protected $casts = [
        'visibility' => 'boolean',
        'price' => 'integer',
    ];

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

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'publication_users');
    }

    public function images()
    {
        return $this->morphMany(Image::class, 'imageable');
    }

    public function scopeInclude($query, $includes)
    {
        $allowedIncludes = ['seller', 'comments', 'complaints', 'category', 'users', 'images'];
        $includes = explode(',', $includes);

        foreach ($includes as $include) {
            if (in_array($include, $allowedIncludes)) {
                $query->with($include);
            }
        }

        return $query;
    }

    public function scopeFilter($query, $filters)
    {
        if (isset($filters['title'])) {
            $query->where('title', 'like', '%' . $filters['title'] . '%');
        }
        if (isset($filters['price'])) {
            $query->where('price', '>=', $filters['price']);
        }
        if (isset($filters['description'])) {
            $query->where('description', 'like', '%' . $filters['description'] . '%');
        }
        if (isset($filters['visibility'])) {
            $query->where('visibility', $filters['visibility']);
        }
        if (isset($filters['seller_id'])) {
            $query->where('seller_id', $filters['seller_id']);
        }
        if (isset($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        return $query;
    }

    public function scopeSort($query, $sorts)
    {
        if (is_string($sorts)) {
            $sorts = explode(',', $sorts);
            foreach ($sorts as $sort) {
                $direction = 'asc';
                if (str_starts_with($sort, '-')) {
                    $direction = 'desc';
                    $sort = substr($sort, 1);
                }
                $query->orderBy($sort, $direction);
            }
        }
        return $query;
    }
}
