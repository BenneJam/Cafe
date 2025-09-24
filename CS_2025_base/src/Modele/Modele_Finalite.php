<?php

namespace App\Modele;

use App\Vue\Vue_ConsentementRGPD;
use App\Utilitaire\Singleton_ConnexionPDO;
use PDO;

class Modele_Finalite
{

    static function Finalite_DonneListe(): array
    {
        $connexionPDO = Singleton_ConnexionPDO::getInstance();
        $requetePreparee = $connexionPDO->prepare('SELECT * FROM `finalite`');
        $reponse = $requetePreparee->execute(); //$reponse boolean sur l'état de la requête
        return $requetePreparee->fetchAll(PDO::FETCH_ASSOC);
    }

    
}
