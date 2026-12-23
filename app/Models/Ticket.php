<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Ticket extends Model { protected $fillable=['ticket_number','tracking_token','reporter_name','reporter_unit','technician_id','category_id','title','description','location','attachment','priority','status','rejection_reason','resolution_notes','completed_at']; protected $casts=['completed_at'=>'datetime']; public function category(){return $this->belongsTo(Category::class);} public function technician(){return $this->belongsTo(User::class,'technician_id');} public function history(){return $this->hasMany(TicketHistory::class);} }
