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
 * Entity class for "Cliente" table
 */
#[Entity]
#[Table(name: "Cliente")]
class Cliente extends AbstractEntity
{
    #[Column(name: "Cedula", type: "decimal", nullable: true)]
    private ?string $cedula;

    #[Column(name: "Nacionalidad", type: "string", nullable: true)]
    private ?string $nacionalidad;

    #[Column(name: "Pais_Origen", type: "integer", nullable: true)]
    private ?int $paisOrigen;

    #[Column(name: "Fecha_Nacimiento", type: "date", nullable: true)]
    private ?DateTime $fechaNacimiento;

    #[Column(name: "Sexo", type: "string", nullable: true)]
    private ?string $sexo;

    #[Column(name: "Nombre", type: "string", nullable: true)]
    private ?string $nombre;

    #[Column(name: "Apellido", type: "string", nullable: true)]
    private ?string $apellido;

    #[Column(name: "Direccion_Hab", type: "string", nullable: true)]
    private ?string $direccionHab;

    #[Column(name: "Telefono", type: "string", nullable: true)]
    private ?string $telefono;

    #[Column(name: "Telefono2", type: "string", nullable: true)]
    private ?string $telefono2;

    #[Column(name: "Peso_Inicial_Kilos", type: "decimal", nullable: true)]
    private ?string $pesoInicialKilos;

    #[Column(name: "Plan_Inicial", type: "integer", nullable: true)]
    private ?int $planInicial;

    #[Column(name: "Fecha_Inscripcion", type: "date", nullable: true)]
    private ?DateTime $fechaInscripcion;

    #[Column(name: "Fecha_Creacion", type: "datetime", nullable: true)]
    private ?DateTime $fechaCreacion;

    #[Column(name: "Objetivo", type: "string", nullable: true)]
    private ?string $objetivo;

    #[Column(name: "Activo", type: "boolean", nullable: true)]
    private ?bool $activo;

    #[Id]
    #[Column(name: "Row_ID", type: "bigint", unique: true)]
    #[GeneratedValue]
    private string $rowId;

    public function __construct()
    {
        $this->pesoInicialKilos = "0.00";
    }

    public function getCedula(): ?string
    {
        return $this->cedula;
    }

    public function setCedula(?string $value): static
    {
        $this->cedula = $value;
        return $this;
    }

    public function getNacionalidad(): ?string
    {
        return HtmlDecode($this->nacionalidad);
    }

    public function setNacionalidad(?string $value): static
    {
        $this->nacionalidad = RemoveXss($value);
        return $this;
    }

    public function getPaisOrigen(): ?int
    {
        return $this->paisOrigen;
    }

    public function setPaisOrigen(?int $value): static
    {
        $this->paisOrigen = $value;
        return $this;
    }

    public function getFechaNacimiento(): ?DateTime
    {
        return $this->fechaNacimiento;
    }

    public function setFechaNacimiento(?DateTime $value): static
    {
        $this->fechaNacimiento = $value;
        return $this;
    }

    public function getSexo(): ?string
    {
        return HtmlDecode($this->sexo);
    }

    public function setSexo(?string $value): static
    {
        $this->sexo = RemoveXss($value);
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

    public function getApellido(): ?string
    {
        return HtmlDecode($this->apellido);
    }

    public function setApellido(?string $value): static
    {
        $this->apellido = RemoveXss($value);
        return $this;
    }

    public function getDireccionHab(): ?string
    {
        return HtmlDecode($this->direccionHab);
    }

    public function setDireccionHab(?string $value): static
    {
        $this->direccionHab = RemoveXss($value);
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

    public function getPesoInicialKilos(): ?string
    {
        return $this->pesoInicialKilos;
    }

    public function setPesoInicialKilos(?string $value): static
    {
        $this->pesoInicialKilos = $value;
        return $this;
    }

    public function getPlanInicial(): ?int
    {
        return $this->planInicial;
    }

    public function setPlanInicial(?int $value): static
    {
        $this->planInicial = $value;
        return $this;
    }

    public function getFechaInscripcion(): ?DateTime
    {
        return $this->fechaInscripcion;
    }

    public function setFechaInscripcion(?DateTime $value): static
    {
        $this->fechaInscripcion = $value;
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

    public function getObjetivo(): ?string
    {
        return HtmlDecode($this->objetivo);
    }

    public function setObjetivo(?string $value): static
    {
        $this->objetivo = RemoveXss($value);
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
