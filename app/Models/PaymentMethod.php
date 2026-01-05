<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentMethod extends Model
{
    public function Orders():BelongsTo{
        return $this->belongsTo(order::class);
    }
}
