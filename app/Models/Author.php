<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Author extends Model
{
    //One Author can have many Articles
    public function articles(): HasMany{
        return $this->hasMany(Article::class);
    }
}
