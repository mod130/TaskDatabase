<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    
    public function Customers():BelongsTo
    {
      return $this->belongsTo(Customer ::class);


    }
 public function  Order_deatil():HasMany
{
    return $this ->hasMany(Order_deatils::class);
    
}
public function PaymentMethods():BelongsTo{
        return $this->belongsTo(PaymentMethod::class);

    }

     public function  Proudct():HasMany
{
    return $this ->hasMany(Proudct::class);
    
}

}
