<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class WeddingPackage extends Model
{
    protected $fillable = ['name','category','description','price','capacity']; public function bookings(){ return $this->hasMany(Booking::class); }
}
