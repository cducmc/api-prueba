<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = [
        'url_image',
        'imageable_id',
        'imageable_type'
    ];

    /**
     * Relación polimórfica - Una imagen puede pertenecer a cualquier modelo
     */
    public function imageable()
    {
        return $this->morphTo();
    }

    /**
     * Scope para incluir relaciones de forma segura
     */
    public function scopeInclude($query, $includes)
    {
        $allowedIncludes = ['imageable'];
        $includes = explode(',', $includes);

        foreach ($includes as $include) {
            if (in_array($include, $allowedIncludes)) {
                $query->with($include);
            }
        }

        return $query;
    }

    /**
     * Scope para filtrar imágenes
     */
    public function scopeFilter($query, $filters)
    {
        if (isset($filters['imageable_type'])) {
            $query->where('imageable_type', $filters['imageable_type']);
        }

        if (isset($filters['imageable_id'])) {
            $query->where('imageable_id', $filters['imageable_id']);
        }

        if (isset($filters['url'])) {
            $query->where('url_image', 'like', '%' . $filters['url'] . '%');
        }

        return $query;
    }

    /**
     * Scope para ordenar imágenes
     */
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
