#!/bin/bash

# 🚀 Jenkins Setup Script для Laravel CI/CD
# Автоматическая настройка Jenkins сервера

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Functions
log_info() {
    echo -e "${BLUE}ℹ️  $1${NC}"
}

log_success() {
    echo -e "${GREEN}✅ $1${NC}"
}

log_warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

log_error() {
    echo -e "${RED}❌ $1${NC}"
}

# Check requirements
check_requirements() {
    log_info "Checking requirements..."
    
    if ! command -v docker &> /dev/null; then
        log_error "Docker is not installed"
        exit 1
    fi
    
    if ! command -v docker-compose &> /dev/null; then
        log_error "Docker Compose is not installed"
        exit 1
    fi
    
    log_success "Requirements check passed"
}

# Create environment file
create_env_file() {
    log_info "Setting up environment file..."
    
    if [ ! -f jenkins.env ]; then
        cp jenkins.env.example jenkins.env
        log_warning "Created jenkins.env from example. Please edit it with your credentials!"
        echo
        log_info "Edit jenkins.env file with your credentials:"
        echo "  - GitHub token"
        echo "  - Docker registry credentials"
        echo "  - Slack token (optional)"
        echo
        read -p "Press Enter when you've edited jenkins.env file..."
    fi
    
    log_success "Environment file ready"
}

# Generate SSL certificates
generate_ssl() {
    log_info "Generating SSL certificates..."
    
    if [ ! -d jenkins/ssl ]; then
        mkdir -p jenkins/ssl
    fi
    
    if [ ! -f jenkins/ssl/cert.pem ]; then
        openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
            -keyout jenkins/ssl/key.pem \
            -out jenkins/ssl/cert.pem \
            -subj "/C=US/ST=State/L=City/O=Laravel/CN=jenkins.local" \
            -quiet
        
        log_success "SSL certificates generated"
    else
        log_info "SSL certificates already exist"
    fi
}

# Start Jenkins services
start_jenkins() {
    log_info "Starting Jenkins services..."
    
    # Load environment variables
    export $(grep -v '^#' jenkins.env | xargs)
    
    # Start services
    docker-compose -f docker-compose.jenkins.yml up -d
    
    log_success "Jenkins services started"
}

# Wait for Jenkins to be ready
wait_for_jenkins() {
    log_info "Waiting for Jenkins to be ready..."
    
    local max_attempts=60
    local attempt=1
    
    while [ $attempt -le $max_attempts ]; do
        if curl -f -s http://localhost:8090/login > /dev/null 2>&1; then
            log_success "Jenkins is ready!"
            break
        fi
        
        if [ $attempt -eq $max_attempts ]; then
            log_error "Jenkins failed to start within timeout"
            exit 1
        fi
        
        log_info "Attempt $attempt/$max_attempts - waiting for Jenkins..."
        sleep 10
        ((attempt++))
    done
}

# Show service URLs
show_urls() {
    log_success "🎉 Jenkins setup completed!"
    echo
    log_info "Access your services:"
    echo "  🔧 Jenkins:   http://localhost:8090"
    echo "  🔒 Jenkins:   https://localhost:8443 (with SSL)"
    echo "  🔍 SonarQube: http://localhost:9000"
    echo "  📦 Nexus:     http://localhost:8081"
    echo
    log_info "Default credentials:"
    echo "  Jenkins:   admin / admin123"
    echo "  SonarQube: admin / admin"
    echo "  Nexus:     admin / admin123"
    echo
    log_warning "Change default passwords after first login!"
    echo
    log_info "Next steps:"
    echo "  1. Login to Jenkins and configure GitHub webhook"
    echo "  2. Setup deployment credentials"
    echo "  3. Configure Slack notifications"
    echo "  4. Create your first pipeline"
}

# Show logs
show_logs() {
    log_info "Showing Jenkins logs (Ctrl+C to exit):"
    docker-compose -f docker-compose.jenkins.yml logs -f jenkins
}

# Cleanup function
cleanup() {
    log_info "Stopping Jenkins services..."
    docker-compose -f docker-compose.jenkins.yml down
    log_success "Jenkins services stopped"
}

# Help function
show_help() {
    echo "🚀 Jenkins Setup Script for Laravel CI/CD"
    echo
    echo "Usage: $0 [COMMAND]"
    echo
    echo "Commands:"
    echo "  start     Start Jenkins services"
    echo "  stop      Stop Jenkins services"
    echo "  restart   Restart Jenkins services"
    echo "  logs      Show Jenkins logs"
    echo "  status    Show services status"
    echo "  clean     Remove all containers and volumes"
    echo "  backup    Backup Jenkins data"
    echo "  help      Show this help"
    echo
    echo "Examples:"
    echo "  $0 start    # Start Jenkins"
    echo "  $0 logs     # Show logs"
    echo "  $0 stop     # Stop all services"
}

# Backup function
backup_jenkins() {
    log_info "Creating Jenkins backup..."
    
    local backup_file="jenkins_backup_$(date +%Y%m%d_%H%M%S).tar.gz"
    
    docker exec jenkins_master tar czf - /var/jenkins_home 2>/dev/null | gzip > "$backup_file"
    
    log_success "Backup created: $backup_file"
}

# Main script logic
case "${1:-start}" in
    "start")
        check_requirements
        create_env_file
        generate_ssl
        start_jenkins
        wait_for_jenkins
        show_urls
        ;;
    "stop")
        cleanup
        ;;
    "restart")
        cleanup
        sleep 5
        start_jenkins
        wait_for_jenkins
        show_urls
        ;;
    "logs")
        show_logs
        ;;
    "status")
        docker-compose -f docker-compose.jenkins.yml ps
        ;;
    "clean")
        log_warning "This will remove ALL Jenkins data!"
        read -p "Are you sure? (y/N): " confirm
        if [[ $confirm == [yY] ]]; then
            docker-compose -f docker-compose.jenkins.yml down -v --remove-orphans
            docker system prune -f
            log_success "Cleanup completed"
        fi
        ;;
    "backup")
        backup_jenkins
        ;;
    "help"|"--help"|"-h")
        show_help
        ;;
    *)
        log_error "Unknown command: $1"
        show_help
        exit 1
        ;;
esac
