FROM php:8.4-cli

# Cài đặt các thư viện hệ thống cần thiết cho Laravel và Foundry (sử dụng apt-get trên Debian)
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    bash \
    build-essential \
    && rm -rf /var/lib/apt/lists/*

# Cài đặt các PHP extension cần thiết cho Laravel và Blockchain (bcmath)
RUN docker-php-ext-install pdo_mysql bcmath gd zip

# Copy binary cast trực tiếp từ image chính thức của Foundry
COPY --from=ghcr.io/foundry-rs/foundry:latest /usr/local/bin/cast /usr/local/bin/cast

# Cài đặt Composer từ image chính thức
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Thiết lập thư mục làm việc trong container
WORKDIR /var/www

# Sao chép toàn bộ mã nguồn backend vào container
COPY . .

# Cài đặt các dependency của Laravel (bỏ qua dev dependencies để tối ưu dung lượng)
RUN composer install --no-dev --optimize-autoloader

# Phân quyền ghi cho các thư mục storage và cache của Laravel
RUN chmod -R 777 /var/www/storage /var/www/bootstrap/cache

# Cấu hình cổng chạy ứng dụng linh hoạt theo biến môi trường PORT của DigitalOcean
EXPOSE 8080
CMD php artisan serve --host=0.0.0.0 --port=${PORT:-8080}

