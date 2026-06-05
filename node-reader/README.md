# Asistencia NFC Reader (Node prototype)

Requirements:
- Node.js 14+
- ACR1252U (PC/SC) reader and drivers installed on the host (Windows / macOS)

Install:

```sh
npm install
```

Run:

```sh
ASISTENCIA_SERVER=http://your-server/attendance/scan ASISTENCIA_API_KEY=change-me-please node reader.js
```

Packaging to Windows executable (optional):
- Install `pkg` globally: `npm i -g pkg`
- Build: `pkg . --targets node18-win-x64 --output asistencia-reader.exe`

Notes:
- This prototype sends the UID read from the card to the server; security is via the shared API key. For production consider signed tokens or per-card secrets.
