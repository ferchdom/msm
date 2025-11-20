<?php

namespace App\Infrastructure\Persistence\Doctrine\Entity\External;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity()]
#[ORM\Table(name: 'municipio')]
class Municipality
{
    #[ORM\Id]
    #[ORM\GeneratedValue('AUTO')]
    #[ORM\Column(name: 'idmunicipio', type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(name: 'codigo', type: 'string')]
    private string $code;

    #[ORM\Column(name: 'nombre', type: 'string')]
    private string $name;

    #[ORM\Column(name: 'codigodepartamento', type: 'string')]
    private string $departmentCode;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): Municipality
    {
        $this->code = $code;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): Municipality
    {
        $this->name = $name;
        return $this;
    }

    public function getDepartmentCode(): string
    {
        return $this->departmentCode;
    }

    public function setDepartmentCode(string $departmentCode): Municipality
    {
        $this->departmentCode = $departmentCode;
        return $this;
    }
}
