<?php
// app/Models/TadaFund.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TadaFund extends Model
{
    use HasFactory;

    protected $table = 'ta_da_funds';

    protected $fillable = [
        'seller_id', 'fund_type', 'cities', 'origin_destn', 'work_destn',
        'other_destn', 'stay_info', 'travel_mode', 'start_km', 'start_km_doc',
        'end_km', 'end_km_doc', 'traveled_km', 'TA_expenses', 'ta_doc',
        'DA_expenses', 'da_doc', 'other_expenses', 'total_expenses',
        'miss_exp1st', 'miss_exp1st_doc', 'miss_exp2nd', 'miss_exp2nd_doc',
        'miss_exp3rd', 'miss_exp3rd_doc', 'school_visited_count',
        'parties_visited_count', 'payment', 'remarks', 'attached_docs',
        'added_date'
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
