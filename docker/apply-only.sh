#!/bin/sh
# Apply the whole patch series to a clean extract and stop (no configure/make).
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
echo "ALL PATCHES APPLIED OK for $series"
