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
 * Entity class for "Contrato_Pagos" table
 */
#[Entity]
#[Table(name: "Contrato_Pagos")]
class ContratoPago extends AbstractEntity
{
    #[Id]
    #[Column(name: "Id", type: "integer", unique: true)]
    #[GeneratedValue]
    private int $id;

    #[Column(name: "Contrato", type: "integer")]
    private int $contrato;

    #[Column(name: "Metodo_Pago", type: "smallint", nullable: true)]
    private ?int $metodoPago;

    #[Column(name: "Referencia", type: "string", nullable: true)]
    private ?string $referencia;

    #[Column(name: "Monto_Moneda", type: "decimal", nullable: true)]
    private ?string $montoMoneda;

    #[Column(name: "Moneda", type: "string", nullable: true)]
    private ?string $moneda;

    #[Column(name: "Tasa_Moneda", type: "decimal", nullable: true)]
    private ?string $tasaMoneda;

    #[Column(name: "Monto_Bs", type: "decimal", nullable: true)]
    private ?string $montoBs;

    #[Column(name: "Tasa_USD", type: "decimal", nullable: true)]
    private ?string $tasaUsd;

    #[Column(name: "Monto_USD", type: "decimal", nullable: true)]
    private ?string $montoUsd;

    #[Column(name: "Banco", type: "string", nullable: true)]
    private ?string $banco;

    #[Column(name: "Abono_Link_ID", type: "integer", nullable: true)]
    private ?int $abonoLinkId;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): static
    {
        $this->id = $value;
        return $this;
    }

    public function getContrato(): int
    {
        return $this->contrato;
    }

    public function setContrato(int $value): static
    {
        $this->contrato = $value;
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

    public function getBanco(): ?string
    {
        return HtmlDecode($this->banco);
    }

    public function setBanco(?string $value): static
    {
        $this->banco = RemoveXss($value);
        return $this;
    }

    public function getAbonoLinkId(): ?int
    {
        return $this->abonoLinkId;
    }

    public function setAbonoLinkId(?int $value): static
    {
        $this->abonoLinkId = $value;
        return $this;
    }
}
