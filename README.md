# TaskBoard
Приложение для управления задачами, созданное с помощью PHP 8.2 / Yii2, Vue.js 2, MySQL, RabbitMQ, Redis, Docker.

## Stack

Backend: PHP 8.2, Yii2, JWT
Frontend: Vue.js 2, Vuex, Vue Router
Database: MySQL 8.0
Cache: Redis 7
Queue: RabbitMQ 3.12
Proxy: Nginx 1.25
Runtime: Docker / Docker Compose

## Architecture

```
backend/
├── commands/        # Console commands (RabbitMQ worker)
├── components/      # Reusable components (RabbitMQ, ErrorHandler)
├── config/          # App, DB, params configuration
├── controllers/     # HTTP controllers (REST API)
├── migrations/      # Database migrations
├── models/          # ActiveRecord models + forms
├── repositories/    # Data access layer
└── services/        # Business logic layer

frontend/
├── src/
│   ├── api/         # Axios HTTP clients
│   ├── components/  # Reusable Vue components
│   ├── router/      # Vue Router configuration
│   ├── store/       # Vuex modules (auth, tasks, users)
│   └── views/       # Page-level components
```

## Как запустить

```bash
cp backend/.env.example backend/.env
cp frontend/.env.example frontend/.env

docker compose up -d --build

docker compose exec php php yii migrate --interactive=0
```

App:          http://localhost:8080  
RabbitMQ UI:  http://localhost:15672  (app / secret)

## API Endpoints

```
POST   /api/auth/register
POST   /api/auth/login
POST   /api/auth/refresh

GET    /api/tasks           ?status=&priority=&search=&page=&per_page=
POST   /api/tasks
GET    /api/tasks/:id
PUT    /api/tasks/:id
DELETE /api/tasks/:id
PATCH  /api/tasks/:id/status

GET    /api/users
GET    /api/users/me
PUT    /api/users/me
```

Для всех конечных точек, кроме `auth/*`, требуется `Authorization: Bearer <токен>`.

## RabbitMQ Queues

`notifications` | `task_assigned`
`task_events` | `status_changed`

Контейнер `worker` автоматически использует обе очереди.

## Запуск миграции вручную

```bash
docker compose exec php php yii migrate/create create_users_table
docker compose exec php php yii migrate
```
