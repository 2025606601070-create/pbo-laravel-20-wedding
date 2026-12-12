<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class EventTask extends Model
{
    protected $fillable = ['booking_id','title','due_date','is_completed','notes']; protected $casts = ['due_date' => 'date','is_completed' => 'boolean']; public function booking(){ return $this->belongsTo(Booking::class); }
}
