<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrafficController extends Controller
{
    protected $trafficService;

    public function __construct(\App\Services\TrafficService $trafficService)
    {
        $this->trafficService = $trafficService;
    }

    public function index()
    {
        $alerts = $this->trafficService->getDisruptions();
        return view('live_traffic', ['grouped_alerts' => $alerts]);
    }

    public function snapmap()
    {
        $alerts = $this->trafficService->getDisruptions();
        // Flatten alerts for JS
        $disruptions = [];
        foreach ($alerts as $type => $group) {
            foreach ($group as $alert) {
                if (!empty($alert['coordinates'])) {
                    foreach ($alert['coordinates'] as $coord) {
                        $disruptions[] = [
                            'id' => $alert['id'],
                            'lat' => $coord['lat'],
                            'lng' => $coord['lng'],
                            'type' => $type,
                            'header' => $alert['header'],
                            'description' => $alert['description']
                        ];
                    }
                }
            }
        }

        return view('snapmap', ['disruptions' => $disruptions]);
    }
}
