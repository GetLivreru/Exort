import jenkins.model.*
import hudson.security.*
import hudson.security.csrf.DefaultCrumbIssuer
import hudson.markup.RawHtmlMarkupFormatter
import hudson.model.UpdateCenter
import hudson.PluginWrapper
import hudson.util.Secret

// Получаем Jenkins instance
def jenkins = Jenkins.getInstance()

println "🚀 Starting Jenkins initial setup..."

// Настройка CSRF защиты
jenkins.setCrumbIssuer(new DefaultCrumbIssuer(true))

// Разрешаем HTML markup в описаниях
jenkins.setMarkupFormatter(new RawHtmlMarkupFormatter(false))

// Настройка Update Center
def updateCenter = jenkins.getUpdateCenter()
if (!updateCenter.getSites().isEmpty()) {
    def site = updateCenter.getSites().get(0)
    site.updateDirectlyNow(hudson.model.DownloadService.Downloadable.all())
}

// Автоматическая установка плагинов
def pluginManager = jenkins.getPluginManager()
def updateCenter = jenkins.getUpdateCenter()

// Список обязательных плагинов
def requiredPlugins = [
    'blueocean',
    'workflow-aggregator', 
    'git',
    'docker-workflow',
    'pipeline-utility-steps',
    'slack',
    'configuration-as-code'
]

def installed = false
requiredPlugins.each { pluginName ->
    if (!pluginManager.getPlugin(pluginName)) {
        println "📦 Installing plugin: ${pluginName}"
        def plugin = updateCenter.getPlugin(pluginName)
        if (plugin) {
            def installFuture = plugin.deploy()
            installed = true
        }
    }
}

// Настройка глобальных переменных окружения
def globalNodeProperties = jenkins.getGlobalNodeProperties()
def envVarsNodePropertyList = globalNodeProperties.getAll(hudson.slaves.EnvironmentVariablesNodeProperty.class)

def newEnvVarsNodeProperty = null
if (envVarsNodePropertyList == null || envVarsNodePropertyList.size() == 0) {
    newEnvVarsNodeProperty = new hudson.slaves.EnvironmentVariablesNodeProperty()
    globalNodeProperties.add(newEnvVarsNodeProperty)
} else {
    newEnvVarsNodeProperty = envVarsNodePropertyList.get(0)
}

// Добавляем переменные окружения
def envVars = newEnvVarsNodeProperty.getEnvVars()
envVars.put("DOCKER_BUILDKIT", "1")
envVars.put("COMPOSE_DOCKER_CLI_BUILD", "1")
envVars.put("JENKINS_URL", "http://jenkins:8080")

// Сохраняем настройки
jenkins.save()

// Создаём начальный job
def jobName = "laravel-app-manual"
def jobConfig = '''<?xml version='1.1' encoding='UTF-8'?>
<flow-definition plugin="workflow-job@2.40">
  <description>🚀 Laravel Application Manual Build</description>
  <keepDependencies>false</keepDependencies>
  <properties>
    <hudson.plugins.buildblocker.BuildBlockerProperty plugin="build-blocker-plugin@1.7.3">
      <useBuildBlocker>false</useBuildBlocker>
      <blockLevel>GLOBAL</blockLevel>
      <scanQueueFor>DISABLED</scanQueueFor>
      <blockingJobs></blockingJobs>
    </hudson.plugins.buildblocker.BuildBlockerProperty>
  </properties>
  <definition class="org.jenkinsci.plugins.workflow.cps.CpsFlowDefinition" plugin="workflow-cps@2.92">
    <script>
pipeline {
    agent any
    
    stages {
        stage('Hello Laravel') {
            steps {
                echo '🚀 Jenkins is ready for Laravel CI/CD!'
                echo '📦 Docker build kit enabled'
                echo '🔧 Ready to build your Laravel application'
            }
        }
    }
}
    </script>
    <sandbox>true</sandbox>
  </definition>
  <triggers/>
  <disabled>false</disabled>
</flow-definition>'''

def jobXml = new ByteArrayInputStream(jobConfig.getBytes())
jenkins.createProjectFromXML(jobName, jobXml)

if (installed) {
    println "🔄 Plugins installed, restarting Jenkins..."
    jenkins.restart()
} else {
    println "✅ Jenkins setup completed successfully!"
}
