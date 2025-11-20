<?php

namespace App\Infrastructure\Persistence\Doctrine\Entity\External;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'puntodispensacion')]
class Headquarter
{
    #[ORM\Id]
    #[ORM\GeneratedValue('AUTO')]
    #[ORM\Column(name: 'idpuntodispensacion', type: 'integer')]
    private ?int $id = null;
}
