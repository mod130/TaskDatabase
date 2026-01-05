<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Catagory extends Model
{
    public function Proudcts() {
         return $this->belongsTo(Proudct::class);

    }
}
