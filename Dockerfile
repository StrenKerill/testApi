FROM php:8.4-cli-alpine

# Install dependencies
RUN apk add --no-cache \
    libzip-dev \
    linux-headers \
    $PHPIZE_DEPS

# Install Xdebug
RUN pecl install xdebug && \
    docker-php-ext-enable xdebug

# Set working directory
WORKDIR /var/www/html

# Default command
CMD ["php", "-v"] 