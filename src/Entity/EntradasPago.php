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
 * Entity class for "Entradas_Pagos" table
 */
#[Entity]
#[Table(name: "Entradas_Pagos")]
class EntradasPago extends AbstractEntity
{
    #[Id]
    #[Column(name: "Id", type: "bigint", unique: true)]
    #[GeneratedValue]
    private string $id;

    #[Column(name: "Fecha", type: "date")]
    private DateTime $fecha;

    #[Column(name: "Hora", type: "time")]
    private DateTime $hora;

    #[Column(name: "Entrada", type: "bigint", nullable: true)]
    private ?string $entrada;

    #[Column(name: "Metodo_Pago", type: "integer", nullable: true)]
    private ?int $metodoPago;

    #[Column(name: "Referencia", type: "string", nullable: true)]
    private ?string $referencia;

    #[Column(name: "Monto_Moneda", type: "float", nullable: true)]
    private ?float $montoMoneda;

    #[Column(name: "Moneda", type: "string", nullable: true)]
    private ?string $moneda;

    #[Column(name: "Tasa_Moneda", type: "float", nullable: true)]
    private ?float $tasaMoneda;

    #[Column(name: "Monto_Bs", type: "float", nullable: true)]
    private ?float $montoBs;

    #[Column(name: "Tasa_USD", type: "float", nullable: true)]
    private ?float $tasaUsd;

    #[Column(name: "Monto_USD", type: "float", nullable: true)]
    private ?float $montoUsd;

    #[Column(name: "Banco", type: "string", nullable: true)]
    private ?string $banco;

    public function __construct()
    {
        $this->entrada = "0";
        $this->metodoPago = 0;
        $this->montoMoneda = 0;
        $this->tasaMoneda = 0;
        $this->montoBs = 0;
        $this->tasaUsd = 0;
        $this->montoUsd = 0;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $value): static
    {
        $this->id = $value;
        return $this;
    }

    public function getFecha(): DateTime
    {
        return $this->fecha;
    }

    public function setFecha(DateTime $value): static
    {
        $this->fecha = $value;
        return $this;
    }

    public function getHora(): DateTime
    {
        return $this->hora;
    }

    public function setHora(DateTime $value): static
    {
        $this->hora = $value;
        return $this;
    }

    public function getEntrada(): ?string
    {
        return $this->entrada;
    }

    public function setEntrada(?string $value): static
    {
        $this->entrada = $value;
        return $this;
    }

    public function getMetodoPago(): ?int
    {
        return $this->metodoPago;
    }

    public function setMetodoPago(?int $value): static
    {
        $this->metodoPago = $value;
        return $this;
    }

    public function getReferencia(): ?string
    {
        return HtmlDecode($this->referencia);
    }

    public function setReferencia(?string $value): static
    {
        $this->referencia = RemoveXss($value);
        return $this;
    }

    public function getMontoMoneda(): ?float
    {
        return $this->montoMoneda;
    }

    public function setMontoMoneda(?float $value): static
    {
        $this->montoMoneda = $value;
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

    public function getTasaMoneda(): ?float
    {
        return $this->tasaMoneda;
    }

    public function setTasaMoneda(?float $value): static
    {
        $this->tasaMoneda = $value;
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

    public function getTasaUsd(): ?float
    {
        return $this->tasaUsd;
    }

    public function setTasaUsd(?float $value): static
    {
        $this->tasaUsd = $value;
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

    public function getBanco(): ?string
    {
        return HtmlDecode($this->banco);
    }

    public function setBanco(?string $value): static
    {
        $this->banco = RemoveXss($value);
        return $this;
    }
}
