<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class HkReport extends Model {
    use \App\Models\Concerns\HasAppModeScope;

    protected $table = "hk_reports";
    protected $fillable = ["room_id","report_type","title","description","reported_by","status","resolved_at"];
    protected $casts = ["resolved_at" => "datetime"];
    public function room() { return $this->belongsTo(Room::class, "room_id"); }
}
