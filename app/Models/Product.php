<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Product extends Model
{

    use HasFactory;
    protected $table = 'product';

    
    protected $fillable = ['name', 'description', 'price', 'category_id'];

    //para ocultar la informacion de la consulta o del regreso de product
    protected $hidden = [

        "updated_at",
        "created_at"
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
