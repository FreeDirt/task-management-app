.PHONY: up down build shell migrate seed fresh logs restart

up:
	docker compose up -d

down:
	docker compose down

build:
	docker compose build --no-cache

restart:
	docker compose restart

shell:
	docker exec -it fds_app sh

migrate:
	docker exec fds_app php artisan migrate

seed:
	docker exec fds_app php artisan db:seed

fresh:
	docker exec fds_app php artisan migrate:fresh --seed

logs:
	docker compose logs -f
