#!/bin/bash

# Database backup script for production
# This script creates daily backups of the MySQL database

set -e

# Configuration
DB_HOST=${DB_HOST:-mysql}
DB_NAME=${DB_DATABASE:-wealthwise}
DB_USER=${DB_USERNAME:-wealthwise}
DB_PASS=${DB_PASSWORD}
BACKUP_DIR="/backups"
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_FILE="${BACKUP_DIR}/${DB_NAME}_${DATE}.sql"
RETENTION_DAYS=30

# Create backup directory if it doesn't exist
mkdir -p ${BACKUP_DIR}

# Create database backup
echo "Creating backup for database: ${DB_NAME}"
mysqldump -h ${DB_HOST} -u ${DB_USER} -p${DB_PASS} \
    --single-transaction \
    --routines \
    --triggers \
    --events \
    --hex-blob \
    --opt \
    ${DB_NAME} > ${BACKUP_FILE}

# Compress backup
gzip ${BACKUP_FILE}
BACKUP_FILE="${BACKUP_FILE}.gz"

echo "Backup created: ${BACKUP_FILE}"

# Remove old backups (older than retention period)
echo "Cleaning up old backups (older than ${RETENTION_DAYS} days)"
find ${BACKUP_DIR} -name "${DB_NAME}_*.sql.gz" -type f -mtime +${RETENTION_DAYS} -delete

echo "Backup process completed successfully"




