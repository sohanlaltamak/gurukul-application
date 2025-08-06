<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SampleBooksNew extends Model
{
    use HasFactory;

    protected $table = 'sample_books_new';
    protected $primaryKey = 'book_id';

    protected $fillable = [
        'BC_No',
        'Book_Name',
        'Group_type',
        'book_group',
        'RATE',
        'QTY',
        'is_deleted',
    ];

    protected $casts = [
        'RATE' => 'decimal:2',
        'is_deleted' => 'boolean',
    ];
}
