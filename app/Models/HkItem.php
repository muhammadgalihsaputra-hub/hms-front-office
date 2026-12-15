<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HkItem extends Model {
    protected $table = "hk_items";
    protected $fillable = ["code","name","category","unit","stock_clean","stock_in_use","stock_dirty","min_stock"];
    public function logs() { return $this->hasMany(HkStockLog::class, "hk_item_id")->latest(); }
}
