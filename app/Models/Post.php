<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['title', 'body', 'image_url', 'user_id'])]
#[Hidden(['user_id'])]

class Post extends Model
{

    protected $with = ['user'];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer'
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
