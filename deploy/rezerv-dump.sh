#!/usr/bin/env bash
# Копия сайта для резерва на Яндекс Диске (репозиторий promstroy407/rezerv,
# /opt/rezerv/run.sh находит этот файл сам). Кладёт в папку $1 базу, .env
# и загруженные файлы; шифрует и отправляет уже программа резерва.
set -euo pipefail

out="${1:?Укажите папку для копии}"
cd "$(dirname "$0")/.."
# shellcheck source=deploy/dump-lib.sh
source deploy/dump-lib.sh

dump_db > "$out/db.sql.gz"
dump_files > "$out/files.tar.gz"
cp .env "$out/env"
