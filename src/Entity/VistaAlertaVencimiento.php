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
 * Entity class for "vista_alerta_vencimiento" table
 */
#[Entity]
#[Table(name: "vista_alerta_vencimiento")]
class VistaAlertaVencimiento extends AbstractEntity
{
    #[Column(name: "Row_ID", type: "bigint")]
    private string $rowId;

    #[Column(name: "Vence_en", type: "bigint", nullable: true)]
    private ?string $venceEn;

    #[Column(name: "Fecha_Vencimiento", type: "date", nullable: true)]
    private ?DateTime $fechaVencimiento;

    #[Column(name: "Nombre", type: "string", nullable: true)]
    private ?string $nombre;

    #[Column(name: "Tipo", type: "bigint")]
    private string $tipo;

    public function __construct()
    {
        $this->rowId = "0";
        $this->tipo = "0";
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

    public function getVenceEn(): ?string
    {
        return $this->venceEn;
    }

    public function setVenceEn(?string $value): static
    {
        $this->venceEn = $value;
        return $this;
    }

    public function getFechaVencimiento(): ?DateTime
    {
        return $this->fechaVencimiento;
    }

    public function setFechaVencimiento(?DateTime $value): static
    {
        $this->fechaVencimiento = $value;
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

    public function getTipo(): string
    {
        return $this->tipo;
    }

    public function setTipo(string $value): static
    {
        $this->tipo = $value;
        return $this;
    }
}
