<?php

namespace App\Enums;

enum StatutLivre: string
{
    case PROPOSE = 'propose';    // Vote en cours
    case APPROUVE = 'approuve';  // Livre du moment
    case LU = 'lu';              // Livre déjà lu
    case REFUSE = 'refuse';      // Rejeté par un vote unanime
}
