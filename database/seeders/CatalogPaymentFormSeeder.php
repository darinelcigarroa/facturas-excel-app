<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CatalogPaymentForm;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CatalogPaymentFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $formasPago = [
            '01' => 'Efectivo',
            '02' => 'Cheque nominativo',
            '03' => 'Transferencia electrónica de fondos (incluye SPEI)',
            '04' => 'Tarjeta de crédito',
            '28' => 'Tarjeta de débito',
            '99' => 'Por definir',
        ];

        foreach ($formasPago as $code => $description) {
            CatalogPaymentForm::updateOrCreate(
                ['code' => $code],
                ['description' => $description]
            );
        }
    }
}
