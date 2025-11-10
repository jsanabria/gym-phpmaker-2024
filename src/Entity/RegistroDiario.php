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
 * Entity class for "Registro_Diario" table
 */
#[Entity]
#[Table(name: "Registro_Diario")]
class RegistroDiario extends AbstractEntity
{
    #[Column(name: "Cliente", type: "bigint", nullable: true)]
    private ?string $cliente;

    #[Column(name: "Contrato", type: "bigint", nullable: true)]
    private ?string $contrato;

    #[Column(name: "Plan_Entrenamiento", type: "smallint", nullable: true)]
    private ?int $planEntrenamiento;

    #[Column(name: "Objetivo", type: "string", nullable: true)]
    private ?string $objetivo;

    #[Column(name: "Fecha", type: "date")]
    private DateTime $fecha;

    #[Column(name: "Hora", type: "time")]
    private DateTime $hora;

    #[Column(name: "Pago_Vencido", type: "boolean", nullable: true)]
    private ?bool $pagoVencido;

    #[Column(name: "Nota", type: "string", nullable: true)]
    private ?string $nota;

    #[Column(name: "Fecha_Creacion", type: "datetime", nullable: true)]
    private ?DateTime $fechaCreacion;

    #[Column(name: "Hora_Salida", type: "time", nullable: true)]
    private ?DateTime $horaSalida;

    #[Column(name: "Anulado", type: "boolean")]
    private bool $anulado;

    #[Id]
    #[Column(name: "Numero_Registro", type: "bigint", unique: true)]
    #[GeneratedValue]
    private string $numeroRegistro;

    public function __construct()
    {
        $this->planEntrenamiento = 0;
        $this->pagoVencido = false;
        $this->anulado = false;
    }

    public function getCliente(): ?string
    {
        return $this->cliente;
    }

    public function setCliente(?string $value): static
    {
        $this->cliente = $value;
        return $this;
    }

    public function getContrato(): ?string
    {
        return $this->contrato;
    }

    public function setContrato(?string $value): static
    {
        $this->contrato = $value;
        return $this;
    }

    public function getPlanEntrenamiento(): ?int
    {
        return $this->planEntrenamiento;
    }

    public function setPlanEntrenamiento(?int $value): static
    {
        $this->planEntrenamiento = $value;
        return $this;
    }

    public function getObjetivo(): ?string
    {
        return HtmlDecode($this->objetivo);
    }

    public function setObjetivo(?string $value): static
    {
        $this->objetivo = RemoveXss($value);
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

    public function getPagoVencido(): ?bool
    {
        return $this->pagoVencido;
    }

    public function setPagoVencido(?bool $value): static
    {
        $this->pagoVencido = $value;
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

    public function getFechaCreacion(): ?DateTime
    {
        return $this->fechaCreacion;
    }

    public function setFechaCreacion(?DateTime $value): static
    {
        $this->fechaCreacion = $value;
        return $this;
    }

    public function getHoraSalida(): ?DateTime
    {
        return $this->horaSalida;
    }

    public function setHoraSalida(?DateTime $value): static
    {
        $this->horaSalida = $value;
        return $this;
    }

    public function getAnulado(): bool
    {
        return $this->anulado;
    }

    public function setAnulado(bool $value): static
    {
        $this->anulado = $value;
        return $this;
    }

    public function getNumeroRegistro(): string
    {
        return $this->numeroRegistro;
    }

    public function setNumeroRegistro(string $value): static
    {
        $this->numeroRegistro = $value;
        return $this;
    }
}
