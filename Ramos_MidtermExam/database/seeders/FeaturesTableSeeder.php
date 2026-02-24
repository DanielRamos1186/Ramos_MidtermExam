<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeaturesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('features')->insert([
            ['FeatureName' => 'Model', 'Description' => 'is the part of Laravel that talks directly to the database to get or save information.'],
            ['FeatureName' => 'View', 'Description' => 'the view is the UI layer the user sees. '],
            ['FeatureName' => 'Controller', 'Description' => 'manager that handles requests and decides what data to show'],
            ['FeatureName' => 'Routes', 'Description' => 'are the names or paths that tell Laravel which page or function to open'],
            ['FeatureName' => 'Middleware', 'Description' => 'it acts as the gatekeeper that the request will go through first even before the controller. '],
            ['FeatureName' => 'Blade Templates', 'Description' => ' are ready made layouts for building the user interface.'],
            ['FeatureName' => 'Migrations', 'Description' => 'are instructions that create or change tables in the database.'],
            ['FeatureName' => 'Seeders', 'Description' => 'are scripts that fill the database with sample or starting data'],
            ['FeatureName' => 'Database', 'Description' => 'This is where the data for project is stored.'],
            ['FeatureName' => 'Eloquent ORM', 'Description' => ' is the tool that makes working with database records feel like working with simple objects']

        ]);
    }
}
