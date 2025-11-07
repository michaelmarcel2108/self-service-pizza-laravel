<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; 
use App\Models\Category;
use App\Models\DetailTransaction; 

class Product extends Model
{
    use HasFactory;
    
    protected $primaryKey = 'product_id'; 
    public $incrementing = true; 
    protected $keyType = 'int'; 
    
    protected $fillable = [ 
        'name', 
        'description', 
        'category_id', 
        'price', 
        'stock', 
        'slug',
        'img', // Nama kolom yang menyimpan path/URL gambar
    ]; 
    
    // MUTATOR: Membuat slug secara otomatis dari nama
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        // Str::slug() menangani potensi karakter non-URL
        $this->attributes['slug'] = Str::slug($value); 
    }
    
    public function category() 
    { 
        return $this->belongsTo(Category::class, 'category_id', 'category_id'); 
    } 
    
    public function detailTransactions()
    {
        return $this->hasMany(DetailTransaction::class, 'product_id', 'product_id');
    }
}