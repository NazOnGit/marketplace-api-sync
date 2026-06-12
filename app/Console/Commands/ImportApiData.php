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

// ImportApiData inherits Laravel's Command class.
// This gives our class access to Artisan command functionality
// such as running from the terminal and displaying messages with $this->info().
class ImportApiData extends Command
{
    // Stores the API key once so it can be reused by all import methods.
    private string $key = 'E6kUTYrYwZq2tN4QEtyzsbEBk3ie';

    // Entry point of the Artisan command.
    // Laravel automatically calls handle() when:
    // php artisan app:import-api-data
    // is executed in the terminal.
    public function handle()
    {
        // $this refers to the current ImportApiData object.
        // Call each import method to fetch and save data
        // from all API endpoints.

        $this->importStocks();
        $this->importIncomes();
        $this->importSales();
        $this->importOrders();

        // Display a success message in the terminal.
        $this->info('All imports completed.');
    }

    // Imports stock records from the API into the stocks table.
    private function importStocks()
    {
        // Total number of pages available from the stocks endpoint.
        $this->info('Importing stocks...');
        $lastPage = 8;

        // Start at page 1 and continue while the current page
        // is less than or equal to the last page.
        // <= means "less than OR equal to".
        // Example: 1,2,3,4,5,6,7,8
        for ($page = 1; $page <= $lastPage; $page++) {

            // Http::timeout(120)
            // = Laravel HTTP client will wait up to 120 seconds for a response.
            // retry(3, 2000)
            // = If a request fails because of a connection problem or timeout,
            // Laravel automatically retries up to 3 times and waits 2 seconds
            // between attempts.
            $response = Http::timeout(120)->retry(3, 2000)->get(
                'http://109.73.206.144:6969/api/stocks',
                [
                    'dateFrom' => now()->format('Y-m-d'),
                    'page' => $page,
                    'limit' => 500,
                    'key' => $this->key,
                ]
            );


            if (!$response->successful()) {
                dd(
                    'failed on page: ' . $page,
                    $$response->status(),
                    $response->body()
                );
            }
            // Extract only the API records from the JSON response.
            $data = $response->json()['data'];

            foreach ($data as $stock) {

                // Create a new row in the stocks table
                // using the current API record.
                Stock::create($stock);
            }

            // Show import progress in the terminal.
            $this->info("Stocks page {$page}/{$lastPage}");
        }
    }

    private function importIncomes()

    {
        $this->info('Importing incomes...');
        $lastPage = 1;

        for ($page = 1; $page <= $lastPage; $page++) {
            $response = Http::timeout(120)->retry(3, 2000)->get(
                'http://109.73.206.144:6969/api/incomes',
                [
                    'dateFrom' => '2026-03-01',
                    'dateTo' => '2026-06-12',
                    'page' => $page,
                    'limit' => 500,
                    'key' => $this->key,
                ]
            );


            if (!$response->successful()) {
                dd(
                    'failed on page: ' . $page,
                    $$response->status(),
                    $response->body()
                );
            }
            $data = $response->json()['data'];

            foreach ($data as $income) {
                Income::create($income);
            }
            $this->info("Incomes page {$page}/{$lastPage}");
        }
    }

    private function importSales()
    {
        $this->info('Importing sales...');
        $lastPage = 84;
        for ($page = 1; $page <= $lastPage; $page++) {

            $response = Http::timeout(120)->retry(3, 2000)->get(
                'http://109.73.206.144:6969/api/sales',
                [
                    'dateFrom' => '2026-03-01',
                    'dateTo' => '2026-06-12',
                    'page' => $page,
                    'limit' => 500,
                    'key' => $this->key,
                ]
            );



            if (!$response->successful()) {
                dd(
                    'failed on page: ' . $page,
                    $$response->status(),
                    $response->body()
                );
            }
            $data = $response->json()['data'];


            foreach ($data as $sale) {
                Sale::create($sale);
            }
            $this->info("Sales page {$page}/{$lastPage}");
        }
    }

    private function importOrders()
    {
        $this->info('Importing orders...');
        $lastPage = 290;


        // Resume import from page 167.
        // Pages 1-166 were already imported successfully
        // before the API returned timeout/rate-limit responses.
        for ($page = 167; $page <= $lastPage; $page++) {

            $response = Http::timeout(120)->retry(3, 2000)->get(
                'http://109.73.206.144:6969/api/orders',
                [
                    'dateFrom' => '2026-03-01',
                    'dateTo' => '2026-06-12',
                    'page' => $page,
                    'limit' => 500,
                    'key' => $this->key,
                ]
            );

            if (!$response->successful()) {
                dd(
                    'failed on page: ' . $page,
                    $$response->status(),
                    $response->body()
                );
            }
            $data = $response->json()['data'];

            foreach ($data as $order) {
                Order::create($order);
            }
            $this->info("Orders page {$page}/{$lastPage}");

            // Small pause to avoid hitting API rate limits.
            // Status 429 means the API thinks we are sending requests too quickly.
            sleep(1);
        }
    }
}
