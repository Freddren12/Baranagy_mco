<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Feedback extends Model { protected $fillable=['user_id','category','message','reply','replied_by','replied_at','archived_at']; protected function casts(): array{return ['replied_at'=>'datetime','archived_at'=>'datetime'];} public function user(){return $this->belongsTo(User::class);} public function replier(){return $this->belongsTo(User::class,'replied_by');} }
