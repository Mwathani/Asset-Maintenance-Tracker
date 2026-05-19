// public/js/app-database.js

// Initialize the local browser database container
const db = new Dexie("DLP_Asset_Tracker");

// Define a professional, scalable schema structure
// Primary keys are denoted by ++id (auto-incrementing) or specific unique keys
db.version(1).stores({
    schools: 'id, name, code, sub_county, zone, ward',
    devices: '++local_id, id, serial_number, type, assigned_to, status, school_id, sync_status'
});

// Helper function to check live connection state smoothly
function isOnline() {
    return navigator.onLine;
}