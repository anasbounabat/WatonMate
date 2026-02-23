<?php

namespace App\Services;

class TrafficService
{
    public function getDisruptions()
    {
        $alerts = [];
        $path = storage_path('app/private/sncf_disruptions.json');

        if (!file_exists($path)) {
            return $alerts;
        }

        $data = json_decode(file_get_contents($path), true);
        if (!isset($data['disruptions'])) {
            return $alerts;
        }

        foreach ($data['disruptions'] as $disruption) {
            
            // Navitia Format Extraction
            $header = 'Info Trafic';
            $description = '';
            
            if (isset($disruption['messages'])) {
                foreach ($disruption['messages'] as $msg) {
                    if (!empty($msg['text'])) {
                        $description .= $msg['text'] . " ";
                    }
                }
            }
            $description = trim($description) ?: 'Pas de détail';

            if (isset($disruption['severity']['name'])) {
                $header = $disruption['severity']['name'];
            }

            // Extract Lines & Coordinates
            $lines = [];
            $coordinates = [];

            if (isset($disruption['impacted_objects'])) {
                foreach ($disruption['impacted_objects'] as $io) {
                    // Check for Line object
                    if (isset($io['pt_object']['embedded_type']) && $io['pt_object']['embedded_type'] === 'line') {
                        if (isset($io['pt_object']['line']['code'])) {
                            $lines[] = $io['pt_object']['line']['code'];
                        } elseif (isset($io['pt_object']['line']['name'])) {
                            $lines[] = $io['pt_object']['line']['name'];
                        }
                    }
                    
                    // Check for Stop Points with coordinates
                    if (isset($io['impacted_stops'])) {
                         foreach ($io['impacted_stops'] as $stop) {
                             if (isset($stop['stop_point']['coord']['lat']) && isset($stop['stop_point']['coord']['lon'])) {
                                 // We only take one point per disruption to avoid cluttering, or take all?
                                 // Let's take the first one for now as a "center" of disruption if meaningful,
                                 // or maybe we need a sophisticated center-finding logic. 
                                 // For now, let's collect all uniquely.
                                 $coordinates[] = [
                                     'lat' => (float)$stop['stop_point']['coord']['lat'],
                                     'lng' => (float)$stop['stop_point']['coord']['lon'],
                                     'name' => $stop['stop_point']['name'] ?? 'Arrêt'
                                 ];
                             }
                         }
                    }
                }
            }
            $lines = array_unique($lines);

            // --- FILTERING & GROUPING ---
            $fullText = $header . ' ' . $description . ' ' . implode(' ', $lines);
            
            // Whitelist
            $whitelist = [
                'RER', 'Transilien', 
                'Ligne H', 'Ligne J', 'Ligne K', 'Ligne L', 'Ligne N', 'Ligne P', 'Ligne R', 'Ligne U',
                'Ligne A', 'Ligne B', 'Ligne C', 'Ligne D', 'Ligne E',
                'T4', 'Tram 4', 'Tramway 4', 'Aulnay', 
                'Paris', 'Gare du Nord', 'Saint-Lazare', 'Châtelet', 'Gare de Lyon', 'Montparnasse', 'Est', 'Bercy', 'Austerlitz',
                'La Défense', 'Saint-Denis', 'Val de Fontenay', 'Juvisy', 'Massy', 'Versailles', 'Cergy', 'Poissy', 'Melun', 'Corbeil',
                'SNCF Transilien'
            ];

            $isRelevant = false;
            foreach ($whitelist as $keyword) {
                if (stripos($fullText, $keyword) !== false) {
                    $isRelevant = true;
                    break;
                }
            }

            foreach ($lines as $lineCode) {
                if (preg_match('/^(A|B|C|D|E|H|J|K|L|N|P|R|U)$/i', $lineCode)) {
                    $isRelevant = true;
                    break;
                }
            }

            // Blacklist
            $blacklist = [
                'TER Grand Est', 'TER Nouvelle-Aquitaine', 'TER Hauts-de-France', 
                'TER Auvergne', 'TER Bourgogne', 'TER Sud', 'TER Occitanie', 
                'TER Centre', 'TER Pays de la Loire', 'TER BreizhGo',
                'LiO', 'Mobigo', 'Fluo', 'Nomad', 'Zou', 'Rémi'
            ];

            foreach ($blacklist as $keyword) {
                if (stripos($fullText, $keyword) !== false) {
                    $isRelevant = false;
                    break;
                }
            }

            if ($isRelevant) {
                $category = 'Autre';
                
                // Categorize
                $foundGroup = false;
                foreach ($lines as $line) {
                        if (preg_match('/^[A-E]$/', $line)) {
                            $category = 'RER';
                            $foundGroup = true;
                            break;
                        }
                        if (preg_match('/^[HJKLNRUP]$/', $line)) {
                            $category = 'Transilien';
                            $foundGroup = true;
                            break;
                        }
                }

                if (!$foundGroup) {
                    if (stripos($fullText, 'RER') !== false) $category = 'RER';
                    elseif (stripos($fullText, 'Transilien') !== false) $category = 'Transilien';
                    elseif (stripos($fullText, 'Tram') !== false) $category = 'Tramway';
                }

                $alerts[$category][] = [
                    'id' => $disruption['id'],
                    'cause' => $disruption['cause'] ?? 'UNKNOWN',
                    'effect' => $disruption['severity']['effect'] ?? 'UNKNOWN',
                    'header' => $header,
                    'description' => $description,
                    'lines' => $lines,
                    'coordinates' => $coordinates // List of impacted stops
                ];
            }
        }
        
        return $alerts;
    }
}