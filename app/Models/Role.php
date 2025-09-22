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

    public function scopeInclude($query, $includes)
    {
        $allowedIncludes = ['users'];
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
        if (isset($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }

        if (isset($filters['permits'])) {
            $query->whereJsonContains('permits', $filters['permits']);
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
