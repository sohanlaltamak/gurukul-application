<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeoLocation extends Model
{
    use HasFactory;

    protected $table = 'geo_locations_new'; // Using the newer table

    protected $fillable = [
        'name',
        'parent_id',
        'location_type',
    ];

    public function parent()
    {
        return $this->belongsTo(GeoLocation::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(GeoLocation::class, 'parent_id');
    }
}
