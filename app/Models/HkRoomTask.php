<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HkRoomTask extends Model {
    use \App\Models\Concerns\HasAppModeScope;

    protected $table = "hk_room_tasks";
    protected $fillable = ["room_id","attendant_name","task_type","status_before","status_after","amenities_used","notes"];
    public function room() { return $this->belongsTo(Room::class, "room_id"); }
}
