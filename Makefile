COMPOSE := docker compose -f docker-compose.yml

build:
	$(COMPOSE) build backend-app

start:
	$(COMPOSE) up -d --build --remove-orphans

down:
	$(COMPOSE) down

logs:
	$(COMPOSE) logs -f --tail=200 backend-app backend-nginx

ps:
	$(COMPOSE) ps

shell:
	$(COMPOSE) exec backend-app sh

artisan:
	$(COMPOSE) exec backend-app php artisan $(ARGS)

migrate:
	$(COMPOSE) exec backend-app php artisan migrate --force

test:
	$(COMPOSE) exec backend-app php artisan test

install:
	composer install
