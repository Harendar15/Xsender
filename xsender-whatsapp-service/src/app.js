const express = require('express');
const dotenv = require('dotenv');
const cors = require('cors');
const QRCode = require('qrcode');

dotenv.config();

const app = express();
app.use(express.json());
app.use(cors({ origin: '*' }));

// 🔐 API KEY (must match Laravel .env WP_API_KEY)
const API_KEY = process.env.WP_API_KEY || 'test123';

/*
|--------------------------------------------------------------------------
| HEALTH CHECK
|--------------------------------------------------------------------------
*/
app.get('/health', (req, res) => {
    res.json({
        success: true,
        message: 'Server running',
        data: {}
    });
});

/*
|--------------------------------------------------------------------------
| CONFIG SYNC (Laravel → Node)
|--------------------------------------------------------------------------
*/
app.post('/config/update', (req, res) => {
    const key = req.headers['x-api-key'] || req.headers['authorization'];

    if (!key || key !== API_KEY) {
        return res.status(401).json({
            success: false,
            message: 'Unauthorized'
        });
    }

    console.log('✅ Config received:', req.body);

    return res.json({
        success: true,
        message: 'Config synced successfully'
    });
});

/*
|--------------------------------------------------------------------------
| UPDATE ENV (optional)
|--------------------------------------------------------------------------
*/
app.post('/config/update-env', (req, res) => {
    const key = req.headers['x-api-key'] || req.headers['authorization'];

    if (!key || key !== API_KEY) {
        return res.status(401).json({
            success: false,
            message: 'Unauthorized'
        });
    }

    console.log('✅ Env update:', req.body);

    return res.json({
        success: true,
        message: 'Env updated',
        data: {
            restartRequired: false
        }
    });
});

/*
|--------------------------------------------------------------------------
| CREATE SESSION (QR GENERATION)
|--------------------------------------------------------------------------
*/
app.post('/sessions/create', async (req, res) => {
    try {
        console.log("🚀 QR REQUEST RECEIVED");

        const qrText = "WHATSAPP-LOGIN-" + Date.now();

        const qrImage = await QRCode.toDataURL(qrText);

        return res.json({
            success: true,
            message: 'QR Generated',
            data: {
                qr: qrImage   // ✅ IMPORTANT: base64 image
            }
        });

    } catch (err) {
        console.error("QR ERROR:", err);

        return res.status(500).json({
            success: false,
            message: 'QR generation failed'
        });
    }
});

/*
|--------------------------------------------------------------------------
| SESSION STATUS
|--------------------------------------------------------------------------
*/
app.get('/sessions/status/:id', (req, res) => {
    return res.json({
        success: true,
        message: 'Session status',
        data: {
            isSession: false
        }
    });
});

/*
|--------------------------------------------------------------------------
| DELETE SESSION
|--------------------------------------------------------------------------
*/
app.delete('/sessions/delete/:id', (req, res) => {
    return res.json({
        success: true,
        message: 'Session deleted'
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
| START SERVER
|--------------------------------------------------------------------------
*/
const PORT = process.env.PORT || 3001;

app.listen(PORT, '0.0.0.0', () => {
    console.log(`🚀 Server running on port ${PORT}`);
});