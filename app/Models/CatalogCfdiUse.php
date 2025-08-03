<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogCfdiUse extends Model
{
    /** @use HasFactory<\Database\Factories\CatalogCfdiUseFactory> */
    use HasFactory;

    protected $fillable = ['code', 'description'];
}
