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
 * Entity class for "Tasa_Cambio" table
 */
#[Entity]
#[Table(name: "Tasa_Cambio")]
class TasaCambio extends AbstractEntity
{
    #[Id]
    #[Column(name: "Codigo", type: "integer", unique: true)]
    #[GeneratedValue]
    private int $codigo;

    #[Column(name: "Moneda", type: "string")]
    private string $moneda;

    #[Column(name: "Fecha", type: "date")]
    private DateTime $fecha;

    #[Column(name: "Hora", type: "time")]
    private DateTime $hora;

    #[Column(name: "Tasa", type: "decimal", nullable: true)]
    private ?string $tasa;

    #[Column(name: "Fecha_Registro", type: "datetime", nullable: true)]
    private ?DateTime $fechaRegistro;

    #[Column(name: "Anulado", type: "boolean", nullable: true)]
    private ?bool $anulado;

    public function __construct()
    {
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

    public function getMoneda(): string
    {
        return HtmlDecode($this->moneda);
    }

    public function setMoneda(string $value): static
    {
        $this->moneda = RemoveXss($value);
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

    public function getTasa(): ?string
    {
        return $this->tasa;
    }

    public function setTasa(?string $value): static
    {
        $this->tasa = $value;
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
