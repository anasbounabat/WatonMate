<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;

class FetchGtfsData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gtfs:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetches the latest GTFS-RT Trip Updates using the Node.js worker';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting GTFS-RT data fetch...');

        $scriptPath = base_path('gtfs-fetcher.cjs');

        // Execute the Node.js script
        // We use 'node' assuming it's in the path. In production, might need full path.
        $result = Process::run("node {$scriptPath}");

        if ($result->successful()) {
            $this->info($result->output());
            $this->info('GTFS data successfully updated.');
            return Command::SUCCESS;
        } else {
            $this->error('Failed to fetch GTFS data.');
            $this->error($result->errorOutput());
            return Command::FAILURE;
        }
    }
}
