<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddNewPost extends Model
{
    use HasFactory;

    protected $table = 'add_new_posts';
    protected $fillable = [
        'vehicle_category',
        'vehicle_type',
        'vehicle_brand',
        'vehicle_model',
        'manufacture_year',
        'register_year',
        'register_number',
        'mileage',
        'previous_owners_count',
        'document_type'];

    public static function where(string $string, mixed $register_number)
    {
    }

    public static function create(array $array)
    {
    }
}
