<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogPaymentForm extends Model
{
    /** @use HasFactory<\Database\Factories\CatalogPaymentFormFactory> */
    use HasFactory;

    protected $fillable = ['code', 'description'];
}
