#!/usr/bin/env bash
# Ежедневная копия базы и загруженных фото (es12-backup.timer).
# Хранится 14 дней в /var/backups/es12 на этом же сервере — это защита
# от ошибки в данных, но не от потери сервера. Наружу (Яндекс Диск, каждую
# ночь) копию отправляет программа резерва — см. deploy/rezerv-dump.sh.
set -euo pipefail

cd "$(dirname "$0")/.."

# shellcheck source=deploy/dump-lib.sh
source deploy/dump-lib.sh

dir=/var/backups/es12
stamp="$(date +%F)"

mkdir -p "$dir"
chmod 700 "$dir"

dump_db > "$dir/db-$stamp.sql.gz"
dump_files > "$dir/files-$stamp.tar.gz"

find "$dir" -name '*.gz' -mtime +14 -delete
echo "Копия готова: $dir/db-$stamp.sql.gz, $dir/files-$stamp.tar.gz"
