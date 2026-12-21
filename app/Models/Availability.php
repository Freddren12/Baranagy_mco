<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Availability extends Model {
 public $timestamps=false;
 protected $table='availability';
 protected $fillable=['official_id','day','status','note'];
 public function official(){return $this->belongsTo(User::class,'official_id');}
}
