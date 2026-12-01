<?php

function get_projets() {

    $fichier = __DIR__ . '/articles.json';

    if (!file_exists($fichier)) {
        return [];
    }

    $contenu_json = file_get_contents($fichier);

    $projets = json_decode($contenu_json, true);

    return is_array($projets) ? $projets : [];
}