<?php

namespace App\Infrastructure\Persistence\Doctrine\Entity\External;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'medicamento')]
class Medicine
{
    #[ORM\Id]
    #[ORM\GeneratedValue('AUTO')]
    #[ORM\Column(name: 'idmedicamento', type: 'integer')]
    private ?int $id = null;
}
