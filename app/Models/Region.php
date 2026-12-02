<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    protected $fillable = ['nama_wilayah'];
    public function prices() { return $this->hasMany(ProductPrice::class); }
}
