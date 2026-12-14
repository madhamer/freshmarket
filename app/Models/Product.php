<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Product extends Model
{
    protected $fillable = [
        'user_id', 'name', 'category', 'description',
        'price', 'unit', 'stock', 'harvest_date', 'image',
    ];

    protected $casts = ['harvest_date' => 'date'];

    public function farmer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
