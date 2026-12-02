#!/usr/bin/env bash
# Выгрузка базы и загруженных файлов сайта в stdout. Общая для ночной копии
# на сервере (deploy/backup.sh) и копии на Яндекс Диск (deploy/rezerv-dump.sh).
# Подключать из корня проекта (/opt/es12).

compose=(docker compose --env-file .env -f deploy/compose.yaml)

# База PostgreSQL, сжатая gzip.
dump_db() {
    "${compose[@]}" exec -T pgsql sh -c 'pg_dump -U "$POSTGRES_USER" "$POSTGRES_DB"' | gzip
}

# Загруженные через админку файлы (фото, видео) — tar.gz папки storage/app/public.
dump_files() {
    "${compose[@]}" exec -T app tar -C /var/www/html/storage/app -czf - public
}
