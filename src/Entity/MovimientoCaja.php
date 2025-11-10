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
 * Entity class for "Movimiento_Caja" table
 */
#[Entity]
#[Table(name: "Movimiento_Caja")]
class MovimientoCaja extends AbstractEntity
{
    #[Id]
    #[Column(name: "Numero_Movimiento", type: "bigint", unique: true)]
    #[GeneratedValue]
    private string $numeroMovimiento;

    #[Column(name: "Numero_Cobro_Pago", type: "bigint", nullable: true)]
    private ?string $numeroCobroPago;

    #[Column(name: "Tipo_Cuenta", type: "integer", nullable: true)]
    private ?int $tipoCuenta;

    #[Column(name: "Fecha", type: "date")]
    private DateTime $fecha;

    #[Column(name: "Hora", type: "time")]
    private DateTime $hora;

    #[Column(name: "Moneda", type: "string", nullable: true)]
    private ?string $moneda;

    #[Column(name: "Signo", type: "smallint", nullable: true)]
    private ?int $signo;

    #[Column(name: "Metodo_Pago", type: "smallint", nullable: true)]
    private ?int $metodoPago;

    #[Column(name: "Monto", type: "float", nullable: true)]
    private ?float $monto;

    #[Column(name: "Monto_Bs", type: "float", nullable: true)]
    private ?float $montoBs;

    #[Column(name: "Referencia", type: "string", nullable: true)]
    private ?string $referencia;

    #[Column(name: "Banco", type: "string", nullable: true)]
    private ?string $banco;

    #[Column(name: "Nota", type: "string", nullable: true)]
    private ?string $nota;

    #[Column(name: "Fecha_Registro", type: "datetime", nullable: true)]
    private ?DateTime $fechaRegistro;

    #[Column(name: "Usuario", type: "smallint", nullable: true)]
    private ?int $usuario;

    #[Column(name: "Anulado", type: "integer", nullable: true)]
    private ?int $anulado;

    #[Column(name: "ID_Pago_Contrato", type: "bigint", nullable: true)]
    private ?string $idPagoContrato;

    #[Column(name: "Tipo_Movimiento", type: "smallint", nullable: true)]
    private ?int $tipoMovimiento;

    #[Column(name: "Tasa_Moneda", type: "float", nullable: true)]
    private ?float $tasaMoneda;

    #[Column(name: "Monto_USD", type: "float", nullable: true)]
    private ?float $montoUsd;

    #[Column(name: "Tasa_USD", type: "float", nullable: true)]
    private ?float $tasaUsd;

    public function __construct()
    {
        $this->numeroCobroPago = "0";
        $this->tipoCuenta = 0;
        $this->signo = 1;
        $this->metodoPago = 0;
        $this->monto = 0;
        $this->montoBs = 0;
        $this->anulado = 0;
        $this->idPagoContrato = "0";
        $this->tipoMovimiento = 0;
        $this->tasaMoneda = 0;
        $this->montoUsd = 0;
        $this->tasaUsd = 0;
    }

    public function getNumeroMovimiento(): string
    {
        return $this->numeroMovimiento;
    }

    public function setNumeroMovimiento(string $value): static
    {
        $this->numeroMovimiento = $value;
        return $this;
    }

    public function getNumeroCobroPago(): ?string
    {
        return $this->numeroCobroPago;
    }

    public function setNumeroCobroPago(?string $value): static
    {
        $this->numeroCobroPago = $value;
        return $this;
    }

    public function getTipoCuenta(): ?int
    {
        return $this->tipoCuenta;
    }

    public function setTipoCuenta(?int $value): static
    {
        $this->tipoCuenta = $value;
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

    public function getMoneda(): ?string
    {
        return HtmlDecode($this->moneda);
    }

    public function setMoneda(?string $value): static
    {
        $this->moneda = RemoveXss($value);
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

    public function getMetodoPago(): ?int
    {
        return $this->metodoPago;
    }

    public function setMetodoPago(?int $value): static
    {
        $this->metodoPago = $value;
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

    public function getMontoBs(): ?float
    {
        return $this->montoBs;
    }

    public function setMontoBs(?float $value): static
    {
        $this->montoBs = $value;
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

    public function getBanco(): ?string
    {
        return HtmlDecode($this->banco);
    }

    public function setBanco(?string $value): static
    {
        $this->banco = RemoveXss($value);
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

    public function getFechaRegistro(): ?DateTime
    {
        return $this->fechaRegistro;
    }

    public function setFechaRegistro(?DateTime $value): static
    {
        $this->fechaRegistro = $value;
        return $this;
    }

    public function getUsuario(): ?int
    {
        return $this->usuario;
    }

    public function setUsuario(?int $value): static
    {
        $this->usuario = $value;
        return $this;
    }

    public function getAnulado(): ?int
    {
        return $this->anulado;
    }

    public function setAnulado(?int $value): static
    {
        $this->anulado = $value;
        return $this;
    }

    public function getIdPagoContrato(): ?string
    {
        return $this->idPagoContrato;
    }

    public function setIdPagoContrato(?string $value): static
    {
        $this->idPagoContrato = $value;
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

    public function getTasaMoneda(): ?float
    {
        return $this->tasaMoneda;
    }

    public function setTasaMoneda(?float $value): static
    {
        $this->tasaMoneda = $value;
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
}
