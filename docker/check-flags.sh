#!/bin/sh
set -e
tar -xzf /cache/php-7.4.33.tar.gz -C /tmp
cd /tmp/php-7.4.33
./configure --help 2>/dev/null | grep -iE 'gd|bz2|sodium|mysqlnd|opcache|xsl|zip|iconv|gettext'
