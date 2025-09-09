<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WorldSeeder extends Seeder
{
    public function run()
    {
        // Países
        DB::table('countries')->insertOrIgnore([
            ['id'=>1, 'name'=>'Colombia', 'iso2'=>'CO', 'iso3'=>'COL', 'created_at'=>now(), 'updated_at'=>now()],
            ['id'=>2, 'name'=>'México', 'iso2'=>'MX', 'iso3'=>'MEX', 'created_at'=>now(), 'updated_at'=>now()],
        ]);

        // Estados
        DB::table('states')->insertOrIgnore([
            ['id'=>1, 'country_id'=>1, 'name'=>'Antioquia', 'created_at'=>now(), 'updated_at'=>now()],
            ['id'=>2, 'country_id'=>2, 'name'=>'Jalisco', 'created_at'=>now(), 'updated_at'=>now()],
        ]);

        // Ciudades
        DB::table('cities')->insertOrIgnore([
            ['state_id'=>1, 'country_id'=>1, 'name'=>'Medellín', 'created_at'=>now(), 'updated_at'=>now()],
            ['state_id'=>2, 'country_id'=>2, 'name'=>'Guadalajara', 'created_at'=>now(), 'updated_at'=>now()],
        ]);
    }
}
