<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    public function run(): void
    {
        $csvPath = database_path('data/properties.csv');
        $handle = fopen($csvPath, 'r');

        $header = fgetcsv($handle);

        while (($row = fgetcsv($handle)) !== false) {
            $data = array_combine($header, $row);

            Property::create([
                'name' => $data['name'],
                'bedrooms' => (int) $data['bedrooms'],
                'bathrooms' => (int) $data['bathrooms'],
                'storeys' => (int) $data['storeys'],
                'garages' => (int) $data['garages'],
                'price' => (float) $data['price'],
            ]);
        }

        fclose($handle);
    }
}
