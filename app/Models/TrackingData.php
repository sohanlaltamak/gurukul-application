<?php
// app/Models/TrackingData.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrackingData extends Model
{
    use HasFactory;

    protected $table = 'tracking_data';
    protected $primaryKey = 'track_id';

    protected $fillable = [
        'user_id', 'logg_id', 'track_lat', 'track_lng', 'address',
        'place_id', 'track_timeStamp', 'stop_time', 'added_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
