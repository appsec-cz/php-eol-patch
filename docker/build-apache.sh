#!/bin/sh
# Build only the Apache 2.4 handler against the patched tree (compile check
# for sapi/apache2handler patches such as 0248).
set -eu
series="$1"
version="$series.33"
archive="/cache/php-$version.tar.gz"
src="/build/php-$version"
if [ ! -f "$archive" ]; then
    wget -O "$archive" "https://www.php.net/distributions/php-$version.tar.gz" \
        || wget -O "$archive" "https://mirrors.php.net/distributions/php-$version.tar.gz"
fi
rm -rf "$src"
mkdir -p /build
tar -xzf "$archive" -C /build
cd "$src"
for patch_file in /repo/patches/php-"$series"/*.patch; do
    printf 'Applying %s\n' "${patch_file##*/}"
    patch -f -F 0 -p1 < "$patch_file"
done
./configure --prefix="/build/install-$series-apache" --disable-all --enable-cli --with-apxs2
make -j"$(nproc)" >/build/apache-make.log 2>&1
test -f libs/libphp7.so && echo "APACHE SAPI BUILD OK"
