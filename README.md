# 🦌 Hunting Booking Module (Laravel)

Модуль бронирования охотничьих туров с выбором гида.  
Разработан как часть тестового задания для интеграции в BookingCore.

---

## 🚀 Установка и запуск

### 1. Клонировать проект

git clone git@github.com:suro11777/test-booking.git
cd test-booking

### 2. Запустить миграции и сиды
php artisan migrate --seed

## API эндпоинты
### 1️⃣ GET /api/guides

Возвращает список активных гидов.

Пример запроса:

GET http://127.0.0.1:8000/api/guides


С фильтром по опыту:

GET http://127.0.0.1:8000/api/guides?min_experience=3

### 2️⃣ POST /api/bookings

Создает новое бронирование охотничьего тура.
