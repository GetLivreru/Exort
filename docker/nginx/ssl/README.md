# SSL Certificates

## For Development (Self-signed)
```bash
# Generate self-signed certificate
make ssl-setup
```

## For Production
You need real SSL certificates from:
- Let's Encrypt (free)
- CloudFlare (free)
- Commercial CA

### Let's Encrypt with Certbot:
```bash
# Install certbot
sudo apt install certbot python3-certbot-nginx

# Get certificate
sudo certbot --nginx -d yourdomain.com

# Copy certificates
sudo cp /etc/letsencrypt/live/yourdomain.com/fullchain.pem docker/nginx/ssl/cert.pem
sudo cp /etc/letsencrypt/live/yourdomain.com/privkey.pem docker/nginx/ssl/key.pem
```

### Files needed:
- `cert.pem` - SSL certificate
- `key.pem` - Private key

**Security:** Never commit private keys to git!
