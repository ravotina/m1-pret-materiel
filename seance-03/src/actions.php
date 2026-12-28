<?php
function action_accueil(): void
{
    echo "action_accueil";
}

function action_liste(): void
{
    echo "action_liste";
}

function action_detail($id): void
{
    echo "action_detail — id = " . (int) $id;
}

function action_formulaire(): void
{
    echo "action_formulaire";
}

function action_enregistrer(): void
{
    echo "action_enregistrer";
}

function action_retour($id): void
{
    echo "action_retour — id = " . (int) $id;
}