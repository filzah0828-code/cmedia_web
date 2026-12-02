<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = ['user_id', 'product_id', 'region_id', 'nama_pelanggan', 'no_wa', 'alamat_pemasangan', 'status'];
    public function user() { return $this->belongsTo(User::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function region() { return $this->belongsTo(Region::class); }
}
