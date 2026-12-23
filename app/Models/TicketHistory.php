<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class TicketHistory extends Model { public $timestamps=false; protected $table='ticket_history'; protected $fillable=['ticket_id','user_id','old_status','new_status','notes','is_internal','created_at']; protected $casts=['is_internal'=>'boolean','created_at'=>'datetime']; public function ticket(){return $this->belongsTo(Ticket::class);} public function user(){return $this->belongsTo(User::class);} }
