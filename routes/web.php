<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\XmlFacturaController;
use App\Http\Controllers\CatalogCfdiUseController;
use App\Http\Controllers\CatalogActivityController;
use App\Http\Controllers\CatalogTaxRegimeController;
use App\Http\Controllers\CatalogPaymentFormController;

Route::get('/', function () {
    return view('home');
});

Route::post('/facturas/xml', [XmlFacturaController::class, 'procesarFacturas']);

Route::apiResource('clients', ClientController::class);
Route::apiResource('catalog-activities', CatalogActivityController::class);

Route::resource('catalog-cfdi-uses', CatalogCfdiUseController::class)->parameters([
    'catalog-cfdi-uses' => 'catalog_cfdi_use',
]);

Route::resource('catalog-tax-regimes', CatalogTaxRegimeController::class)->parameters([
    'catalog-tax-regimes' => 'catalog_tax_regime'
]);

Route::resource('catalog-payment-forms', CatalogPaymentFormController::class)->parameters([
  'catalog-payment-forms' => 'catalog_payment_form'
]);

Route::get('/{any}', function () {
    return view('home');
})->where('any', '.*');