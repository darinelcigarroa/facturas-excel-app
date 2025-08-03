<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogTaxRegime extends Model
{
    /** @use HasFactory<\Database\Factories\CatalogTaxRegimeFactory> */
    use HasFactory;

    protected $fillable = ['code', 'description'];
}
