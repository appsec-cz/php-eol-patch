#!/bin/sh
# One-off compile check for ext/pdo_dblib (needs FreeTDS, not in the main image).
# Applies the full patch series, configures with --with-pdo-dblib and builds.
set -eu
series="$1"
version="$series.33"
archive="/cache/php-$version.tar.gz"
src="/build/php-$version"

if [ ! -f "$archive" ]; then
    wget -O "$archive" "https://www.php.net/distributions/php-$version.tar.gz" \
        || wget -O "$archive" "https://mirrors.php.net/distributions/php-$version.tar.gz"
fi

apt-get update && apt-get install -y --no-install-recommends freetds-dev \
    && rm -rf /var/lib/apt/lists/*

rm -rf "$src"
mkdir -p /build
tar -xzf "$archive" -C /build

cd "$src"
if [ "$series" = "7.3" ]; then
    libxml_flag="--enable-libxml"
else
    libxml_flag="--with-libxml"
fi
for patch_file in /repo/patches/php-"$series"/*.patch; do
    printf 'Applying %s\n' "${patch_file##*/}"
    patch -f -F 0 -p1 < "$patch_file"
done

./configure \
    --prefix="/build/install-$series" \
    --with-libdir=lib/x86_64-linux-gnu \
    --disable-all \
    --enable-cli \
    --enable-phar \
    --with-openssl \
    --with-sqlite3 \
    --enable-pdo \
    --with-pdo-sqlite \
    --with-pdo-pgsql \
    --with-pdo-mysql \
    --with-mysqli \
    --enable-mbstring \
    "$libxml_flag" \
    --enable-dom \
    --enable-simplexml \
    --enable-xml \
    --enable-xmlreader \
    --enable-xmlwriter \
    --with-xsl \
    --enable-filter \
    --enable-session \
    --with-curl \
    --enable-sockets \
    --with-zip \
    --enable-intl \
    --enable-bcmath \
    --enable-fpm \
    --with-gettext \
    --enable-soap \
    --with-zlib \
    --enable-exif \
    --enable-mysqlnd \
    --enable-gd \
    --with-external-gd \
    --with-bz2 \
    --with-sodium \
    --enable-opcache \
    --with-pdo-dblib=/usr

make -j"$(nproc)" >/build/make.log 2>&1
echo "BUILD OK"
grep -c "dblib" /build/make.log || true
ls -la ext/pdo_dblib/modules/
sapi/cli/php -v
sapi/cli/php -m | grep -i dblib || true
