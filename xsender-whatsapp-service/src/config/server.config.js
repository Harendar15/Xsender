import dotenv from 'dotenv';
dotenv.config();

export default {
  env: process.env.NODE_ENV || 'production',

  host: '0.0.0.0',

  // ✅ IMPORTANT (use cPanel PORT)
  port: parseInt(process.env.PORT || process.env.SERVER_PORT || '3001', 10),

  rateLimit: {
    windowMs: parseInt(process.env.RATE_LIMIT_WINDOW || '60000', 10),
    maxRequests: parseInt(process.env.RATE_LIMIT_MAX_REQUESTS || '100', 10),
  },

  logging: {
    level: process.env.LOG_LEVEL || 'info',
    pretty: process.env.LOG_PRETTY === 'true',
  },
};