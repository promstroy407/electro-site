#!/usr/bin/env bash
# Разовая задача: поставить сайт uvlazhnim.ru (promstroy407/uvlazhnenie-site)
# на этот сервер рядом с es12, не задевая его. Решение владельца 08.12.2026:
# всё делает сервер сам, без консоли; бот Telegram, почта SMTP и данные
# компании — те же, что у es12. Повторный запуск безопасен: каждый шаг
# сначала проверяет, сделан ли он. Ход — https://es12.ru/storage/server/0001-uvlazhnim.txt
set -euo pipefail

# shellcheck source=deploy/task-lib.sh
source /opt/es12/deploy/task-lib.sh

dir=/opt/uvlazhnim
key=/root/.ssh/uvlazhnim_deploy
repo=ssh://git@ssh.github.com:443/promstroy407/uvlazhnenie-site.git
ssh_cmd="ssh -i $key -o IdentitiesOnly=yes -o StrictHostKeyChecking=accept-new"
admin_email=elektrostroymariyel@yandex.ru
uv_compose=(docker compose --env-file "$dir/.env" -f "$dir/deploy/compose.yaml")

# 1. Ключ только для чтения репозитория. Открытую половину публикуем —
# она не секрет: её добавляют в GitHub → Settings → Deploy keys.
if [ ! -f "$key" ]; then
    mkdir -p /root/.ssh
    chmod 700 /root/.ssh
    ssh-keygen -q -t ed25519 -N '' -C 'uvlazhnim-deploy@es12' -f "$key"
    task_status "ключ создан"
fi
task_publish uvlazhnim-deploy.pub < "$key.pub"

# 2. Ключ добавлен в GitHub? Нет — ждём, повторим через 5 минут.
if ! GIT_SSH_COMMAND="$ssh_cmd" git ls-remote "$repo" main > /dev/null 2>&1; then
    task_status "ждём ключ в GitHub (Deploy keys репозитория uvlazhnenie-site)"
    exit 1
fi

# 3. Код.
if [ ! -d "$dir/.git" ]; then
    GIT_SSH_COMMAND="$ssh_cmd" git clone -q --branch main "$repo" "$dir"
    git -C "$dir" config core.sshCommand "$ssh_cmd"
    task_status "код скачан"
fi
cd "$dir"

# 4. .env: случайные секреты — make-env.sh, остальное — копия строк из es12.
if [ ! -f .env ]; then
    acme="$(sed -n 's/^ACME_EMAIL=//p' /opt/es12/.env | tail -n 1)"
    SITE_DOMAIN=uvlazhnim.ru ACME_EMAIL="$acme" deploy/make-env.sh > /dev/null
    # shellcheck source=/dev/null
    source deploy/env-lib.sh
    # За Caddy сайта es12: свой работает по http, порты только на 127.0.0.1.
    set_env SITE_SCHEME http
    set_env WEB_BIND 127.0.0.1
    set_env WEB_HTTP_PORT 8480
    set_env WEB_HTTPS_PORT 8443
    # Те же контакты, реквизиты, бот (с пересыльщиком) и почта, что у es12.
    for name in SITE_PHONE SITE_EMAIL SITE_TELEGRAM SITE_ADDRESS SITE_NOTIFY_EMAIL \
        SITE_LEGAL_NAME SITE_INN SITE_OGRNIP BACKUP_MAIL_TO \
        TELEGRAM_BOT_TOKEN TELEGRAM_API_URL; do
        line="$(grep -m1 "^${name}=" /opt/es12/.env || true)"
        [ -n "$line" ] || continue
        grep -v "^${name}=" .env > .env.tmp || true
        printf '%s\n' "$line" >> .env.tmp
        cat .env.tmp > .env
    done
    grep -v '^MAIL_' .env > .env.tmp || true
    grep '^MAIL_' /opt/es12/.env >> .env.tmp || true
    cat .env.tmp > .env
    rm -f .env.tmp
    task_status ".env готов"
fi

# 5. Установка: таймеры и первая сборка (5–10 минут). Сеть es12-edge уже
# создал compose сайта es12.
if [ ! -f .deployed-sha ]; then
    task_status "сборка и запуск"
    deploy/install.sh > /dev/null
    task_status "сайт запущен в контейнерах"
fi

# 6. Администратор. Пароль, который печатает команда, никуда не пишем:
# владелец задаёт свой через «Забыли пароль?» на входе в админку.
# shellcheck disable=SC2016 # переменные раскрывает sh внутри контейнера
has_admin="$("${uv_compose[@]}" exec -T pgsql sh -c \
    'psql -tA -U "$POSTGRES_USER" "$POSTGRES_DB" -c "select count(*) from users where email = '\''$1'\''"' \
    sh "$admin_email")"
if [ "$has_admin" != "1" ]; then
    "${uv_compose[@]}" exec -T app php artisan admin:create "$admin_email" > /dev/null
    task_status "администратор создан"
fi

# 7. Caddy сайта es12 начинает отдавать uvlazhnim.ru (перезапуск — секунды).
cd /opt/es12
# shellcheck source=deploy/env-lib.sh
source deploy/env-lib.sh
if [ "$(env_value CADDY_SITES)" != "uvlazhnim" ]; then
    set_env CADDY_SITES uvlazhnim
    "${es12_compose[@]}" up -d web > /dev/null
    task_status "es12 отдаёт uvlazhnim.ru"
fi

# 8. Проверка снаружи через наш Caddy: сертификат мог ещё не выдаться.
for _ in $(seq 1 30); do
    code="$(curl -s -o /dev/null -w '%{http_code}' --resolve uvlazhnim.ru:443:127.0.0.1 https://uvlazhnim.ru/up || true)"
    if [ "$code" = "200" ]; then
        task_unpublish uvlazhnim-deploy.pub
        task_status "готово: https://uvlazhnim.ru отвечает"
        exit 0
    fi
    sleep 5
done
task_status "uvlazhnim.ru пока не отвечает (код $code), повторю"
exit 1
