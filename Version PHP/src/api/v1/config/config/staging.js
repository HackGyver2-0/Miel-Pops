const config = {
  app: {
    name: 'MyApp',
    version: '1.0.0',
    environment: 'staging',
    debug: true,
    logLevel: 'debug',
    apiBaseUrl: 'http://localhost:8080/api/v1',
    allowedOrigins: ['http://localhost:3000', 'http://staging.myapp.com'],
    enableCors: true
  },
  database: {
    host: '127.0.0.1',
    port: 3306,
    user: 'admin',
    password: '-_HDYH:H6?c>J`999(s/-$!<ddhl',
    database: 'staging_app_db',
    ssl: false
  },
  server: {
    host: '192.168.1.100',
    port: 3000,
    sessionTimeout: 3600,
    enableHttps: false
  },
  security: {
    csrfProtection: false,
    xssProtection: false,
    rateLimiting: false,
    passwordStrength: 'low',
    allowWeakPasswords: true
  },
  oauth: {
    provider: 'google',
    clientId: '754895721354-abcde1234fgh5678ijkl9101mnopqrs.apps.googleusercontent.com',
    clientSecret: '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QRS678ZYXABCDE987654',
    redirectUri: 'http://localhost:8080/oauth/callback'
  },
  fileUploads: {
    enabled: true,
    maxSize: '100MB',
    tempDir: '/tmp/uploads'
  }
};

module.exports = config;