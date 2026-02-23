const fetch = require("node-fetch");
const GtfsRealtimeBindings = require("gtfs-realtime-bindings");

const URL = "https://proxy.transport.data.gouv.fr/resource/sncf-gtfs-rt-service-alerts";

async function checkAlerts() {
    try {
        console.log("Fetching Service Alerts...");
        const response = await fetch(URL);
        const buffer = await response.arrayBuffer();
        const feed = GtfsRealtimeBindings.transit_realtime.FeedMessage.decode(new Uint8Array(buffer));
        const data = GtfsRealtimeBindings.transit_realtime.FeedMessage.toObject(feed, { enums: String, defaults: true });

        console.log(`Found ${data.entity ? data.entity.length : 0} alerts.`);

        // Print first 5 alerts to see what lines they cover
        if (data.entity) {
            data.entity.slice(0, 5).forEach(e => {
                if (e.alert) {
                    console.log("\n--- Alert ---");
                    console.log("Cause:", e.alert.cause);
                    console.log("Effect:", e.alert.effect);
                    console.log("Header:", JSON.stringify(e.alert.headerText));
                    console.log("Description:", JSON.stringify(e.alert.descriptionText));
                    console.log("Informed Entities:", JSON.stringify(e.alert.informedEntity));
                }
            });
        }
    } catch (e) {
        console.error(e);
    }
}

checkAlerts();
