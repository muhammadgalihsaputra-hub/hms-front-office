<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HkStockLog extends Model {
    use \App\Models\Concerns\HasAppModeScope;

    protected $table = "hk_stock_logs";
    protected $fillable = ["hk_item_id","action_type","qty","room_number","actor_name","notes"];
    public function item() { return $this->belongsTo(HkItem::class, "hk_item_id"); }
}
