<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CatalogTaxRegime;

class CatalogTaxRegimeSeeder extends Seeder
{
    public function run(): void
    {
        $regimenes = [
            '601' => 'General de Ley Personas Morales',
            '605' => 'Sueldos y Salarios e Ingresos Asimilados a Salarios',
            '606' => 'Arrendamiento',
            '608' => 'Demás ingresos',
            '609' => 'Consolidación',
            '610' => 'Residentes en el Extranjero sin Establecimiento Permanente en México',
            '611' => 'Ingresos por Dividendos (socios y accionistas)',
            '612' => 'Personas Físicas con Actividades Empresariales y Profesionales',
            '614' => 'Ingresos por intereses',
            '616' => 'Sin obligaciones fiscales',
            '620' => 'Sociedades Cooperativas de Producción que optan por diferir sus ingresos',
            '621' => 'Incorporación Fiscal',
            '622' => 'Actividades Agrícolas, Ganaderas, Silvícolas y Pesqueras',
            '623' => 'Opcional para Grupos de Sociedades',
            '624' => 'Coordinados',
            '628' => 'Hidrocarburos',
            '607' => 'Régimen de Enajenación o Adquisición de Bienes',
            '629' => 'De los Regímenes Fiscales Preferentes y de las Empresas Multinacionales',
            '630' => 'Enajenación de acciones en bolsa de valores',
            '626' => 'Régimen Simplificado de Confianza',
        ];

        foreach ($regimenes as $code => $description) {
            CatalogTaxRegime::updateOrCreate(
                ['code' => $code],
                ['description' => $description]
            );
        }
    }
}
