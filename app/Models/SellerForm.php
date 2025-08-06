<?php
// app/Models/SellerForm.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerForm extends Model
{
    use HasFactory;

    protected $table = 'seller_forms';
    protected $primaryKey = 'form_id';

    protected $fillable = [
        'seller_id', 'visit_no', 'visited_area', 'visit_count', 'school_name',
        'sch_category', 'address', 'pincode', 'sch_phone', 'sch_mobile',
        'sch_email', 'district', 'city', 'state', 'sch_branches', 'sch_stg',
        'sch_upto', 'purchase', 'concern_person', 'concern_name',
        'concern_remarks', 'concern_visiting_card', 'concern_m', 'other_person',
        'visit_purpose', 'visit_purpose_remarks', 'teacher_names',
        'teacher_mobiles', 'sampling', 'primary_sampling', 'group_sampling',
        'sampling_month', 'bose', 'party_id', 'old_school_id', 'party_name',
        'order_images', 'payment_mode', 'cheque_no', 'payment_price',
        'cheque_price', 'not_received_reason', 'remarks', 'otp_email',
        'visit_date'
    ];

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
