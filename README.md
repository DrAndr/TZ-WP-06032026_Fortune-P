# Doctors Plugin — Demo Project

Демонстрационный WordPress-проект с кастомным типом записей **Doctors**, таксономиями, фильтрацией, шаблонами и генерацией демо-данных.  
Проект разворачивается локально с помощью **Docker**.

---

## 🚀 Запуск проекта (Docker)

### 📦 Требования

Перед запуском убедитесь, что у вас установлено:

- **Docker** версии **27.1.1 или выше**
- **Docker Compose** (идёт в составе Docker Desktop)

Проверка версии Docker:

```bash
docker --version
```

---

### 📥 Установка и запуск

#### 1️⃣ Клонирование репозитория

```bash
git clone <URL_РЕПОЗИТОРИЯ>
cd <ИМЯ_ПРОЕКТА>
```

---

#### 2️⃣ Настройка переменных окружения

В корневой директории проекта скопируйте файл окружения:

```bash
cp .env.example .env
```

При необходимости отредактируйте `.env`.  
Особое внимание на данные администратора WordPress:

```env
ADMIN_USER=admin
ADMIN_PASSWORD=admin123
ADMIN_EMAIL=admin@example.com
```

⚠️ Эти значения используются в `docker/entrypoint.sh` для **автоматического создания администратора WordPress** при первом запуске контейнеров.

---

#### 3️⃣ Сборка и запуск контейнеров

Из корневой папки проекта выполните:

```bash
docker compose build
docker compose up -d
```

⏳ Первый запуск может занять несколько минут.

---

### ✅ Проверка успешного запуска

После успешного запуска:

- Главная страница WordPress:  
  👉 http://localhost:8080

- Административная панель WordPress:  
  👉 http://localhost:8080/wp-admin

Данные для входа:

- **Логин:** `ADMIN_USER` из `.env`
- **Пароль:** `ADMIN_PASSWORD` из `.env`
- **Email:** `ADMIN_EMAIL` из `.env`

---

### 🛠 Полезные команды

Остановить проект:

```bash
docker compose down
```

Полная пересборка с очисткой данных:

```bash
docker compose down -v
docker compose build --no-cache
docker compose up -d
```

---

### 📌 Примечания

- Проект полностью готов к запуску без дополнительной ручной настройки
- Пользователь-администратор создаётся автоматически
- Все кастомные сущности (Doctors, таксономии, шаблоны, фильтры) реализованы в виде плагина
- Демо-данные врачей можно сгенерировать из админ-панели WordPress

### 📌 Заметки ( это повторять ненужно, это уже выполнено )

```
- Как попасть в контейнер и создать _s тему.

docker exec -it {conatainer_name} /bin/bash

cd /var/www/html/wordpress

wp scaffold \_s doctors --theme_name="Doctors" --author="YanyshAndrey" --allow-root

chown -R www-data:www-data wp-content/themes/doctors

export DB

docker exec -i wp_doctor_plugin wp db export - --allow-root > main_backup.sql
```
