FROM mcr.microsoft.com/devcontainers/php:8.3

# Install MySQL client CLI and PHP MySQL extensions (Laravel pdo_mysql + mysqli)
RUN apt-get update \
    && export DEBIAN_FRONTEND=noninteractive \
    && apt-get install -y --no-install-recommends default-mysql-client \
    && docker-php-ext-install pdo_mysql mysqli \
    && rm -rf /var/lib/apt/lists/*
