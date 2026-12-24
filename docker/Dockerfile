FROM ubuntu:26.04

ARG APP_DIR=/var/www/html/books-symfony

ARG POSTGRES_VERSION=18

ENV POSTGRES_VERSION=$POSTGRES_VERSION

SHELL ["/bin/bash", "-c"]

RUN apt update \
    && apt full-upgrade -y \
    && apt install -y --no-install-recommends \
        ca-certificates curl unzip postfix postgresql php php-{dom,xml,curl,pgsql,pdo,intl,xdebug,zip,mbstring} \
    && curl -1sLf 'https://dl.cloudsmith.io/public/symfony/stable/setup.deb.sh' | bash \
    && apt update \
    && apt install -y symfony-cli \
    && apt autoremove -y \
    && apt autoclean -y \
    && rm -rf /var/lib/apt/lists/*

RUN mkdir -p $APP_DIR

COPY config/postgresql/* /etc/postgresql/$POSTGRES_VERSION/main/

COPY config/postfix/main.cf /etc/postfix/

RUN chmod 0644 \
    /etc/postfix/main.cf \
    /etc/postgresql/$POSTGRES_VERSION/main/postgresql.conf \
    /etc/postgresql/$POSTGRES_VERSION/main/pg_hba.conf

WORKDIR /tmp

COPY scripts/composer-install.sh .

RUN bash ./composer-install.sh \
    && mv ./composer.phar /usr/local/bin/composer \
    && rm -f ./composer-install.sh

WORKDIR $APP_DIR

VOLUME $APP_DIR

EXPOSE 8000

EXPOSE 5432

CMD /etc/init.d/postfix start \
    ; pg_ctlcluster $POSTGRES_VERSION main start \
    ; symfony server:start --listen-ip=0.0.0.0