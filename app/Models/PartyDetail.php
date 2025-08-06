<?php
// app/Models/PartyDetail.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartyDetail extends Model
{
    use HasFactory;

    protected $table = 'party_details';

    protected $fillable = [
        'seller_id', 'party_name', 'concern_person', 'concern_name',
        'concern_m', 'p_concern_visiting_card', 'p_concern_remarks',
        'address', 'p_pincode', 'party_phone', 'party_m', 'party_email',
        'p_state', 'p_district', 'p_city', 'p_category', 'p_visit_purpose',
        'p_visit_purpose_remarks', 'p_sampling', 'p_primary_sampling',
        'p_group_sampling', 'p_sampling_month', 'p_ett', 'p_discount',
        'p_order_images', 'p_payment_mode', 'p_cheque_no', 'p_payment_price',
        'p_cheque_price', 'p_not_received_reason', 'p_otp_email',
        'p_remarks', 'visit_date'
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
