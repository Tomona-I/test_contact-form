<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id',
        'first_name',
        'last_name',
        'gender',
        'email',
        'tel',
        'address',
        'building',
        'detail',
    ];
    
    // keep id guarded from mass assignment as a safety measure
    protected $guarded = ['id'];

    public static $rules = array(
        'category_id' => 'integer|min:1|max:5',
        'gender' => 'integer|min:1|max:3',
        'email' => 'email',
        'tel' => 'tel',
    );

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }
}
