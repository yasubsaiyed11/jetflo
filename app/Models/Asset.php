<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Asset extends Model { use SoftDeletes; protected $guarded = []; protected $casts=["next_maintenance"=>"date","installed_on"=>"date","delivered_on"=>"date","warranty_until"=>"date"]; public function customer(){return $this->belongsTo(User::class,"customer_id");} public function order(){return $this->belongsTo(Order::class);} public function orderItem(){return $this->belongsTo(OrderItem::class,"order_item_id");} public function engineers(){return $this->belongsToMany(User::class,"asset_assignments");} public function readings(){return $this->hasMany(SensorReading::class);} public function alerts(){return $this->hasMany(Alert::class);} public function maintenances(){return $this->hasMany(Maintenance::class);} }
