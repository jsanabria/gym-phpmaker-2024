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
 * Entity class for "vista_cuadrecaja" table
 */
#[Entity]
#[Table(name: "vista_cuadrecaja")]
class VistaCuadrecaja extends AbstractEntity
{
    #[Column(name: "Fecha", type: "date", nullable: true)]
    private ?DateTime $fecha;

    #[Column(name: "Tipo_Movimiento", type: "smallint", nullable: true)]
    private ?int $tipoMovimiento;

    #[Column(name: "Nota", type: "string", nullable: true)]
    private ?string $nota;

    #[Column(name: "Metodo_Pago", type: "string", nullable: true)]
    private ?string $metodoPago;

    #[Column(name: "Monto", type: "float", nullable: true)]
    private ?float $monto;

    #[Column(name: "Moneda", type: "string", nullable: true)]
    private ?string $moneda;

    #[Column(name: "Monto_Bs", type: "float", nullable: true)]
    private ?float $montoBs;

    #[Column(name: "Monto_USD", type: "float", nullable: true)]
    private ?float $montoUsd;

    #[Column(name: "Tasa_USD", type: "float", nullable: true)]
    private ?float $tasaUsd;

    #[Column(name: "Signo", type: "smallint", nullable: true)]
    private ?int $signo;

    public function __construct()
    {
        $this->tipoMovimiento = 0;
        $this->monto = 0;
        $this->montoBs = 0;
        $this->montoUsd = 0;
        $this->tasaUsd = 0;
        $this->signo = 1;
    }

    public function getFecha(): ?DateTime
    {
        return $this->fecha;
    }

    public function setFecha(?DateTime $value): static
    {
        $this->fecha = $value;
        return $this;
    }

    public function getTipoMovimiento(): ?int
    {
        return $this->tipoMovimiento;
    }

    public function setTipoMovimiento(?int $value): static
    {
        $this->tipoMovimiento = $value;
        return $this;
    }

    public function getNota(): ?string
    {
        return HtmlDecode($this->nota);
    }

    public function setNota(?string $value): static
    {
        $this->nota = RemoveXss($value);
        return $this;
    }

    public function getMetodoPago(): ?string
    {
        return HtmlDecode($this->metodoPago);
    }

    public function setMetodoPago(?string $value): static
    {
        $this->metodoPago = RemoveXss($value);
        return $this;
    }

    public function getMonto(): ?float
    {
        return $this->monto;
    }

    public function setMonto(?float $value): static
    {
        $this->monto = $value;
        return $this;
    }

    public function getMoneda(): ?string
    {
        return HtmlDecode($this->moneda);
    }

    public function setMoneda(?string $value): static
    {
        $this->moneda = RemoveXss($value);
        return $this;
    }

    public function getMontoBs(): ?float
    {
        return $this->montoBs;
    }

    public function setMontoBs(?float $value): static
    {
        $this->montoBs = $value;
        return $this;
    }

    public function getMontoUsd(): ?float
    {
        return $this->montoUsd;
    }

    public function setMontoUsd(?float $value): static
    {
        $this->montoUsd = $value;
        return $this;
    }

    public function getTasaUsd(): ?float
    {
        return $this->tasaUsd;
    }

    public function setTasaUsd(?float $value): static
    {
        $this->tasaUsd = $value;
        return $this;
    }

    public function getSigno(): ?int
    {
        return $this->signo;
    }

    public function setSigno(?int $value): static
    {
        $this->signo = $value;
        return $this;
    }
}
