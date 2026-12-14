<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{

    public function relation():HasMany
    {
        return $this->hasMany(Relation::class);
    }

}
