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
 * Entity class for "Plan_Pago" table
 */
#[Entity]
#[Table(name: "Plan_Pago")]
class PlanPago extends AbstractEntity
{
    #[Id]
    #[Column(name: "Codigo", type: "integer", unique: true)]
    #[GeneratedValue]
    private int $codigo;

    #[Column(name: "Nombre", type: "string", nullable: true)]
    private ?string $nombre;

    #[Column(name: "Periocidad", type: "integer", nullable: true)]
    private ?int $periocidad;

    #[Column(name: "Precio_Actual", type: "decimal", nullable: true)]
    private ?string $precioActual;

    #[Column(name: "Precio_Divisa", type: "decimal", nullable: true)]
    private ?string $precioDivisa;

    #[Column(name: "Tasa_Divisa", type: "decimal", nullable: true)]
    private ?string $tasaDivisa;

    #[Column(name: "Dia_Pago", type: "integer", nullable: true)]
    private ?int $diaPago;

    #[Column(name: "Suma_Periocidad", type: "integer", nullable: true)]
    private ?int $sumaPeriocidad;

    #[Column(name: "Fecha_Creacion", type: "datetime", nullable: true)]
    private ?DateTime $fechaCreacion;

    #[Column(name: "Anulado", type: "boolean", nullable: true)]
    private ?bool $anulado;

    public function __construct()
    {
        $this->precioActual = "0.00";
        $this->precioDivisa = "0.00";
        $this->tasaDivisa = "0.00";
        $this->diaPago = 0;
        $this->sumaPeriocidad = 0;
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

    public function getPeriocidad(): ?int
    {
        return $this->periocidad;
    }

    public function setPeriocidad(?int $value): static
    {
        $this->periocidad = $value;
        return $this;
    }

    public function getPrecioActual(): ?string
    {
        return $this->precioActual;
    }

    public function setPrecioActual(?string $value): static
    {
        $this->precioActual = $value;
        return $this;
    }

    public function getPrecioDivisa(): ?string
    {
        return $this->precioDivisa;
    }

    public function setPrecioDivisa(?string $value): static
    {
        $this->precioDivisa = $value;
        return $this;
    }

    public function getTasaDivisa(): ?string
    {
        return $this->tasaDivisa;
    }

    public function setTasaDivisa(?string $value): static
    {
        $this->tasaDivisa = $value;
        return $this;
    }

    public function getDiaPago(): ?int
    {
        return $this->diaPago;
    }

    public function setDiaPago(?int $value): static
    {
        $this->diaPago = $value;
        return $this;
    }

    public function getSumaPeriocidad(): ?int
    {
        return $this->sumaPeriocidad;
    }

    public function setSumaPeriocidad(?int $value): static
    {
        $this->sumaPeriocidad = $value;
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
