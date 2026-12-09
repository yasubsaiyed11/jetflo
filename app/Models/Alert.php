<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model {  protected $guarded = []; public function asset(){return $this->belongsTo(Asset::class);} public function customer(){return $this->belongsTo(User::class,"customer_id");} }
