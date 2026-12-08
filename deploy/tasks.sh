# shellcheck shell=bash
# Разовые задачи для сервера: deploy/tasks/NNNN-имя.sh. update.sh запускает
# невыполненные после каждой проверки обновлений (раз в 5 минут). Задача
# выполнена, если вышла с кодом 0, — тогда отметка в /var/lib/es12/tasks и
# больше не запускается; иначе повторится через 5 минут. Поэтому задачи
# пишем так, чтобы повторный запуск был безопасен. Сбой задачи сайт es12
# не трогает. Журнал — /var/lib/es12/tasks/<имя>.log.

tasks_state=/var/lib/es12/tasks

run_tasks() {
    local task name
    mkdir -p "$tasks_state"
    chmod 700 "$tasks_state"
    for task in deploy/tasks/[0-9]*.sh; do
        [ -e "$task" ] || continue
        name="$(basename "$task" .sh)"
        [ -f "$tasks_state/$name.done" ] && continue
        echo "==> Задача $name"
        if TASK_NAME="$name" bash "$task" >> "$tasks_state/$name.log" 2>&1; then
            touch "$tasks_state/$name.done"
            echo "==> Задача $name выполнена"
        else
            echo "[внимание] Задача $name не закончена, повторю через 5 минут: $tasks_state/$name.log" >&2
        fi
    done
}
