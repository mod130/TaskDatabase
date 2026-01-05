<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order_deatils extends Model
{
public function Orders():BelongsTo
    {
      return $this->belongsTo(Order ::class);}
}
