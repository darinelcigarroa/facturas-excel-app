<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogActivity extends Model
{
    /** @use HasFactory<\Database\Factories\CatalogActivityFactory> */
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function clients () {
        return $this->hasMany(Client::class);
    }
}
