<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    
    protected $fillable = [
        'state', 
        'additional_description', 
        'user_id', 
        'publication_id'
    ];

    protected $casts = [
        'state' => 'boolean',
    ];

    /**
     * Relaciones
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function publication()
    {
        return $this->belongsTo(Publication::class);
    }

    /**
     * Scope para incluir relaciones de forma segura
     */
    public function scopeInclude($query, $includes)
    {
        $allowedIncludes = ['user', 'publication'];
        $includes = explode(',', $includes);

        foreach ($includes as $include) {
            if (in_array($include, $allowedIncludes)) {
                $query->with($include);
            }
        }

        return $query;
    }

    /**
     * Scope para filtrar quejas
     */
    public function scopeFilter($query, $filters)
    {
        if (isset($filters['state'])) {
            $query->where('state', $filters['state']);
        }
        
        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }
        
        if (isset($filters['publication_id'])) {
            $query->where('publication_id', $filters['publication_id']);
        }
        
        if (isset($filters['description'])) {
            $query->where('additional_description', 'like', '%' . $filters['description'] . '%');
        }

        return $query;
    }

    /**
     * Scope para ordenar quejas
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
