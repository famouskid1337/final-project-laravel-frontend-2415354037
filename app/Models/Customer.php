<?php
// app/Models/Customer.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['customer_id', 'name', 'email', 'address', 'status'];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
