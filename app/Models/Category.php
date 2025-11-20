<?php

namespace App\Models;

use App\Models\Brew;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description'];

    public function brews()
    {
        return $this->hasMany(Brew::class);
    }
}
