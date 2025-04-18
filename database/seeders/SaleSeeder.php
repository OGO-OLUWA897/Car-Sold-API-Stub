<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\Sale;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/sales.csv');
        $data = array_map('str_getcsv', file($path));
        $headers = array_map('strtolower', $data[0]);
        unset($data[0]);

        foreach ($data as $row) {
            $row = array_combine($headers, $row);
            Sale::create([
                'manufacturer' => $row['manufacturer'],
                'country' => $row['country'],
                'introduced' => $row['introduced'],
                'quantity' => $row['quantity'],
            ]);
        }
    }
}
