<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatsSupport extends Model
{
    use \Illuminate\Database\Eloquent\Factories\HasFactory;
    protected $fillable = ['user_id', 'message','date_message','attended'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
