# Skeleton для МДК.03.02
## Развёртывание на Beget

1. Создайте БД в панели управления Beget
2. Скопируйте данные подключения в `config/db.php`
3. Импортируйте `sql/dump.sql` через phpMyAdmin
4. Загрузите файлы в `public_html` (или корень домена)
5. Установите права: `logs/` и `uploads/` → 755 или 777

## Структура MVC

- Контроллеры: `app/controllers/`
- Модели: `app/models/`
- Шаблоны: `views/`

## Отладка

Ошибки пишутся в `logs/error.log`. На экран ничего не выводится.

## Git

```bash
git init
git add .
git commit -m "Initial commit"
git checkout -b feature/api
# ... работа ...
git commit -m "Add API"
git checkout main
git merge feature/api
