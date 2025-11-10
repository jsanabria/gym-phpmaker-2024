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
 * Entity class for "Entradas" table
 */
#[Entity]
#[Table(name: "Entradas")]
class Entrada extends AbstractEntity
{
    #[Id]
    #[Column(name: "Id", type: "integer", unique: true)]
    #[GeneratedValue]
    private int $id;

    #[Column(name: "Tipo_Documento", type: "string", nullable: true)]
    private ?string $tipoDocumento;

    #[Column(name: "Username", type: "string", nullable: true)]
    private ?string $username;

    #[Column(name: "Fecha", type: "datetime", nullable: true)]
    private ?DateTime $fecha;

    #[Column(name: "Proveedor", type: "integer", nullable: true)]
    private ?int $proveedor;

    #[Column(name: "Nro_Documento", type: "string", nullable: true)]
    private ?string $nroDocumento;

    #[Column(name: "Monto_Total", type: "decimal", nullable: true)]
    private ?string $montoTotal;

    #[Column(name: "Alicuota_IVA", type: "decimal", nullable: true)]
    private ?string $alicuotaIva;

    #[Column(name: "IVA", type: "decimal", nullable: true)]
    private ?string $iva;

    #[Column(name: "Total", type: "decimal", nullable: true)]
    private ?string $total;

    #[Column(name: "Moneda", type: "string", nullable: true)]
    private ?string $moneda;

    #[Column(name: "Tasa_Divisa", type: "float", nullable: true)]
    private ?float $tasaDivisa;

    #[Column(name: "Tasa_USD", type: "float", nullable: true)]
    private ?float $tasaUsd;

    #[Column(name: "Nota", type: "string", nullable: true)]
    private ?string $nota;

    #[Column(name: "Estatus", type: "string", nullable: true)]
    private ?string $estatus;

    #[Column(name: "Pagado", type: "boolean", nullable: true)]
    private ?bool $pagado;

    public function __construct()
    {
        $this->tasaDivisa = 0;
        $this->tasaUsd = 0;
        $this->estatus = "NUEVO";
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $value): static
    {
        $this->id = $value;
        return $this;
    }

    public function getTipoDocumento(): ?string
    {
        return HtmlDecode($this->tipoDocumento);
    }

    public function setTipoDocumento(?string $value): static
    {
        $this->tipoDocumento = RemoveXss($value);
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

    public function getFecha(): ?DateTime
    {
        return $this->fecha;
    }

    public function setFecha(?DateTime $value): static
    {
        $this->fecha = $value;
        return $this;
    }

    public function getProveedor(): ?int
    {
        return $this->proveedor;
    }

    public function setProveedor(?int $value): static
    {
        $this->proveedor = $value;
        return $this;
    }

    public function getNroDocumento(): ?string
    {
        return HtmlDecode($this->nroDocumento);
    }

    public function setNroDocumento(?string $value): static
    {
        $this->nroDocumento = RemoveXss($value);
        return $this;
    }

    public function getMontoTotal(): ?string
    {
        return $this->montoTotal;
    }

    public function setMontoTotal(?string $value): static
    {
        $this->montoTotal = $value;
        return $this;
    }

    public function getAlicuotaIva(): ?string
    {
        return $this->alicuotaIva;
    }

    public function setAlicuotaIva(?string $value): static
    {
        $this->alicuotaIva = $value;
        return $this;
    }

    public function getIva(): ?string
    {
        return $this->iva;
    }

    public function setIva(?string $value): static
    {
        $this->iva = $value;
        return $this;
    }

    public function getTotal(): ?string
    {
        return $this->total;
    }

    public function setTotal(?string $value): static
    {
        $this->total = $value;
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

    public function getTasaDivisa(): ?float
    {
        return $this->tasaDivisa;
    }

    public function setTasaDivisa(?float $value): static
    {
        $this->tasaDivisa = $value;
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

    public function getNota(): ?string
    {
        return HtmlDecode($this->nota);
    }

    public function setNota(?string $value): static
    {
        $this->nota = RemoveXss($value);
        return $this;
    }

    public function getEstatus(): ?string
    {
        return HtmlDecode($this->estatus);
    }

    public function setEstatus(?string $value): static
    {
        $this->estatus = RemoveXss($value);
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
