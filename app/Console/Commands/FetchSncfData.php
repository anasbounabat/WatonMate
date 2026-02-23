<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class FetchSncfData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-sncf';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch traffic data from SNCF API';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $apiKey = env('SNCF_API_KEY');
        if (!$apiKey) {
            $this->error('SNCF_API_KEY is not set in .env');
            return 1;
        }

        $this->info('Fetching SNCF data...');

        // Fetch Disruptions (Traffic Alerts)
        $response = Http::withBasicAuth($apiKey, '')
            ->get('https://api.sncf.com/v1/coverage/sncf/disruptions');

        if ($response->failed()) {
            $this->error('Failed to fetch data: ' . $response->status() . ' ' . $response->body());
            return 1;
        }

        $data = $response->json();
        
        // Save raw data or processed data
        // For now, let's save the raw disruptions to match the pattern (sort of)
        // We'll save it to a new file so we don't overwrite the GTFS one yet
        Storage::put('sncf_disruptions.json', json_encode($data, JSON_PRETTY_PRINT));

        $count = isset($data['disruptions']) ? count($data['disruptions']) : 0;
        $this->info("Successfully fetched {$count} disruptions.");
        
        return 0;
    }
}
