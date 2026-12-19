#!/usr/bin/env bash
# Разовая задача (19.12.2026, решение владельца): включить Яндекс Метрику на
# uvlazhnim.ru — счётчик 115206585 (номер не секрет). Код счётчика, цель
# lead и пункт политики в сайте уже есть, их включает YANDEX_METRIKA_ID.
# Пишем переменную в .env и пересобираем сайт, чтобы конфиг подхватился.
# Повторный запуск безопасен. Ход — https://es12.ru/storage/server/0003-uvlazhnim-metrika.txt
set -uo pipefail

# shellcheck source=deploy/task-lib.sh
source /opt/es12/deploy/task-lib.sh

dir=/opt/uvlazhnim
id=115206585
cd "$dir" || { task_status "нет каталога $dir"; exit 1; }

if ! grep -qx "YANDEX_METRIKA_ID=$id" .env; then
    # shellcheck source=/dev/null
    source deploy/env-lib.sh
    set_env YANDEX_METRIKA_ID "$id"
    task_status "YANDEX_METRIKA_ID записан в .env"
fi

out="$(timeout 1800 deploy/update.sh --force 2>&1)"
code=$?
if [ "$code" -ne 0 ] || printf '%s' "$out" | grep -q 'Обновление уже идёт'; then
    task_status "обновление не прошло (код $code), повторю через 5 минут: $(printf '%s' "$out" | tail -n 3 | tr '\n' ' ')"
    exit 1
fi
task_status "сайт пересобран, Метрика включена"
exit 0
