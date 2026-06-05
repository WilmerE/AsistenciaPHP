// reader.js - Node prototype for ACR1252U using nfc-pcsc
const { NFC } = require('nfc-pcsc');
const axios = require('axios');
const nfc = new NFC();

// Configure: change these values or create a small env wrapper
// Default posts to front controller using ?url= so it works with the built-in PHP router
const SERVER_URL = process.env.ASISTENCIA_SERVER || 'http://localhost:8000/?url=attendance/scan';
const API_KEY = process.env.ASISTENCIA_API_KEY || 'change-me-please';
const READER_ID = process.env.ASISTENCIA_READER_ID || 'node-acr1252u-1';

nfc.on('reader', reader => {
    console.log(`${reader.reader.name}  device attached`);

    reader.on('card', async card => {
        try {
            // card.uid contains the UID in hex
            const uid = card.uid;
            console.log(`Card detected, UID: ${uid}`);
            const resp = await axios.post(SERVER_URL, {
                uid: uid,
                reader_id: READER_ID,
                api_key: API_KEY
            }, { timeout: 3000 });
            // Pretty-print server response (truncated if large)
            if (resp && resp.data) {
                let out = typeof resp.data === 'string' ? resp.data : JSON.stringify(resp.data);
                if (out.length > 1000) out = out.slice(0, 1000) + '...(truncated)';
                console.log('Server response:', out);
            } else {
                console.log('Server responded, no body');
            }
        } catch (err) {
            // Handle reader library errors separately from network errors
            if (err && err.message && err.message.indexOf && err.message.indexOf('AID was not set') !== -1) {
                console.warn('Reader warning:', err.message);
                return;
            }
            console.error('Send failed or processing error', err.message || err);
        }
    });

    reader.on('error', err => {
        console.error(`Reader error`, err);
    });

    reader.on('end', () => {
        console.log(`${reader.reader.name}  device removed`);
    });
});

nfc.on('error', err => {
    console.error('NFC error', err);
});
