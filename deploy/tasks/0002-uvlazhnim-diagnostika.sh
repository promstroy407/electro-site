#!/usr/bin/env bash
# Разовая задача (08.12.2026): uvlazhnim.ru перестал забирать новые коммиты
# после 20:23. Публикуем, что видит сервер (журнал обновления, место на
# диске, версии), и запускаем обновление принудительно. Секретов в этих
# выводах нет: журнал update.sh — это git и docker build.
# Результат — https://es12.ru/storage/server/0002-uvlazhnim-diagnostika.txt
set -uo pipefail

# shellcheck source=deploy/task-lib.sh
source /opt/es12/deploy/task-lib.sh

report="/var/lib/es12/tasks/${TASK_NAME:?}.report"
dir=/opt/uvlazhnim

{
    echo "== $(date '+%F %T')"
    echo "== место на диске"
    df -h / /var/lib/docker 2>&1
    echo "== таймер и служба"
    systemctl list-timers uvlazhnim-update.timer --no-pager 2>&1
    systemctl status uvlazhnim-update.service --no-pager 2>&1 | head -n 15
    echo "== блокировка"
    ls -l /var/lock/uvlazhnim-update.lock 2>&1
    pgrep -af 'uvlazhnim/deploy/update.sh|docker compose' 2>&1 | grep -v pgrep
    echo "== версии"
    echo "HEAD: $(git -C "$dir" log -1 --format='%h %ci %s' 2>&1)"
    echo "выкачено: $(cat "$dir/.deployed-sha" 2>&1)"
    echo "== журнал обновления (последние 60 строк)"
    journalctl -u uvlazhnim-update -n 60 --no-pager 2>&1
} > "$report" 2>&1
task_publish "${TASK_NAME}.txt" < "$report"

# Зависшее обновление (дольше 15 минут) держит блокировку, и все
# следующие запуски тихо выходят «Обновление уже идёт». Такое — снимаем.
if ! flock -n /var/lock/uvlazhnim-update.lock true; then
    for pid in $(pgrep -f "$dir/deploy/update.sh"); do
        age="$(ps -o etimes= -p "$pid" | tr -d ' ')"
        if [ "${age:-0}" -gt 900 ]; then
            echo "== снимаю зависшее обновление: pid $pid, идёт $((age / 60)) мин" >> "$report"
            pkill -TERM -P "$pid" 2>/dev/null
            kill -TERM "$pid" 2>/dev/null
        fi
    done
    sleep 10
fi

{
    echo
    echo "== $(date '+%F %T') запускаю deploy/update.sh --force"
    timeout 1800 "$dir/deploy/update.sh" --force 2>&1 | tail -n 40
    echo "код выхода: ${PIPESTATUS[0]}"
    echo "HEAD после: $(git -C "$dir" log -1 --format='%h %s' 2>&1)"
    echo "выкачено: $(cat "$dir/.deployed-sha" 2>&1)"
} >> "$report" 2>&1
task_publish "${TASK_NAME}.txt" < "$report"
exit 0
