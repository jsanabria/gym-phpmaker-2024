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
 * Entity class for "Pais_Origen" table
 */
#[Entity]
#[Table(name: "Pais_Origen")]
class PaisOrigen extends AbstractEntity
{
    #[Id]
    #[Column(name: "Codigo", type: "integer", unique: true)]
    #[GeneratedValue]
    private int $codigo;

    #[Column(name: "Nombre", type: "string", nullable: true)]
    private ?string $nombre;

    #[Column(name: "Iniciales", type: "string", nullable: true)]
    private ?string $iniciales;

    #[Column(name: "Anulado", type: "boolean", nullable: true)]
    private ?bool $anulado;

    public function __construct()
    {
        $this->iniciales = "VEN";
        $this->anulado = false;
    }

    public function getCodigo(): int
    {
        return $this->codigo;
    }

    public function setCodigo(int $value): static
    {
        $this->codigo = $value;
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

    public function getIniciales(): ?string
    {
        return HtmlDecode($this->iniciales);
    }

    public function setIniciales(?string $value): static
    {
        $this->iniciales = RemoveXss($value);
        return $this;
    }

    public function getAnulado(): ?bool
    {
        return $this->anulado;
    }

    public function setAnulado(?bool $value): static
    {
        $this->anulado = $value;
        return $this;
    }
}
