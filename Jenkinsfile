pipeline {
    agent any

    stages {

        stage('Checkout') {
            steps {
                checkout scm
            }
        }

        stage('Install Dependencies') {
            steps {
                sh 'composer install --no-interaction --prefer-dist'
                sh 'cp -n .env.example .env'
                sh 'php artisan key:generate'
            }
        }

        stage('Tests Unitaires') {
            steps {
                sh './vendor/bin/phpunit --coverage-clover coverage.xml --log-junit junit.xml'
            }
            post {
                always {
                    junit 'junit.xml'
                }
            }
        }

        stage('Analyse SonarQube') {
            steps {
                withSonarQubeEnv('SonarQube') {
                    withEnv(["PATH+SONAR=${tool 'SonarScanner'}/bin"]) {
                        sh 'sonar-scanner'
                    }
                }
            }
        }

        stage('Quality Gate') {
            steps {
                waitForQualityGate abortPipeline: true
            }
        }

        stage('Archiver Artefact') {
            steps {
                sh 'zip -r tdsi-edt-${BUILD_NUMBER}.zip . -x "vendor/*" ".git/*" ".env" "storage/logs/*" ".scannerwork/*" "*.zip" "coverage.xml" "junit.xml"'
                nexusArtifactUploader(
                    nexusVersion: 'nexus3',
                    protocol: 'http',
                    nexusUrl: 'nexus:8081',
                    groupId: 'com.tdsi',
                    version: "${BUILD_NUMBER}",
                    repository: 'mon-projet',
                    credentialsId: 'nexus-credentials',
                    artifacts: [[
                        artifactId: 'tdsi-edt',
                        classifier: '',
                        file: "tdsi-edt-${BUILD_NUMBER}.zip",
                        type: 'zip'
                    ]]
                )
            }
        }
    }

    post {
        success {
            echo 'Pipeline terminé avec succès'
        }
        failure {
            echo 'Pipeline échoué'
        }
    }
}
