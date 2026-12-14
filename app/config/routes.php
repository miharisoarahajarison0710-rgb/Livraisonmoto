<?php

Flight::route('/', function() {
    echo "Bienvenue dans notre application Livraison Moto !";
});

Flight::route('/test', function() {
    echo "Flight fonctionne correctement !";
});

Flight::route('/test-db', function() {
    try {
        Flight::db()->query('SELECT 1');
        echo "Connexion à MySQL réussie !";
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
});