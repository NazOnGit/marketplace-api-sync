<?php

namespace App\Console\Commands;

use App\Models\Stock;
use App\Models\Income;
use App\Models\Sale;
use App\Models\Order;

use Illuminate\Support\Facades\Http;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

// Registers the Artisan command name.
#[Signature('app:import-api-data')]
#[Description('Command description')]

// Creates a new command class named ImportApiData that inherits Laravel command functionality.
class ImportApiData extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {

        // Fetch data from API
        $response = Http::get(
            'http://109.73.206.144:6969/api/stocks',
            [
                'dateFrom' => now()->format('Y-m-d'),
                'page' => 1,
                'limit' => 500,
                'key' => 'E6kUTYrYwZq2tN4QEtyzsbEBk3ie',
            ]
        );
        // Testing Api response
        // dd($response->json());

        // Get the data array
        $data = $response->json()['data'];

        // Loop through each model endpoint record which is a representation of tables or migrations
        foreach ($data as $stocks) {
            Stock::create($stocks);
        }
        // Insert record into model table
        dd('Stocks imported');
    }
}
