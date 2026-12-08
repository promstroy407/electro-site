# shellcheck shell=bash
# Общее для задач deploy/tasks/*.sh. Ход задачи виден снаружи без консоли:
# короткие строки (без секретов!) публикуются на https://es12.ru/storage/server/<задача>.txt.

es12_compose=(docker compose --env-file /opt/es12/.env -f /opt/es12/deploy/compose.yaml)

# Положить stdin в публичную папку сайта: storage/app/public/server/$1.
task_publish() {
    # shellcheck disable=SC2016 # $1 раскрывает sh внутри контейнера
    "${es12_compose[@]}" exec -T app sh -c \
        'mkdir -p storage/app/public/server && cat > "storage/app/public/server/$1"' sh "$1"
}

task_unpublish() {
    "${es12_compose[@]}" exec -T app rm -f "storage/app/public/server/$1"
}

# Строка хода задачи: в журнал и на страницу статуса (последние 30 строк).
task_status() {
    local file="/var/lib/es12/tasks/${TASK_NAME:?}.status"
    echo "$*"
    printf '%s %s\n' "$(date '+%F %T')" "$*" >> "$file"
    tail -n 30 "$file" | task_publish "${TASK_NAME}.txt" || true
}
