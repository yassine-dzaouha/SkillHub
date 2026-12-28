<?php

function validateFormation(array $d): array
{
    $errors = [];

    if (trim($d['title'] ?? '') === '') {
        $errors[] = "L'intitulé est obligatoire.";
    }
    if (trim($d['description'] ?? '') === '') {
        $errors[] = 'La description est obligatoire.';
    }
    if (!filter_var($d['category'] ?? '', FILTER_VALIDATE_INT)) {
        $errors[] = 'Choisissez une catégorie.';
    }
    if (!filter_var($d['formateur'] ?? '', FILTER_VALIDATE_INT)) {
        $errors[] = 'Choisissez un formateur.';
    }
    if (!in_array($d['level'] ?? '', ['Debutant', 'Intermediaire', 'Avance'], true)) {
        $errors[] = 'Niveau invalide.';
    }
    if (filter_var($d['duration'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        $errors[] = 'La durée doit être un entier positif.';
    }
    if (!is_numeric($d['price'] ?? '') || $d['price'] < 0) {
        $errors[] = 'Le prix doit être positif ou nul.';
    }
    if (strtotime($d['start_date'] ?? '') === false) {
        $errors[] = 'La date de début est invalide.';
    }
    if (filter_var($d['places'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        $errors[] = 'Le nombre de places doit être un entier positif.';
    }
    if (!filter_var($d['image_url'] ?? '', FILTER_VALIDATE_URL)
        || !preg_match('#^https?://#i', $d['image_url'])) {
        $errors[] = "L'URL de l'image doit commencer par http:// ou https://.";
    }
    if (!in_array($d['status'] ?? '', ['Disponible', 'Complet', 'Annule'], true)) {
        $errors[] = 'Statut invalide.';
    }

    return $errors;
}