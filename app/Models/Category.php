<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Category extends Model { protected $fillable=['category_name','description','is_active']; protected $casts=['is_active'=>'boolean']; public function tickets(){return $this->hasMany(Ticket::class);} }
