# 🚀 Jenkins CI/CD Setup для Laravel

## 🏗️ Архитектура

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Jenkins       │    │   SonarQube     │    │     Nexus       │
│   Master        │    │   (Code         │    │   (Artifacts)   │
│   + Agent       │    │   Quality)      │    │                 │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         └───────────────────────┼───────────────────────┘
                                 │
                    ┌─────────────────┐
                    │   PostgreSQL    │
                    │   (Database)    │
                    └─────────────────┘
```

## 🚀 Быстрый старт

### 1. Запуск Jenkins
```bash
# Запустить все сервисы
docker-compose -f docker-compose.jenkins.yml up -d

# Проверить статус
docker-compose -f docker-compose.jenkins.yml ps
```

### 2. Доступ к сервисам
- 🔧 **Jenkins**: http://localhost:8090
- 🔍 **SonarQube**: http://localhost:9000  
- 📦 **Nexus**: http://localhost:8081
- 🔒 **Jenkins HTTPS**: https://localhost:8443

### 3. Начальные пароли
- **Jenkins**: admin / admin123
- **SonarQube**: admin / admin
- **Nexus**: admin / admin123

## 📋 Настройка после установки

### 1. Jenkins Configuration
```bash
# Получить начальный admin пароль (если нужно)
docker exec jenkins_master cat /var/jenkins_home/secrets/initialAdminPassword

# Просмотреть логи
docker logs jenkins_master -f
```

### 2. GitHub Integration
1. Settings → Configure System → GitHub
2. Add GitHub Server
3. Credentials → Add → GitHub Personal Access Token

### 3. Docker Registry Setup
1. Manage Jenkins → Credentials
2. Add Docker Registry credentials
3. Test connection

## 🔧 Конфигурация

### Environment Variables (.env)
```bash
# Docker Registry
DOCKER_REGISTRY_USER=your_username
DOCKER_REGISTRY_PASS=your_password

# GitHub
GITHUB_TOKEN=ghp_xxxxxxxxxxxx

# Slack (optional)
SLACK_TOKEN=xoxb-xxxxxxxxxxxx

# Jenkins Agent Secret
JENKINS_AGENT_SECRET=secret_key_here
```

### SSL Certificates
```bash
# Создать self-signed сертификаты для development
mkdir -p jenkins/ssl
openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
  -keyout jenkins/ssl/key.pem \
  -out jenkins/ssl/cert.pem \
  -subj "/C=US/ST=State/L=City/O=Org/CN=jenkins.local"
```

## 🎯 Pipeline Features

### Что включено в Jenkinsfile:
- ✅ **Multi-branch pipeline** поддержка
- ✅ **Docker build** и push в registry
- ✅ **Automated testing** (PHPUnit, Laravel tests)
- ✅ **Code quality** checks (PHPStan, Pint)
- ✅ **Security scanning** (Trivy, Composer)
- ✅ **Staging/Production** deployment
- ✅ **Slack notifications**
- ✅ **Parallel execution** для speed

### Pipeline Stages:
1. 🔍 **Checkout** - получение кода
2. 🔧 **Environment Setup** - настройка окружения
3. 🏗️ **Build** (parallel):
   - Docker image build
   - Composer install
   - Frontend assets build
4. 🧪 **Tests** (parallel):
   - Unit tests
   - Code quality checks
   - Security scans
5. 🚀 **Deploy**:
   - Staging (develop branch)
   - Production (main/master branch)

## 🔨 Полезные команды

### Jenkins Management
```bash
# Restart Jenkins
docker restart jenkins_master

# View Jenkins logs
docker logs jenkins_master -f

# Backup Jenkins
docker exec jenkins_master tar czf - /var/jenkins_home | gzip > jenkins_backup_$(date +%Y%m%d).tar.gz

# Restore Jenkins
gunzip -c jenkins_backup_20231201.tar.gz | docker exec -i jenkins_master tar xzf - -C /
```

### Plugin Management
```bash
# Update plugins list
docker exec jenkins_master java -jar /var/jenkins_home/war/WEB-INF/jenkins-cli.jar -s http://localhost:8080/ install-plugin plugin-name

# List installed plugins
docker exec jenkins_master find /var/jenkins_home/plugins -name "*.jpi" -o -name "*.hpi" | sed 's|/var/jenkins_home/plugins/||' | sed 's|\.jpi$||' | sed 's|\.hpi$||'
```

## 🔧 Troubleshooting

### Общие проблемы:

1. **Jenkins не запускается**
   ```bash
   # Проверить права доступа
   sudo chown -R 1000:1000 jenkins_home/
   
   # Проверить Docker socket
   ls -la /var/run/docker.sock
   ```

2. **Плагины не устанавливаются**
   ```bash
   # Очистить update center cache
   docker exec jenkins_master rm -rf /var/jenkins_home/updates/
   ```

3. **Pipeline fails on Docker**
   ```bash
   # Добавить Jenkins user в docker группу
   docker exec jenkins_master usermod -aG docker jenkins
   ```

## 🎯 Next Steps

После успешного запуска Jenkins:

1. ✅ Configure GitHub webhook
2. ✅ Setup Slack notifications  
3. ✅ Configure SonarQube quality gates
4. ✅ Setup production deployment keys
5. ✅ Create backup strategy
