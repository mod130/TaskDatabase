<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class proudct extends Model
{
    public function Catagorys():HasOne{
    return $this->Hasone(Catagory::class);

      
    }
        public function  Orders() :BelongsTo{
    return $this->belongsTo(Order::class);

      
    }
    

}
