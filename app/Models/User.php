<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use Notifiable;
    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['is_active' => 'boolean'];
    public function isAdmin(): bool { return in_array($this->role, ['super_admin', 'limited_admin']); }
    public function orders() { return $this->hasMany(Order::class); }
    public function assets() { return $this->hasMany(Asset::class, 'customer_id'); }
    public function alerts() { return $this->hasMany(Alert::class, 'customer_id'); }
    public function assignedAssets() { return $this->belongsToMany(Asset::class, 'asset_assignments'); }
}
