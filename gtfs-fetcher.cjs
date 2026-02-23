const fetch = require("node-fetch");
const fs = require("fs");
const path = require("path");
const GtfsRealtimeBindings = require("gtfs-realtime-bindings");

// IDs for different feeds
// Note: These are SNCF Open Data feeds.
// For RATP/Metro specific data, an IDFM API Key is usually required.
const FEEDS = [
    {
        name: "trip_updates",
        url: "https://proxy.transport.data.gouv.fr/resource/sncf-gtfs-rt-trip-updates",
        file: "storage/app/gtfs_trip_updates.json"
    },
    {
        name: "service_alerts",
        url: "https://proxy.transport.data.gouv.fr/resource/sncf-gtfs-rt-service-alerts",
        file: "storage/app/gtfs_service_alerts.json"
    }
];

const MAX_RETRIES = 5;
const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

async function fetchFeed(feedConfig, retries = 0) {
    try {
        console.log(`[${feedConfig.name}] Fetching... (Attempt ${retries + 1})`);

        const response = await fetch(feedConfig.url, {
            headers: { 'User-Agent': 'WagonMate-GtfsFetcher/1.0' }
        });

        if (!response.ok) {
            throw new Error(`HTTP Error: ${response.status} ${response.statusText}`);
        }

        const buffer = await response.arrayBuffer();

        // Parse the binary data
        const feed = GtfsRealtimeBindings.transit_realtime.FeedMessage.decode(new Uint8Array(buffer));

        // Serialize to basic JSON object
        const jsonData = GtfsRealtimeBindings.transit_realtime.FeedMessage.toObject(feed, {
            enums: String,
            longs: String,
            defaults: true,
        });

        const outputPath = path.join(__dirname, feedConfig.file);

        // Ensure output directory exists
        const dir = path.dirname(outputPath);
        if (!fs.existsSync(dir)) {
            fs.mkdirSync(dir, { recursive: true });
        }

        // Save to file
        fs.writeFileSync(outputPath, JSON.stringify(jsonData, null, 2));
        console.log(`[${feedConfig.name}] Success! Saved to ${feedConfig.file} (${jsonData.entity ? jsonData.entity.length : 0} entities)`);

    } catch (error) {
        console.error(`[${feedConfig.name}] Error: ${error.message}`);

        if (retries < MAX_RETRIES) {
            const delay = Math.pow(2, retries) * 1000;
            console.log(`[${feedConfig.name}] Retrying in ${delay}ms...`);
            await sleep(delay);
            return fetchFeed(feedConfig, retries + 1);
        } else {
            console.error(`[${feedConfig.name}] Max retries reached. Skipping.`);
        }
    }
}

async function run() {
    console.log("Starting GTFS-RT Fetcher...");
    // Run all fetches in parallel
    await Promise.all(FEEDS.map(feed => fetchFeed(feed)));
    console.log("Done.");
}

run();
