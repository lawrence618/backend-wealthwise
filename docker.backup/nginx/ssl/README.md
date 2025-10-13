# SSL Certificates

This directory should contain SSL certificates for production deployment.

## Required Files

- `cert.pem` - SSL certificate file
- `key.pem` - SSL private key file

## Generating Self-Signed Certificates (Development)

For development purposes, you can generate self-signed certificates:

```bash
# Generate private key
openssl genrsa -out key.pem 2048

# Generate certificate
openssl req -new -x509 -key key.pem -out cert.pem -days 365 -subj "/C=US/ST=State/L=City/O=Organization/CN=localhost"
```

## Production Certificates

For production, use certificates from a trusted Certificate Authority (CA) like Let's Encrypt, DigiCert, or similar.

## Security Notes

- Never commit real SSL certificates to version control
- Use environment variables for certificate paths in production
- Regularly rotate certificates before expiration
- Use strong key sizes (2048 bits minimum, 4096 bits recommended)




