<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'second_name',
        'first_lastname',
        'second_lastname',
        'email',
        'password',
        'role_id',
        'active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'active' => 'boolean',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function seller()
    {
        return $this->hasOne(Seller::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }


    public function chatsSupports()
    {
        return $this->hasMany(ChatsSupport::class);
    }

    public function publications(): BelongsToMany
    {
        return $this->belongsToMany(Publication::class, 'publication_users');
    }

    public function images()
    {
        return $this->morphMany(image::class, 'imageable');
    }

    public function scopeInclude($query, $relations)
    {
        $allowedRelations = ['role', 'comments', 'seller', 'complaints', 'chatsSupports', 'publications', 'images'];
        $relations = explode(',', $relations);

        foreach ($relations as $relation) {
            if (in_array($relation, $allowedRelations)) {
                $query->with($relation);
            }
        }

        return $query;
    }

    public function scopeFilter($query, $filters)
    {

        if (isset($filters['first_name'])) {
            $query->where('first_name', 'like', '%' . $filters['first_name'] . '%');
        }
        if (isset($filters['second_name'])) {
            $query->where('second_name', 'like', '%' . $filters['second_name'] . '%');
        }
        if (isset($filters['first_lastname'])) {
            $query->where('first_lastname', 'like', '%' . $filters['first_lastname'] . '%');
        }
        if (isset($filters['second_lastname'])) {
            $query->where('second_lastname', 'like', '%' . $filters['second_lastname'] . '%');
        }
        if (isset($filters['email'])) {
            $query->where('email', 'like', '%' . $filters['email'] . '%');
        }
        if (isset($filters['role_id'])) {
            $query->where('role_id', $filters['role_id']);
        }
        if (isset($filters['active'])) {
            $query->where('active', $filters['active']);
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

    public function scopeGetOrPaginate($query, $perPage)
    {
        if ($perPage) {
            return $query->paginate($perPage);
        }
        return $query->get();
    }

}
