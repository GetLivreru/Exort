#!/bin/bash

# 🚀 Minikube Setup Script для Laravel
# Установка и настройка локального Kubernetes

set -e

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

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

# Проверка системы
check_system() {
    log_info "Проверка системы..."
    
    # Проверка виртуализации
    if ! grep -E --color=never '(vmx|svm)' /proc/cpuinfo > /dev/null; then
        log_error "Виртуализация не поддерживается процессором"
        exit 1
    fi
    
    # Проверка Docker
    if ! command -v docker &> /dev/null; then
        log_error "Docker не установлен"
        exit 1
    fi
    
    log_success "Система готова для Minikube"
}

# Установка kubectl
install_kubectl() {
    log_info "Установка kubectl..."
    
    if command -v kubectl &> /dev/null; then
        log_info "kubectl уже установлен"
        return
    fi
    
    # Скачиваем kubectl
    curl -LO "https://dl.k8s.io/release/$(curl -L -s https://dl.k8s.io/release/stable.txt)/bin/linux/amd64/kubectl"
    
    # Делаем исполняемым
    chmod +x kubectl
    
    # Перемещаем в PATH
    sudo mv kubectl /usr/local/bin/
    
    log_success "kubectl установлен"
}

# Установка Minikube
install_minikube() {
    log_info "Установка Minikube..."
    
    if command -v minikube &> /dev/null; then
        log_info "Minikube уже установлен"
        return
    fi
    
    # Скачиваем Minikube
    curl -Lo minikube https://storage.googleapis.com/minikube/releases/latest/minikube-linux-amd64
    
    # Делаем исполняемым
    chmod +x minikube
    
    # Перемещаем в PATH
    sudo mv minikube /usr/local/bin/
    
    log_success "Minikube установлен"
}

# Запуск Minikube
start_minikube() {
    log_info "Запуск Minikube..."
    
    # Настройки для лучшей производительности
    minikube config set driver docker
    minikube config set memory 4096
    minikube config set cpus 2
    
    # Запуск с дополнительными аддонами
    minikube start \
        --driver=docker \
        --memory=4096 \
        --cpus=2 \
        --disk-size=20g \
        --kubernetes-version=stable \
        --addons=ingress,dashboard,metrics-server
    
    log_success "Minikube запущен"
}

# Установка Helm
install_helm() {
    log_info "Установка Helm..."
    
    if command -v helm &> /dev/null; then
        log_info "Helm уже установлен"
        return
    fi
    
    # Скачиваем и устанавливаем Helm
    curl https://raw.githubusercontent.com/helm/helm/main/scripts/get-helm-3 | bash
    
    log_success "Helm установлен"
}

# Настройка kubectl context
setup_kubectl() {
    log_info "Настройка kubectl..."
    
    # Устанавливаем контекст на minikube
    kubectl config use-context minikube
    
    # Проверяем подключение
    kubectl cluster-info
    
    log_success "kubectl настроен"
}

# Показать информацию
show_info() {
    log_success "🎉 Minikube готов к работе!"
    echo
    log_info "Полезные команды:"
    echo "  kubectl get nodes              # Показать узлы"
    echo "  kubectl get pods --all-namespaces  # Показать все поды"
    echo "  minikube dashboard             # Открыть веб-интерфейс"
    echo "  minikube service list          # Показать сервисы"
    echo "  minikube tunnel                # Туннель для LoadBalancer"
    echo
    log_info "Доступ к сервисам:"
    echo "  Dashboard: minikube dashboard"
    echo "  IP кластера: $(minikube ip)"
    echo
    log_info "Управление кластером:"
    echo "  minikube stop                  # Остановить"
    echo "  minikube start                 # Запустить"
    echo "  minikube delete                # Удалить"
}

# Создание namespace для Laravel
create_namespace() {
    log_info "Создание namespace для Laravel..."
    
    kubectl create namespace laravel-app --dry-run=client -o yaml | kubectl apply -f -
    
    log_success "Namespace 'laravel-app' создан"
}

# Основная функция
main() {
    case "${1:-install}" in
        "install")
            check_system
            install_kubectl
            install_minikube
            start_minikube
            install_helm
            setup_kubectl
            create_namespace
            show_info
            ;;
        "start")
            minikube start
            log_success "Minikube запущен"
            ;;
        "stop")
            minikube stop
            log_success "Minikube остановлен"
            ;;
        "dashboard")
            minikube dashboard
            ;;
        "status")
            minikube status
            kubectl get nodes
            ;;
        "delete")
            log_warning "Это удалит весь кластер!"
            read -p "Вы уверены? (y/N): " confirm
            if [[ $confirm == [yY] ]]; then
                minikube delete
                log_success "Minikube удален"
            fi
            ;;
        "help")
            echo "🚀 Minikube Setup для Laravel"
            echo
            echo "Команды:"
            echo "  install   - Установить и настроить Minikube"
            echo "  start     - Запустить Minikube"
            echo "  stop      - Остановить Minikube"
            echo "  dashboard - Открыть веб-интерфейс"
            echo "  status    - Показать статус"
            echo "  delete    - Удалить кластер"
            echo "  help      - Показать помощь"
            ;;
        *)
            log_error "Неизвестная команда: $1"
            echo "Используйте: $0 help"
            exit 1
            ;;
    esac
}

main "$@"

