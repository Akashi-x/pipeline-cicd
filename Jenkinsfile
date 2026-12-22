pipeline {
    agent any

    stages {

        // Étape 1 : récupération du code depuis GitHub (branche laravel)
        stage('Récupération du code') {
            steps {
                checkout scm
            }
        }

        // Étape 2 : installation des dépendances et préparation de la configuration
        stage('Installation des dépendances') {
            steps {
                sh 'composer install --no-interaction --prefer-dist'
                sh 'cp -n .env.example .env'
                sh 'php artisan key:generate'
            }
        }

        // Étape 3 : tests unitaires + mesure de la couverture de code
        stage('Tests unitaires') {
            steps {
                sh './vendor/bin/phpunit --coverage-clover coverage.xml --log-junit junit.xml'
            }
            post {
                always {
                    // Publie les résultats des tests dans Jenkins
                    junit 'junit.xml'
                }
            }
        }

        // Étape 4 : envoi du code et des rapports à SonarQube pour analyse
        stage('Analyse SonarQube') {
            steps {
                withSonarQubeEnv('SonarQube') {
                    withEnv(["PATH+SONAR=${tool 'SonarScanner'}/bin"]) {
                        sh 'sonar-scanner'
                    }
                }
            }
        }

        // Étape 5 : attente du verdict de SonarQube (reçu par webhook)
        // Si le code est refusé, le pipeline s'arrête ici
        stage('Quality Gate') {
            steps {
                waitForQualityGate abortPipeline: true
            }
        }

        // Étape 6 : création de l'archive et dépôt dans Nexus (version = numéro du build)
        stage('Archivage de l\'artefact') {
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

        // Étape 7 : déploiement continu (CD)
        // Construit l'image de l'application, remplace l'ancien conteneur par le nouveau
        stage('Déploiement') {
            steps {
                sh 'docker build -t tdsi-edt:${BUILD_NUMBER} .'
                sh 'docker rm -f tdsi-app || true'
                sh 'docker run -d --name tdsi-app --network cicd_cicd-network --restart unless-stopped tdsi-edt:${BUILD_NUMBER}'
            }
        }
    }

    post {
        success {
            slackSend botUser: true, tokenCredentialId: 'slack-token', channel: '#jenkins', color: 'good', message: "Build ${env.BUILD_NUMBER} réussi : application déployée"
        }
        failure {
            slackSend botUser: true, tokenCredentialId: 'slack-token', channel: '#jenkins', color: 'danger', message: "Build ${env.BUILD_NUMBER} échoué : ${env.BUILD_URL}"
        }
    }
}
