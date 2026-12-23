<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use Notifiable;
    protected $table = 'users';
    protected $fillable = ['employee_id','name','email','username','password','role','department','phone','is_active'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['password'=>'hashed','is_active'=>'boolean']; }
    public function tickets() { return $this->hasMany(Ticket::class, 'technician_id'); }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function canAccessPanel(\Filament\Panel $panel): bool { return $this->is_active && $panel->getId() === 'admin' && $this->isAdmin(); }
    public function getAuthIdentifierName() { return 'username'; }
}
