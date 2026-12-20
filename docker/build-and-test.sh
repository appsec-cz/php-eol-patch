#!/bin/sh
# Build PHP <series>.33 with the full patch series and run selected PHPTs.
#
#   build-and-test.sh 7.4 [phpt ...]
#   build-and-test.sh 7.3 ext/date/tests/gh26032.phpt
#
# The repository must be mounted at /repo and a source cache volume at
# /cache. With no PHPT arguments only the build is performed.
set -eu

series="$1"
shift || true
version="$series.33"
archive="/cache/php-$version.tar.gz"
src="/build/php-$version"

if [ ! -f "$archive" ]; then
    echo "Downloading $archive ..."
    wget -O "$archive" "https://www.php.net/distributions/php-$version.tar.gz" \
        || wget -O "$archive" "https://mirrors.php.net/distributions/php-$version.tar.gz"
fi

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
    --enable-tokenizer

make -j"$(nproc)" >/build/make.log 2>&1
make install >/build/install.log 2>&1

sapi/cli/php -v

if [ "$#" -gt 0 ]; then
    cp -R "/repo/tests/php-$series/." .
    TEST_PHP_EXECUTABLE="$PWD/sapi/cli/php" TEST_FPM_RUN_AS_ROOT=1 \
        sapi/cli/php run-tests.php -q "$@"
fi
