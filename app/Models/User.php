<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
class User extends Authenticatable {
 protected $fillable=['name','username','email','password','role','position','address','contact','is_approved'];
 protected $hidden=['password','remember_token'];
 protected function casts(): array { return ['password'=>'hashed','is_approved'=>'boolean']; }
 public function requests(): HasMany { return $this->hasMany(ResidentRequest::class); }
 public function isOfficial(): bool { return $this->role==='official'; }
 public function isCaptain(): bool { return $this->isOfficial() && $this->position==='Barangay Captain'; }
}
