pipeline {
    agent any
    
    options {
        buildDiscarder(logRotator(numToKeepStr: '10'))
        timeout(time: 30, unit: 'MINUTES')
        timestamps()
    }
    
    environment {
        DOCKER_REGISTRY = 'your-registry.com'
        IMAGE_NAME = 'laravel-app'
        DOCKER_BUILDKIT = '1'
        COMPOSE_DOCKER_CLI_BUILD = '1'
    }
    
    triggers {
        pollSCM('H/5 * * * *')  // Poll every 5 minutes
        cron('H 2 * * 1-5')     // Daily at 2 AM, weekdays only
    }

    stages {
        stage('🔍 Checkout') {
            steps {
                echo "📥 Checking out source code..."
                checkout scm
                
                script {
                    env.GIT_COMMIT_SHORT = sh(
                        script: "git rev-parse --short HEAD",
                        returnStdout: true
                    ).trim()
                    env.BUILD_TAG = "${env.BRANCH_NAME}-${env.BUILD_NUMBER}-${env.GIT_COMMIT_SHORT}"
                }
            }
        }
        
        stage('🔧 Environment Setup') {
            steps {
                echo "🔧 Setting up environment..."
                sh '''
                    # Copy environment file
                    if [ ! -f .env ]; then
                        cp .env.example .env
                        echo "✅ Created .env file"
                    fi
                    
                    # Generate application key if needed
                    if ! grep -q "APP_KEY=base64:" .env; then
                        echo "🔑 Generating application key..."
                        docker run --rm -v $(pwd):/var/www -w /var/www php:8.3-cli php -r "
                            require 'vendor/autoload.php';
                            echo 'APP_KEY=base64:' . base64_encode(random_bytes(32)) . PHP_EOL;
                        " >> .env
                    fi
                '''
            }
        }
        
        stage('🏗️ Build') {
            parallel {
                stage('🐳 Docker Build') {
                    steps {
                        echo "🐳 Building Docker images..."
                        sh '''
                            echo "Building development image..."
                            docker-compose build app
                            
                            echo "Building production image..."
                            docker build -f dockerfile --target production -t ${IMAGE_NAME}:${BUILD_TAG} .
                            docker tag ${IMAGE_NAME}:${BUILD_TAG} ${IMAGE_NAME}:latest
                        '''
                    }
                }
                
                stage('📦 Composer Install') {
                    steps {
                        echo "📦 Installing PHP dependencies..."
                        sh '''
                            docker run --rm -v $(pwd):/var/www -w /var/www composer:latest \
                                composer install --no-dev --optimize-autoloader --no-interaction
                        '''
                    }
                }
                
                stage('🎨 Frontend Build') {
                    steps {
                        echo "🎨 Building frontend assets..."
                        sh '''
                            docker run --rm -v $(pwd):/var/www -w /var/www node:18-alpine \
                                sh -c "npm ci && npm run build"
                        '''
                    }
                }
            }
        }
        
        stage('🧪 Tests') {
            parallel {
                stage('🧪 Unit Tests') {
                    steps {
                        echo "🧪 Running unit tests..."
                        sh '''
                            docker-compose up -d mysql redis
                            sleep 10
                            
                            # Wait for services to be ready
                            docker-compose exec -T mysql mysqladmin ping -h localhost --silent
                            docker-compose exec -T redis redis-cli ping
                            
                            # Run migrations
                            docker-compose exec -T app php artisan migrate --force --env=testing
                            
                            # Run tests
                            docker-compose exec -T app php artisan test --coverage --min=70
                        '''
                    }
                    post {
                        always {
                            publishTestResults(
                                testResultsPattern: 'tests/results/*.xml',
                                allowEmptyResults: true
                            )
                            publishHTML([
                                allowMissing: false,
                                alwaysLinkToLastBuild: true,
                                keepAll: true,
                                reportDir: 'coverage',
                                reportFiles: 'index.html',
                                reportName: 'Coverage Report'
                            ])
                        }
                    }
                }
                
                stage('🔍 Code Quality') {
                    steps {
                        echo "🔍 Running code quality checks..."
                        sh '''
                            # Laravel Pint (Code Style)
                            docker-compose exec -T app ./vendor/bin/pint --test
                            
                            # PHPStan (Static Analysis)
                            docker-compose exec -T app ./vendor/bin/phpstan analyse --no-progress
                        '''
                    }
                }
                
                stage('🛡️ Security Scan') {
                    steps {
                        echo "🛡️ Running security scans..."
                        sh '''
                            # Composer security check
                            docker run --rm -v $(pwd):/app -w /app \
                                sensiolabs/security-checker security:check composer.lock
                            
                            # Docker image security scan
                            docker run --rm -v /var/run/docker.sock:/var/run/docker.sock \
                                -v $(pwd):/root/.cache/ aquasec/trivy:latest \
                                image ${IMAGE_NAME}:${BUILD_TAG}
                        '''
                    }
                }
            }
        }
        
        stage('🚀 Deploy') {
            when {
                anyOf {
                    branch 'main'
                    branch 'master'
                    branch 'develop'
                }
            }
            stages {
                stage('🎭 Staging Deploy') {
                    when { branch 'develop' }
                    steps {
                        echo "🎭 Deploying to staging..."
                        sh '''
                            # Push to registry
                            docker tag ${IMAGE_NAME}:${BUILD_TAG} ${DOCKER_REGISTRY}/${IMAGE_NAME}:staging-${BUILD_TAG}
                            docker push ${DOCKER_REGISTRY}/${IMAGE_NAME}:staging-${BUILD_TAG}
                            
                            # Deploy to staging
                            echo "Deploying to staging environment..."
                            # Add your staging deployment commands here
                        '''
                    }
                }
                
                stage('🚀 Production Deploy') {
                    when { 
                        anyOf {
                            branch 'main'
                            branch 'master'
                        }
                    }
                    steps {
                        echo "🚀 Deploying to production..."
                        input message: 'Deploy to production?', ok: 'Deploy'
                        
                        sh '''
                            # Push to registry
                            docker tag ${IMAGE_NAME}:${BUILD_TAG} ${DOCKER_REGISTRY}/${IMAGE_NAME}:${BUILD_TAG}
                            docker tag ${IMAGE_NAME}:${BUILD_TAG} ${DOCKER_REGISTRY}/${IMAGE_NAME}:latest
                            docker push ${DOCKER_REGISTRY}/${IMAGE_NAME}:${BUILD_TAG}
                            docker push ${DOCKER_REGISTRY}/${IMAGE_NAME}:latest
                            
                            # Deploy to production
                            echo "Deploying to production environment..."
                            # Add your production deployment commands here
                        '''
                    }
                }
            }
        }
    }
    
    post {
        always {
            echo "🧹 Cleaning up..."
            sh '''
                # Stop and remove containers
                docker-compose down -v --remove-orphans || true
                
                # Clean up Docker images
                docker image prune -f || true
                
                # Clean up workspace
                docker run --rm -v $(pwd):/var/www alpine:latest \
                    sh -c "rm -rf /var/www/node_modules /var/www/vendor" || true
            '''
        }
        
        success {
            echo "✅ Pipeline completed successfully!"
            slackSend(
                channel: '#deployments',
                color: 'good',
                message: "✅ *${env.JOB_NAME}* - Build #${env.BUILD_NUMBER} succeeded!\nBranch: ${env.BRANCH_NAME}\nCommit: ${env.GIT_COMMIT_SHORT}"
            )
        }
        
        failure {
            echo "❌ Pipeline failed!"
            slackSend(
                channel: '#deployments',
                color: 'danger',
                message: "❌ *${env.JOB_NAME}* - Build #${env.BUILD_NUMBER} failed!\nBranch: ${env.BRANCH_NAME}\nCommit: ${env.GIT_COMMIT_SHORT}"
            )
        }
        
        unstable {
            echo "⚠️ Pipeline unstable!"
            slackSend(
                channel: '#deployments',
                color: 'warning',
                message: "⚠️ *${env.JOB_NAME}* - Build #${env.BUILD_NUMBER} is unstable!\nBranch: ${env.BRANCH_NAME}\nCommit: ${env.GIT_COMMIT_SHORT}"
            )
        }
    }
}
