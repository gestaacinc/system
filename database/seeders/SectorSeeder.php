<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sector;

class SectorSeeder extends Seeder
{
    public function run(): void
    {
        $sectors = [
            'Agriculture, Forestry and Fishery',
            'Human Health and Health Care / Social Work',
            'Arts and Entertainment, Recreation',
            'Construction',
            'Education',
            'Financial and Insurance Activities',
            'Hospitality / Tourism',
            'Information and Communication Technology (ICT)',
            'Manufacturing',
            'Maritime',
            'Mining and Quarrying',
            'Wholesale and Retail Trade',
            'Transportation and Storage',
            'Utilities (Water Supply, Sewerage, Waste Management)',
            'Other Community, Social and Personal Service Activities',
        ];

        foreach ($sectors as $sector) {
            Sector::create(['name' => $sector]);
        }
    }
}