<?php
namespace App\Contract;
interface InscriptionInterface{
public function isMineur(): bool;
}


// L'interface est placée dans App\Contract (logique pour un contrat).
// InscriptionInterface (nom clair, suffixe Interface est une convention courante).
// isMineur(): bool → Toute classe implémentant cette interface doit fournir cette méthode.