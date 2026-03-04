<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model; 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;

class Supplier extends Model {
    use HasFactory, Notifiable;

    protected $fillable = ['supplier_code', 'supplier_name', 'contact_email', 'contact_number'];

    
public function products()
{
    
    return $this->belongsToMany(Product::class, 'stock_entries', 'supplier_id', 'product_id')
                ->withPivot('quantity', 'delivery_reference')
                ->withTimestamps();
}
}