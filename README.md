# AiContentCreator Local Docker Setup

This project runs locally with Docker Compose using:

- `app`: PHP-FPM (Alpine) for web requests
- `nginx`: reverse proxy serving Laravel from `public/`
- `mysql`: MySQL 8.4 database
- `redis`: Redis 7 for cache/session/queue
- `worker`: dedicated Laravel queue worker

## First-Time Setup

1. Copy the environment file:

```bash
cp .env.example .env
```

2. Build and start the stack:

```bash
docker compose up --build -d
```

3. Install Composer dependencies inside the app container:

```bash
docker compose exec app composer install
```

4. Generate the Laravel app key:

```bash
docker compose exec app php artisan key:generate
```

5. Run database migrations:

```bash
docker compose exec app php artisan migrate
```

6. Open the app:

- [http://localhost:8000](http://localhost:8000)

## Queue Worker

The `worker` service runs:

```bash
php artisan queue:work --verbose --tries=3 --timeout=90
```

Useful queue commands:

```bash
docker compose logs -f worker
docker compose restart worker
```

## Daily Workflow

Start services:

```bash
docker compose up -d
```

Stop services:

```bash
docker compose down
```

Stop services and remove volumes (including MySQL data):

```bash
docker compose down -v
```

Rebuild images after Dockerfile changes:

```bash
docker compose up --build -d
```

Open a shell in the app container:

```bash
docker compose exec app sh
```
