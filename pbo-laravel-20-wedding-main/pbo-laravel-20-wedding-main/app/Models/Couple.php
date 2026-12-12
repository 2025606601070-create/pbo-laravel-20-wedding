<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Couple extends Model
{
    protected $fillable = ['bride_name','groom_name','phone','email']; public function bookings(){ return $this->hasMany(Booking::class); }
}
