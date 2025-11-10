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
 * Entity class for "Cuentas_Por_Cobrar" table
 */
#[Entity]
#[Table(name: "Cuentas_Por_Cobrar")]
class CuentasPorCobrar extends AbstractEntity
{
    #[Id]
    #[Column(name: "Numero_CxC", type: "bigint", unique: true)]
    #[GeneratedValue]
    private string $numeroCxC;

    #[Column(name: "Fecha", type: "date")]
    private DateTime $fecha;

    #[Column(name: "Hora", type: "time")]
    private DateTime $hora;

    #[Column(name: "Cliente", type: "bigint")]
    private string $cliente;

    #[Column(name: "Monto", type: "float")]
    private float $monto;

    #[Column(name: "Abonado", type: "float")]
    private float $abonado;

    #[Column(name: "Cancelado", type: "integer")]
    private int $cancelado;

    #[Column(name: "Fecha_Cancelado", type: "datetime")]
    private DateTime $fechaCancelado;

    #[Column(name: "Nota", type: "string", nullable: true)]
    private ?string $nota;

    #[Column(name: "Anulado", type: "integer")]
    private int $anulado;

    #[Column(name: "Numero_Contrato", type: "bigint")]
    private string $numeroContrato;

    #[Column(name: "Monto_Divisa", type: "float")]
    private float $montoDivisa;

    #[Column(name: "Abonado_Divisa", type: "float")]
    private float $abonadoDivisa;

    public function __construct()
    {
        $this->cliente = "0";
        $this->monto = 0;
        $this->abonado = 0;
        $this->cancelado = 0;
        $this->anulado = 0;
        $this->numeroContrato = "0";
        $this->montoDivisa = 0;
        $this->abonadoDivisa = 0;
    }

    public function getNumeroCxC(): string
    {
        return $this->numeroCxC;
    }

    public function setNumeroCxC(string $value): static
    {
        $this->numeroCxC = $value;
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

    public function getCliente(): string
    {
        return $this->cliente;
    }

    public function setCliente(string $value): static
    {
        $this->cliente = $value;
        return $this;
    }

    public function getMonto(): float
    {
        return $this->monto;
    }

    public function setMonto(float $value): static
    {
        $this->monto = $value;
        return $this;
    }

    public function getAbonado(): float
    {
        return $this->abonado;
    }

    public function setAbonado(float $value): static
    {
        $this->abonado = $value;
        return $this;
    }

    public function getCancelado(): int
    {
        return $this->cancelado;
    }

    public function setCancelado(int $value): static
    {
        $this->cancelado = $value;
        return $this;
    }

    public function getFechaCancelado(): DateTime
    {
        return $this->fechaCancelado;
    }

    public function setFechaCancelado(DateTime $value): static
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

    public function getAnulado(): int
    {
        return $this->anulado;
    }

    public function setAnulado(int $value): static
    {
        $this->anulado = $value;
        return $this;
    }

    public function getNumeroContrato(): string
    {
        return $this->numeroContrato;
    }

    public function setNumeroContrato(string $value): static
    {
        $this->numeroContrato = $value;
        return $this;
    }

    public function getMontoDivisa(): float
    {
        return $this->montoDivisa;
    }

    public function setMontoDivisa(float $value): static
    {
        $this->montoDivisa = $value;
        return $this;
    }

    public function getAbonadoDivisa(): float
    {
        return $this->abonadoDivisa;
    }

    public function setAbonadoDivisa(float $value): static
    {
        $this->abonadoDivisa = $value;
        return $this;
    }
}
