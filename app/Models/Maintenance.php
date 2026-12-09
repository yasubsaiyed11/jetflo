<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model {  protected $guarded = []; protected $casts=["scheduled_on"=>"date"]; public function asset(){return $this->belongsTo(Asset::class);} public function technician(){return $this->belongsTo(User::class,"assigned_to");} }
