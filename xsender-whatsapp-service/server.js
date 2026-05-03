import express from 'express';
import dotenv from 'dotenv';
import cors from 'cors';
import QRCode from 'qrcode';
import fs from 'fs';

import makeWASocket, {
    useMultiFileAuthState,
    fetchLatestBaileysVersion,
    DisconnectReason
} from '@whiskeysockets/baileys';

dotenv.config();

const app = express();
app.use(express.json());

app.use(cors());

app.use((req, res, next) => {
    console.log(`📩 ${req.method} ${req.url}`);
    next();
});

const PORT = process.env.PORT || 3001;

// session store
const sessions = new Map();
const SESSIONS_DIR = process.env.SESSIONS_DIR || './storage/sessions';

// ensure directory exists
if (!fs.existsSync(SESSIONS_DIR)) {
    fs.mkdirSync(SESSIONS_DIR, { recursive: true });
}

/*
|--------------------------------------------------------------------------
| HEALTH
|--------------------------------------------------------------------------
*/
app.get('/health', (req, res) => {
    res.json({ success: true });
});

/*
|--------------------------------------------------------------------------
| CREATE SESSION
|--------------------------------------------------------------------------
*/
app.post('/sessions/create', async (req, res) => {
    try {
       const sessionIdRaw = req.body.id;

        if (!sessionIdRaw) {
            return res.status(400).json({
                success: false,
                message: 'Session ID required'
            });
        }

        // sanitize ID (IMPORTANT)
        const sessionId = sessionIdRaw
            .toLowerCase()
            .replace(/[^a-z0-9]/g, '_');


        if (!sessionId) {
            return res.status(400).json({
                success: false,
                message: 'Session ID required'
            });
        }

        const sessionPath = `${SESSIONS_DIR}/${sessionId}`;

        const { state, saveCreds } = await useMultiFileAuthState(sessionPath);
        const { version } = await fetchLatestBaileysVersion();

        const sock = makeWASocket({
            version,
            auth: state,
            printQRInTerminal: false,

            keepAliveIntervalMs: 5000,
            connectTimeoutMs: 20000,
            defaultQueryTimeoutMs: 20000,

            browser: ['Ubuntu', 'Chrome', '120.0.0'],
            syncFullHistory: false,
            markOnlineOnConnect: false
        });

        sessions.set(sessionId, sock);
        sock.ev.on('creds.update', saveCreds);

        let responseSent = false;

        sock.ev.on('connection.update', async (update) => {
            const { connection, qr, lastDisconnect } = update;

            // SEND QR
            if (qr && !responseSent && !res.headersSent) {
                responseSent = true;

                try {
                    const qrImage = await QRCode.toDataURL(qr);

                    return res.json({
                        success: true,
                        message: 'QR Generated',
                        data: { qr: qrImage }
                    });
                } catch (err) {
                    console.error('QR error:', err);
                }
            }

            // CONNECTED
            if (connection === 'open') {
                console.log(`✅ Connected: ${sessionId}`);
            }

            // DISCONNECTED
           if (connection === 'close') {
                const reason = lastDisconnect?.error?.output?.statusCode;

                console.log(`❌ Disconnected: ${sessionId}`, reason);

                sessions.delete(sessionId);

                if (reason !== DisconnectReason.loggedOut) {
                    console.log('🔄 Reconnecting...');

                    setTimeout(() => {
                        fetch(`http://localhost:${PORT}/sessions/create`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ id: sessionId })
                        }).catch(() => {});
                    }, 5000);
                }
            }
                    });

        // TIMEOUT
        setTimeout(() => {
            if (!responseSent) {
                responseSent = true;

                return res.status(500).json({
                    success: false,
                    message: 'QR timeout'
                });
            }
        }, 20000);

    } catch (err) {
        console.error(err);

        return res.status(500).json({
            success: false,
            message: 'Session creation failed'
        });
    }
});

/*
|--------------------------------------------------------------------------
| STATUS
|--------------------------------------------------------------------------
*/
app.get('/sessions/status/:id', (req, res) => {
    const id = req.params.id;

    return res.json({
        success: true,
        data: {
            isSession: sessions.has(id)
        }
    });
});

/*
|--------------------------------------------------------------------------
| DELETE
|--------------------------------------------------------------------------
*/
app.delete('/sessions/delete/:id', (req, res) => {
    const id = req.params.id;

    if (sessions.has(id)) {
        sessions.get(id).end();
        sessions.delete(id);
    }

    return res.json({
        success: true
    });
});

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
app.get('/', (req, res) => {
    res.send('WhatsApp Node Service Running');
});

/*
|--------------------------------------------------------------------------
| START
|--------------------------------------------------------------------------
*/
app.listen(PORT, '0.0.0.0', () => {
    console.log(`🚀 Server running on port ${PORT}`);
});