<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Booking extends Model
{
    protected $fillable = ['couple_id','wedding_package_id','event_date','venue','guest_count','total_price','deposit','status','notes']; protected $casts = ['event_date' => 'date']; public function couple(){ return $this->belongsTo(Couple::class); } public function weddingPackage(){ return $this->belongsTo(WeddingPackage::class); } public function tasks(){ return $this->hasMany(EventTask::class); } public function payments(){ return $this->hasMany(Payment::class); } public function vendors(){ return $this->belongsToMany(Vendor::class, 'booking_vendor'); }
}
