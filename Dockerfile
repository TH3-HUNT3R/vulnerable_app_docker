# ==============================================================================
# INTENTIONALLY VULNERABLE DOCKER CONTAINER
# FOR CONTAINER ESCAPE & PRIVILEGE ESCALATION TRAINING
# ==============================================================================

FROM php:7.4-apache

LABEL security="CRITICAL - MULTIPLE ESCAPE VECTORS ENABLED"
LABEL description="Training container with Docker socket, privileged mode, and dangerous capabilities"

ENV DEBIAN_FRONTEND=noninteractive

# ==============================================================================
# INSTALL SYSTEM PACKAGES + CONTAINER ESCAPE TOOLS
# ==============================================================================
RUN apt-get update && apt-get install -y \
    # Build tools
    build-essential gcc make \
    # Essential utilities
    curl wget git vim nano \
    # Network tools
    netcat-traditional nmap \
    iproute2 net-tools iputils-ping \
    # Container/Kernel tools
    util-linux mount \
    kmod \
    # Process tools
    procps lsof strace \
    # Docker client (for socket exploitation)
    ca-certificates gnupg lsb-release \
    # Database
    sqlite3 libsqlite3-dev \
    # Privilege escalation tools
    sudo \
    && rm -rf /var/lib/apt/lists/*

# ==============================================================================
# INSTALL DOCKER CLIENT (CRITICAL FOR SOCKET ESCAPE)
# ==============================================================================
RUN mkdir -p /etc/apt/keyrings && \
    curl -fsSL https://download.docker.com/linux/debian/gpg | gpg --dearmor -o /etc/apt/keyrings/docker.gpg && \
    echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/debian $(lsb_release -cs) stable" | tee /etc/apt/sources.list.d/docker.list > /dev/null && \
    apt-get update && \
    apt-get install -y docker-ce-cli && \
    rm -rf /var/lib/apt/lists/*

# ==============================================================================
# PHP EXTENSIONS
# ==============================================================================
RUN docker-php-ext-install pdo pdo_sqlite

# ==============================================================================
# VULNERABLE PHP CONFIGURATION
# ==============================================================================
RUN cat > /usr/local/etc/php/conf.d/vulnerable.ini << 'PHPINI'
allow_url_include = On
allow_url_fopen = On
display_errors = On
error_reporting = E_ALL
file_uploads = On
upload_max_filesize = 50M
post_max_size = 50M
max_execution_time = 300
disable_functions =
PHPINI

# ==============================================================================
# APACHE CONFIGURATION
# ==============================================================================
RUN a2enmod rewrite headers

# ==============================================================================
# CREATE WRITABLE DIRECTORIES
# ==============================================================================
RUN mkdir -p /var/www/html/uploads \
             /var/www/html/data \
             /tmp \
             /var/run && \
    chmod -R 777 /var/www/html/uploads \
                 /var/www/html/data \
                 /tmp \
                 /var/run

# ==============================================================================
# PRIVILEGE ESCALATION VECTOR #1: SUDOERS (NO PASSWORD)
# ==============================================================================
RUN echo "www-data ALL=(ALL) NOPASSWD: ALL" >> /etc/sudoers && \
    echo "Defaults !requiretty" >> /etc/sudoers

# ==============================================================================
# PRIVILEGE ESCALATION VECTOR #2: SUID BASH (OPTIONAL)
# ==============================================================================
# Uncomment to add SUID bash for easy root
# RUN cp /bin/bash /tmp/rootbash && chmod +s /tmp/rootbash

# ==============================================================================
# CONTAINER ESCAPE HELPER SCRIPTS
# ==============================================================================
RUN cat > /tmp/check_escape.sh << 'ESCAPE'
#!/bin/bash
echo "=== CONTAINER ESCAPE DETECTION ==="
echo "[+] Checking Docker socket..."
[ -S /var/run/docker.sock ] && echo "    ✓ Docker socket accessible!" || echo "    ✗ No socket"
echo "[+] Checking privileged mode..."
[ -c /dev/sda ] && echo "    ✓ Block devices accessible!" || echo "    ✗ No block devices"
echo "[+] Checking capabilities..."
cat /proc/1/status | grep Cap
echo "[+] Checking mounts..."
mount | grep -E "docker|overlay|/host"
ESCAPE

RUN chmod +x /tmp/check_escape.sh

# ==============================================================================
# WORKDIR & COPY APPLICATION
# ==============================================================================
WORKDIR /var/www/html
COPY src/ /var/www/html/

# ==============================================================================
# SET PERMISSIONS
# ==============================================================================
RUN chown -R www-data:www-data /var/www/html && \
    find /var/www/html -type d -exec chmod 755 {} \; && \
    find /var/www/html -type f -exec chmod 644 {} \;

EXPOSE 80

CMD ["apache2-foreground"]
