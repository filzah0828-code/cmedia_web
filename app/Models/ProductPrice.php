<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ProductPrice extends Model
{
    protected $fillable = ['product_id', 'region_id', 'harga'];
    public function product() { return $this->belongsTo(Product::class); }
    public function region() { return $this->belongsTo(Region::class); }
}
