#!/bin/bash

# Цвета для вывода
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}🚀 Разворачиваем GitLab + Jenkins инфраструктуру${NC}"

# Проверяем Docker
if ! command -v docker &> /dev/null; then
    echo -e "${RED}❌ Docker не установлен!${NC}"
    exit 1
fi

if ! command -v docker-compose &> /dev/null; then
    echo -e "${RED}❌ Docker Compose не установлен!${NC}"
    exit 1
fi

echo -e "${YELLOW}📦 Запускаем контейнеры...${NC}"
docker-compose up -d

echo -e "${YELLOW}⏳ Ожидаем инициализации (это может занять 5-10 минут)...${NC}"

# Ждем пока GitLab будет готов
echo -e "${BLUE}🔍 Проверяем готовность GitLab...${NC}"
while ! curl -s http://localhost:8080 > /dev/null; do
    echo "Ожидаем GitLab..."
    sleep 10
done

# Ждем пока Jenkins будет готов
echo -e "${BLUE}🔍 Проверяем готовность Jenkins...${NC}"
while ! curl -s http://localhost:8081 > /dev/null; do
    echo "Ожидаем Jenkins..."
    sleep 5
done

echo -e "${GREEN}✅ Инфраструктура готова!${NC}"

echo -e "${BLUE}📋 Информация для доступа:${NC}"
echo -e "${YELLOW}GitLab:${NC}"
echo "  URL: http://localhost:8080"
echo "  User: root"
echo -n "  Password: "
docker exec gitlab grep 'Password:' /etc/gitlab/initial_root_password 2>/dev/null | cut -d' ' -f2 || echo "Получите пароль командой: docker exec gitlab grep 'Password:' /etc/gitlab/initial_root_password"

echo -e "${YELLOW}Jenkins:${NC}"
echo "  URL: http://localhost:8081"
echo -n "  Initial Admin Password: "
docker exec jenkins cat /var/jenkins_home/secrets/initialAdminPassword 2>/dev/null || echo "Получите пароль командой: docker exec jenkins cat /var/jenkins_home/secrets/initialAdminPassword"

echo -e "${GREEN}🎉 Готово! Можете настраивать CI/CD pipeline${NC}"
