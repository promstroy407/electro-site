#!/usr/bin/env bash
# Разовая задача (22.12.2026, разрешение владельца «да разрешаю»): кнопка
# «Написать в MAX» на es12.ru и uvlazhnim.ru. Бот компании прошёл проверку;
# ссылка на него публичная, не секрет. Кнопку включает SITE_MAX_CHAT.
# es12: задача идёт внутри его обновления (блокировка занята), поэтому
# не update.sh, а пересоздание app и queue — они перечитают .env при старте.
# uvlazhnim: своё обновление со своей блокировкой — update.sh --force.
# Повторный запуск безопасен. Ход — https://es12.ru/storage/server/0004-max-chat.txt
set -uo pipefail

# shellcheck source=deploy/task-lib.sh
source /opt/es12/deploy/task-lib.sh

link=https://max.ru/id121511295425_bot

# shellcheck source=/dev/null
(cd /opt/es12 && source deploy/env-lib.sh && set_env SITE_MAX_CHAT "$link") \
    || { task_status "es12: не удалось записать SITE_MAX_CHAT"; exit 1; }
if ! "${es12_compose[@]}" up -d --no-deps --force-recreate app queue >/dev/null 2>&1; then
    task_status "es12: не удалось перезапустить app и queue, повторю через 5 минут"
    exit 1
fi
task_status "es12: SITE_MAX_CHAT записан, app и queue перезапущены"

cd /opt/uvlazhnim || { task_status "нет каталога /opt/uvlazhnim"; exit 1; }
# shellcheck source=/dev/null
(source deploy/env-lib.sh && set_env SITE_MAX_CHAT "$link") \
    || { task_status "uvlazhnim: не удалось записать SITE_MAX_CHAT"; exit 1; }
out="$(timeout 1800 deploy/update.sh --force 2>&1)"
code=$?
if [ "$code" -ne 0 ] || printf '%s' "$out" | grep -q 'Обновление уже идёт'; then
    task_status "uvlazhnim: обновление не прошло (код $code), повторю через 5 минут: $(printf '%s' "$out" | tail -n 3 | tr '\n' ' ')"
    exit 1
fi
task_status "готово: кнопка «Написать в MAX» включена на обоих сайтах"
exit 0
