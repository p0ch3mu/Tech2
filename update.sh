#!/bin/bash
set -euo pipefail
src=$(cd "$(dirname "$0")" && pwd)
dst=/opt/svt-web-v2
if [ "$(id -u)" != 0 ]; then echo 'Запустите от root'; exit 1; fi
if [ ! -f "$dst/config.php" ] || [ ! -f "$dst/public/index.php" ]; then echo 'Не найдена установленная версия 2.x'; exit 1; fi
for f in common.php public/index.php; do php -l "$src/$f"; done
backup="/opt/svt-web-v2-code-backup-$(date +%Y%m%d-%H%M%S)"
mkdir -m 700 "$backup"
for f in common.php public/index.php public/move.js public/style.css; do
 mkdir -p "$backup/$(dirname "$f")"
 cp -a "$dst/$f" "$backup/$f"
done
for f in common.php public/index.php public/move.js public/style.css; do
 cp "$src/$f" "$dst/$f"
done
echo "Обновлено. Резервная копия кода: $backup"
echo 'База данных и config.php не изменены. Обновите страницу Ctrl+F5.'
