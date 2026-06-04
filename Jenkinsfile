pipeline {
    agent any

    stages {
        stage('⚙️ Préparation (Setup)') {
            steps {
                echo 'Préparation de l environnement Laravel...'
                // Copier le fichier d'environnement s'il n'existe pas
                sh 'cp -n .env.example .env || true'
            }
        }

        stage('📦 Installation des dépendances') {
            steps {
                echo 'Exécution de Composer Install...'
                sh 'composer install -q --no-ansi --no-interaction --no-scripts --no-progress --prefer-dist'
                // Génération de la clé d'application
                sh 'php artisan key:generate'
            }
        }

        stage('🚨 Tests Automatisés (CI)') {
            steps {
                echo 'Lancement des tests PHPUnit...'
                // Exécution des tests Laravel
                sh 'php artisan test'
            }
        }

        stage('🚀 Déploiement (CD)') {
            steps {
                echo 'Tous les tests sont verts ! Code prêt pour le serveur de production MySQL/Apache...'
            }
        }
    }
}