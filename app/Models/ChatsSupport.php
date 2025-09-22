<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatsSupport extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = [
        'user_id',
        'message',
        'date_message',
        'attended'
    ];

    protected $casts = [
        'attended' => 'boolean',
        'date_message' => 'datetime',
    ];

    /**
     * Relaciones
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope para incluir relaciones de forma segura
     */
    public function scopeInclude($query, $includes)
    {
        $allowedIncludes = ['user'];
        $includes = explode(',', $includes);

        foreach ($includes as $include) {
            if (in_array($include, $allowedIncludes)) {
                $query->with($include);
            }
        }

        return $query;
    }

    /**
     * Scope para filtrar chats de soporte
     */
    public function scopeFilter($query, $filters)
    {
        if (isset($filters['attended'])) {
            $query->where('attended', $filters['attended']);
        }

        if (isset($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (isset($filters['message'])) {
            $query->where('message', 'like', '%' . $filters['message'] . '%');
        }

        // Filtro por fecha exacta
        if (isset($filters['date_message'])) {
            $query->whereDate('date_message', $filters['date_message']);
        }

        return $query;
    }

    /**
     * Scope para ordenar chats de soporte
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
