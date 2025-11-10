<?php

namespace PHPMaker2024\Gym\Entity;

use DateTime;
use DateTimeImmutable;
use DateInterval;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Table;
use Doctrine\ORM\Mapping\SequenceGenerator;
use Doctrine\DBAL\Types\Types;
use PHPMaker2024\Gym\AbstractEntity;
use PHPMaker2024\Gym\AdvancedSecurity;
use PHPMaker2024\Gym\UserProfile;
use function PHPMaker2024\Gym\Config;
use function PHPMaker2024\Gym\EntityManager;
use function PHPMaker2024\Gym\RemoveXss;
use function PHPMaker2024\Gym\HtmlDecode;
use function PHPMaker2024\Gym\EncryptPassword;

/**
 * Entity class for "Proveedor" table
 */
#[Entity]
#[Table(name: "Proveedor")]
class Proveedor extends AbstractEntity
{
    #[Column(name: "Tipo", type: "string", nullable: true)]
    private ?string $tipo;

    #[Column(name: "Rif", type: "decimal", nullable: true)]
    private ?string $rif;

    #[Column(name: "Nombre", type: "string", nullable: true)]
    private ?string $nombre;

    #[Column(name: "Direccion", type: "string", nullable: true)]
    private ?string $direccion;

    #[Column(name: "Telefono", type: "string", nullable: true)]
    private ?string $telefono;

    #[Column(name: "Telefono2", type: "string", nullable: true)]
    private ?string $telefono2;

    #[Column(name: "Fecha_Creacion", type: "datetime", nullable: true)]
    private ?DateTime $fechaCreacion;

    #[Column(name: "Activo", type: "boolean", nullable: true)]
    private ?bool $activo;

    #[Id]
    #[Column(name: "Row_ID", type: "bigint", unique: true)]
    #[GeneratedValue]
    private string $rowId;

    public function getTipo(): ?string
    {
        return HtmlDecode($this->tipo);
    }

    public function setTipo(?string $value): static
    {
        $this->tipo = RemoveXss($value);
        return $this;
    }

    public function getRif(): ?string
    {
        return $this->rif;
    }

    public function setRif(?string $value): static
    {
        $this->rif = $value;
        return $this;
    }

    public function getNombre(): ?string
    {
        return HtmlDecode($this->nombre);
    }

    public function setNombre(?string $value): static
    {
        $this->nombre = RemoveXss($value);
        return $this;
    }

    public function getDireccion(): ?string
    {
        return HtmlDecode($this->direccion);
    }

    public function setDireccion(?string $value): static
    {
        $this->direccion = RemoveXss($value);
        return $this;
    }

    public function getTelefono(): ?string
    {
        return HtmlDecode($this->telefono);
    }

    public function setTelefono(?string $value): static
    {
        $this->telefono = RemoveXss($value);
        return $this;
    }

    public function getTelefono2(): ?string
    {
        return HtmlDecode($this->telefono2);
    }

    public function setTelefono2(?string $value): static
    {
        $this->telefono2 = RemoveXss($value);
        return $this;
    }

    public function getFechaCreacion(): ?DateTime
    {
        return $this->fechaCreacion;
    }

    public function setFechaCreacion(?DateTime $value): static
    {
        $this->fechaCreacion = $value;
        return $this;
    }

    public function getActivo(): ?bool
    {
        return $this->activo;
    }

    public function setActivo(?bool $value): static
    {
        $this->activo = $value;
        return $this;
    }

    public function getRowId(): string
    {
        return $this->rowId;
    }

    public function setRowId(string $value): static
    {
        $this->rowId = $value;
        return $this;
    }
}
