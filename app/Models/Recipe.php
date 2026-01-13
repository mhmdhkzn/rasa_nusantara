<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    // Tambahkan fungsi ini agar Resep bisa memanggil Kategorinya
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}