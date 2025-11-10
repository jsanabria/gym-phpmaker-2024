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
 * Entity class for "Contrato_Cliente" table
 */
#[Entity]
#[Table(name: "Contrato_Cliente")]
class ContratoCliente extends AbstractEntity
{
    #[Column(name: "Cliente", type: "bigint")]
    private string $cliente;

    #[Id]
    #[Column(name: "Contrato", type: "bigint", unique: true)]
    #[GeneratedValue]
    private string $contrato;

    #[Column(name: "Fecha", type: "date", nullable: true)]
    private ?DateTime $fecha;

    #[Column(name: "Plan_Pago", type: "smallint", nullable: true)]
    private ?int $planPago;

    #[Column(name: "Dias_Pagados", type: "smallint", nullable: true)]
    private ?int $diasPagados;

    #[Column(name: "Fecha_Vencimiento", type: "date", nullable: true)]
    private ?DateTime $fechaVencimiento;

    #[Column(name: "Fecha_Creacion", type: "datetime", nullable: true)]
    private ?DateTime $fechaCreacion;

    #[Column(name: "Monto_Bs", type: "float", nullable: true)]
    private ?float $montoBs;

    #[Column(name: "Monto_Divisa", type: "float", nullable: true)]
    private ?float $montoDivisa;

    #[Column(name: "Activo", type: "boolean", nullable: true)]
    private ?bool $activo;

    #[Column(name: "Pagado", type: "boolean", nullable: true)]
    private ?bool $pagado;

    public function __construct()
    {
        $this->cliente = "0";
        $this->diasPagados = 0;
        $this->montoBs = 0;
        $this->montoDivisa = 0;
        $this->activo = true;
        $this->pagado = false;
    }

    public function getCliente(): string
    {
        return $this->cliente;
    }

    public function setCliente(string $value): static
    {
        $this->cliente = $value;
        return $this;
    }

    public function getContrato(): string
    {
        return $this->contrato;
    }

    public function setContrato(string $value): static
    {
        $this->contrato = $value;
        return $this;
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

    public function getPlanPago(): ?int
    {
        return $this->planPago;
    }

    public function setPlanPago(?int $value): static
    {
        $this->planPago = $value;
        return $this;
    }

    public function getDiasPagados(): ?int
    {
        return $this->diasPagados;
    }

    public function setDiasPagados(?int $value): static
    {
        $this->diasPagados = $value;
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

    public function getFechaCreacion(): ?DateTime
    {
        return $this->fechaCreacion;
    }

    public function setFechaCreacion(?DateTime $value): static
    {
        $this->fechaCreacion = $value;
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

    public function getMontoDivisa(): ?float
    {
        return $this->montoDivisa;
    }

    public function setMontoDivisa(?float $value): static
    {
        $this->montoDivisa = $value;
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

    public function getPagado(): ?bool
    {
        return $this->pagado;
    }

    public function setPagado(?bool $value): static
    {
        $this->pagado = $value;
        return $this;
    }
}
