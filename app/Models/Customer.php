<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    public function Orders(): HasMany
    {
      return $this ->hasMany(order::class , 'user_id');

    }
    
}

