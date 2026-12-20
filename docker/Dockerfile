# Test/build environment for the PHP 7.3.33 / 7.4.33 patch series.
# Ubuntu 20.04 (GCC 9, OpenSSL 1.1.1) still compiles PHP 7.3/7.4 reliably;
# Ubuntu 22.04 ships OpenSSL 3.0, which PHP 7.4.33 cannot build against
# (RSA_SSLV23_PADDING was removed in OpenSSL 3.0).
FROM ubuntu:20.04

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && apt-get install -y --no-install-recommends \
      apache2-dev \
      autoconf \
      bison \
      build-essential \
      ca-certificates \
      curl \
      file \
      git \
      libbz2-dev \
      libcurl4-openssl-dev \
      libfreetype6-dev \
      libgd-dev \
      libicu-dev \
      libjpeg-dev \
      libonig-dev \
      libpng-dev \
      libpq-dev \
      libreadline-dev \
      libxslt1-dev \
      default-libmysqlclient-dev \
      libsqlite3-dev \
      libsodium-dev \
      libssl-dev \
      libxml2-dev \
      libzip-dev \
      pkg-config \
      procps \
      re2c \
      unixodbc-dev \
      wget \
      zlib1g-dev \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /work
