FROM php:5.6-apache

ENV DEBIAN_FRONTEND=noninteractive

# Fix Debian Stretch repositories
RUN echo "deb [trusted=yes] http://archive.debian.org/debian/ stretch main contrib non-free" > /etc/apt/sources.list && \
    echo "deb [trusted=yes] http://archive.debian.org/debian-security stretch/updates main" >> /etc/apt/sources.list && \
    echo 'Acquire::Check-Valid-Until "false";' > /etc/apt/apt.conf.d/99no-check-valid-until

# Install ALL dependencies (PHP, MySQL, Memcached, etc.)
RUN apt-get update && apt-get install -y \
    # PHP extension dependencies
    libmemcached-dev \
    libmemcached11 \
    zlib1g-dev \
    libxml2-dev \
    gettext \
    libgettextpo-dev \
    # MySQL Server
    mysql-server \
    mysql-client \
    # Memcached Server
    memcached \
    # Utilities
    git \
    wget \
    supervisor \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install mysqli pdo pdo_mysql mbstring soap gettext

# Install memcached PHP extension
RUN pecl install memcached-2.2.0 && \
    docker-php-ext-enable memcached

# Enable Apache modules
RUN a2enmod rewrite

# Configure MySQL to allow connections
RUN mkdir -p /var/run/mysqld && \
    chown -R mysql:mysql /var/run/mysqld && \
    sed -i 's/bind-address.*/bind-address = 0.0.0.0/' /etc/mysql/mysql.conf.d/mysqld.cnf || true

# Create supervisor configuration to run multiple services
RUN mkdir -p /var/log/supervisor
COPY supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Initialize MySQL and create database/user
RUN service mysql start && \
    mysql -e "CREATE DATABASE IF NOT EXISTS app_database;" && \
    mysql -e "CREATE USER IF NOT EXISTS 'app_user'@'%' IDENTIFIED BY 'app_password';" && \
    mysql -e "GRANT ALL PRIVILEGES ON app_database.* TO 'app_user'@'%';" && \
    mysql -e "FLUSH PRIVILEGES;" && \
    service mysql stop

# Create test file
RUN echo "<?php phpinfo(); ?>" > /var/www/html/info.php

EXPOSE 80

# Use supervisor to run Apache, MySQL, and Memcached together
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]