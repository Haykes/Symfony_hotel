# Réservation de suites

Ce projet de cours sert à rechercher les disponibilités d’une suite pour les dates d’un séjour.

## Ce que j’ai appris

J’ai appris à traduire une règle de réservation en requête Doctrine. Si un client repart le jour où le suivant arrive, les deux séjours restent compatibles.

## Exemple de disponibilité

Une suite est réservée du 10 au 12. Une arrivée le 11 crée un conflit, une arrivée le 12 est possible. Dans [ReservationRepository](src/Repository/ReservationRepository.php), les deux comparaisons de dates sont strictes et portent sur la même suite.

## Essai local

Copier `.env.example` dans `.env`. Générer un `APP_SECRET` aléatoire et définir `DATABASE_URL` pour une base MySQL de développement vide. Les migrations du cours utilisent la syntaxe MySQL. Le service PostgreSQL du fichier Compose est indépendant et demande son propre `POSTGRES_PASSWORD`.

```sh
composer install
php bin/console doctrine:migrations:migrate
symfony server:start
```

Pour les données de démonstration, les variables `DEMO_ADMIN_PASSWORD` et `DEMO_MANAGER_PASSWORD` permettent de choisir des mots de passe locaux distincts. En leur absence, les mots de passe sont générés aléatoirement.
