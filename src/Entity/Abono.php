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
 * Entity class for "Abonos" table
 */
#[Entity]
#[Table(name: "Abonos")]
class Abono extends AbstractEntity
{
    #[Id]
    #[Column(name: "Id", type: "bigint", unique: true)]
    #[GeneratedValue]
    private string $id;

    #[Column(name: "Cliente", type: "integer", nullable: true)]
    private ?int $cliente;

    #[Column(name: "Fecha", type: "date", nullable: true)]
    private ?DateTime $fecha;

    #[Column(name: "Metodo_Pago", type: "string", nullable: true)]
    private ?string $metodoPago;

    #[Column(name: "Referencia", type: "string", nullable: true)]
    private ?string $referencia;

    #[Column(name: "Reverso", type: "string", nullable: true)]
    private ?string $reverso;

    #[Column(name: "Monto_Moneda", type: "decimal", nullable: true)]
    private ?string $montoMoneda;

    #[Column(name: "Moneda", type: "string", nullable: true)]
    private ?string $moneda;

    #[Column(name: "Tasa_Moneda", type: "decimal", nullable: true)]
    private ?string $tasaMoneda;

    #[Column(name: "Monto_bs", type: "decimal", nullable: true)]
    private ?string $montoBs;

    #[Column(name: "Tasa_usd", type: "decimal", nullable: true)]
    private ?string $tasaUsd;

    #[Column(name: "Monto_usd", type: "decimal", nullable: true)]
    private ?string $montoUsd;

    #[Column(name: "Saldo", type: "decimal", nullable: true)]
    private ?string $saldo;

    #[Column(name: "Nota", type: "string", nullable: true)]
    private ?string $nota;

    #[Column(name: "Username", type: "string", nullable: true)]
    private ?string $username;

    public function __construct()
    {
        $this->reverso = "N";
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

    public function getCliente(): ?int
    {
        return $this->cliente;
    }

    public function setCliente(?int $value): static
    {
        $this->cliente = $value;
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

    public function getMetodoPago(): ?string
    {
        return HtmlDecode($this->metodoPago);
    }

    public function setMetodoPago(?string $value): static
    {
        $this->metodoPago = RemoveXss($value);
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

    public function getReverso(): ?string
    {
        return $this->reverso;
    }

    public function setReverso(?string $value): static
    {
        if (!in_array($value, ["S", "N"])) {
            throw new \InvalidArgumentException("Invalid 'Reverso' value");
        }
        $this->reverso = $value;
        return $this;
    }

    public function getMontoMoneda(): ?string
    {
        return $this->montoMoneda;
    }

    public function setMontoMoneda(?string $value): static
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

    public function getTasaMoneda(): ?string
    {
        return $this->tasaMoneda;
    }

    public function setTasaMoneda(?string $value): static
    {
        $this->tasaMoneda = $value;
        return $this;
    }

    public function getMontoBs(): ?string
    {
        return $this->montoBs;
    }

    public function setMontoBs(?string $value): static
    {
        $this->montoBs = $value;
        return $this;
    }

    public function getTasaUsd(): ?string
    {
        return $this->tasaUsd;
    }

    public function setTasaUsd(?string $value): static
    {
        $this->tasaUsd = $value;
        return $this;
    }

    public function getMontoUsd(): ?string
    {
        return $this->montoUsd;
    }

    public function setMontoUsd(?string $value): static
    {
        $this->montoUsd = $value;
        return $this;
    }

    public function getSaldo(): ?string
    {
        return $this->saldo;
    }

    public function setSaldo(?string $value): static
    {
        $this->saldo = $value;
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

    public function getUsername(): ?string
    {
        return HtmlDecode($this->username);
    }

    public function setUsername(?string $value): static
    {
        $this->username = RemoveXss($value);
        return $this;
    }
}
