# Docker Laravel Makefile

.PHONY: help build up down restart logs shell mysql redis clean test

# Default target
help: ## Show this help message
	@echo 'Usage: make [target]'
	@echo ''
	@echo 'Targets:'
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "  %-15s %s\n", $$1, $$2}' $(MAKEFILE_LIST)

# Development commands
build: ## Build Docker containers
	docker-compose build --no-cache

up: ## Start all services
	docker-compose up -d

down: ## Stop all services
	docker-compose down

restart: ## Restart all services
	docker-compose restart

logs: ## Show logs for all services
	docker-compose logs -f

# Development with profiles
dev: ## Start development environment with Node.js and Adminer
	docker-compose --profile dev up -d

# Service-specific commands
shell: ## Access application container shell
	docker-compose exec app sh

nginx-shell: ## Access nginx container shell
	docker-compose exec nginx sh

mysql: ## Access MySQL command line
	docker-compose exec mysql mysql -u laravel -p laravel

mysql-root: ## Access MySQL as root
	docker-compose exec mysql mysql -u root -p

redis: ## Access Redis CLI
	docker-compose exec redis redis-cli

# Laravel commands
artisan: ## Run artisan command (usage: make artisan cmd="migrate")
	docker-compose exec app php artisan $(cmd)

migrate: ## Run database migrations
	docker-compose exec app php artisan migrate

migrate-fresh: ## Fresh migration with seeding
	docker-compose exec app php artisan migrate:fresh --seed

seed: ## Run database seeders
	docker-compose exec app php artisan db:seed

cache-clear: ## Clear all Laravel caches
	docker-compose exec app php artisan cache:clear
	docker-compose exec app php artisan config:clear
	docker-compose exec app php artisan route:clear
	docker-compose exec app php artisan view:clear

optimize: ## Optimize Laravel for production
	docker-compose exec app php artisan config:cache
	docker-compose exec app php artisan route:cache
	docker-compose exec app php artisan view:cache

# Testing
test: ## Run PHPUnit tests
	docker-compose exec app php artisan test

test-coverage: ## Run tests with coverage
	docker-compose exec app php artisan test --coverage

# Asset building
npm-install: ## Install Node.js dependencies
	docker-compose exec node npm install

npm-dev: ## Build assets for development
	docker-compose exec node npm run dev

npm-watch: ## Watch and rebuild assets
	docker-compose exec node npm run dev -- --watch

npm-build: ## Build assets for production
	docker-compose exec node npm run build

# Production commands
prod-build: ## Build for production
	docker-compose -f docker-compose.yml -f docker-compose.prod.yml build

prod-up: ## Start production environment
	docker-compose -f docker-compose.yml -f docker-compose.prod.yml up -d

prod-down: ## Stop production environment
	docker-compose -f docker-compose.yml -f docker-compose.prod.yml down

# Maintenance
clean: ## Clean up Docker resources
	docker-compose down -v --remove-orphans
	docker system prune -f

backup-db: ## Backup MySQL database
	docker-compose exec mysql mysqldump -u laravel -p laravel > backup_$$(date +%Y%m%d_%H%M%S).sql

restore-db: ## Restore MySQL database (usage: make restore-db file=backup.sql)
	docker-compose exec -T mysql mysql -u laravel -p laravel < $(file)

# Monitoring
stats: ## Show container resource usage
	docker stats

ps: ## Show running containers
	docker-compose ps

# Setup commands
init: ## Initialize project (first time setup)
	@echo "Setting up Laravel Docker environment..."
	@make build
	@make up
	@sleep 10
	@make artisan cmd="key:generate"
	@make migrate
	@make seed
	@echo "✅ Setup complete! Application available at http://localhost:8080"

# SSL setup (optional)
ssl-setup: ## Generate self-signed SSL certificates
	mkdir -p docker/nginx/ssl
	openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
		-keyout docker/nginx/ssl/key.pem \
		-out docker/nginx/ssl/cert.pem \
		-subj "/C=US/ST=State/L=City/O=Organization/CN=localhost"
