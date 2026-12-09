<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Certificate extends Model { protected $guarded = []; public function getUrlAttribute(){ return $this->pdf_url ?: ($this->file ? asset("storage/".$this->file) : null); } }
