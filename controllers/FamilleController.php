<?php
// prendre les infos de models 'famillecontroller' theke

require_once '../models/FamilleModel.php';

$familles = getFamilles();


require_once '../views/famille_view.php';
