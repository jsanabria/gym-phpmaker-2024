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
 * Entity class for "Cuentas_Por_Pagar" table
 */
#[Entity]
#[Table(name: "Cuentas_Por_Pagar")]
class CuentasPorPagar extends AbstractEntity
{
    #[Id]
    #[Column(name: "Numero_CxP", type: "bigint", unique: true)]
    #[GeneratedValue]
    private string $numeroCxP;

    #[Column(name: "Numero_Documento", type: "bigint", nullable: true)]
    private ?string $numeroDocumento;

    #[Column(name: "Fecha", type: "date", nullable: true)]
    private ?DateTime $fecha;

    #[Column(name: "Hora", type: "time", nullable: true)]
    private ?DateTime $hora;

    #[Column(name: "Proveedor", type: "bigint", nullable: true)]
    private ?string $proveedor;

    #[Column(name: "Monto", type: "float", nullable: true)]
    private ?float $monto;

    #[Column(name: "Abonado", type: "float", nullable: true)]
    private ?float $abonado;

    #[Column(name: "Monto_Divisa", type: "float", nullable: true)]
    private ?float $montoDivisa;

    #[Column(name: "Abonado_Divisa", type: "float", nullable: true)]
    private ?float $abonadoDivisa;

    #[Column(name: "Cancelado", type: "boolean", nullable: true)]
    private ?bool $cancelado;

    #[Column(name: "Fecha_Cancelado", type: "datetime", nullable: true)]
    private ?DateTime $fechaCancelado;

    #[Column(name: "Nota", type: "string", nullable: true)]
    private ?string $nota;

    #[Column(name: "Anulado", type: "boolean", nullable: true)]
    private ?bool $anulado;

    #[Column(name: "ID_Entrada", type: "bigint", nullable: true)]
    private ?string $idEntrada;

    public function __construct()
    {
        $this->numeroDocumento = "0";
        $this->proveedor = "0";
        $this->monto = 0;
        $this->abonado = 0;
        $this->montoDivisa = 0;
        $this->abonadoDivisa = 0;
        $this->cancelado = false;
        $this->anulado = false;
        $this->idEntrada = "0";
    }

    public function getNumeroCxP(): string
    {
        return $this->numeroCxP;
    }

    public function setNumeroCxP(string $value): static
    {
        $this->numeroCxP = $value;
        return $this;
    }

    public function getNumeroDocumento(): ?string
    {
        return $this->numeroDocumento;
    }

    public function setNumeroDocumento(?string $value): static
    {
        $this->numeroDocumento = $value;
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

    public function getHora(): ?DateTime
    {
        return $this->hora;
    }

    public function setHora(?DateTime $value): static
    {
        $this->hora = $value;
        return $this;
    }

    public function getProveedor(): ?string
    {
        return $this->proveedor;
    }

    public function setProveedor(?string $value): static
    {
        $this->proveedor = $value;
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

    public function getAbonado(): ?float
    {
        return $this->abonado;
    }

    public function setAbonado(?float $value): static
    {
        $this->abonado = $value;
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

    public function getAbonadoDivisa(): ?float
    {
        return $this->abonadoDivisa;
    }

    public function setAbonadoDivisa(?float $value): static
    {
        $this->abonadoDivisa = $value;
        return $this;
    }

    public function getCancelado(): ?bool
    {
        return $this->cancelado;
    }

    public function setCancelado(?bool $value): static
    {
        $this->cancelado = $value;
        return $this;
    }

    public function getFechaCancelado(): ?DateTime
    {
        return $this->fechaCancelado;
    }

    public function setFechaCancelado(?DateTime $value): static
    {
        $this->fechaCancelado = $value;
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

    public function getAnulado(): ?bool
    {
        return $this->anulado;
    }

    public function setAnulado(?bool $value): static
    {
        $this->anulado = $value;
        return $this;
    }

    public function getIdEntrada(): ?string
    {
        return $this->idEntrada;
    }

    public function setIdEntrada(?string $value): static
    {
        $this->idEntrada = $value;
        return $this;
    }
}
