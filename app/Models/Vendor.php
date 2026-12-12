<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Vendor extends Model
{
    protected $fillable = ['name','category','phone','email','price_range','description']; public function bookings(){ return $this->belongsToMany(Booking::class, 'booking_vendor'); }
}
