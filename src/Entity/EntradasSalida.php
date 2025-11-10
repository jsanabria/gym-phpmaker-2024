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
 * Entity class for "Entradas_Salidas" table
 */
#[Entity]
#[Table(name: "Entradas_Salidas")]
class EntradasSalida extends AbstractEntity
{
    #[Id]
    #[Column(name: "Id", type: "bigint", unique: true)]
    #[GeneratedValue]
    private string $id;

    #[Column(name: "Tipo_Documento", type: "string", nullable: true)]
    private ?string $tipoDocumento;

    #[Column(name: "Id_Documento", type: "integer", nullable: true)]
    private ?int $idDocumento;

    #[Column(name: "Articulo", type: "integer", nullable: true)]
    private ?int $articulo;

    #[Column(name: "Cantidad_Movimiento", type: "decimal", nullable: true)]
    private ?string $cantidadMovimiento;

    #[Column(name: "Costo_Unidad", type: "decimal", nullable: true)]
    private ?string $costoUnidad;

    #[Column(name: "Costo", type: "decimal", nullable: true)]
    private ?string $costo;

    #[Column(name: "Precio_Unidad", type: "decimal", nullable: true)]
    private ?string $precioUnidad;

    #[Column(name: "Precio", type: "decimal", nullable: true)]
    private ?string $precio;

    #[Column(name: "Alicuota", type: "decimal", nullable: true)]
    private ?string $alicuota;

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $value): static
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

    public function getIdDocumento(): ?int
    {
        return $this->idDocumento;
    }

    public function setIdDocumento(?int $value): static
    {
        $this->idDocumento = $value;
        return $this;
    }

    public function getArticulo(): ?int
    {
        return $this->articulo;
    }

    public function setArticulo(?int $value): static
    {
        $this->articulo = $value;
        return $this;
    }

    public function getCantidadMovimiento(): ?string
    {
        return $this->cantidadMovimiento;
    }

    public function setCantidadMovimiento(?string $value): static
    {
        $this->cantidadMovimiento = $value;
        return $this;
    }

    public function getCostoUnidad(): ?string
    {
        return $this->costoUnidad;
    }

    public function setCostoUnidad(?string $value): static
    {
        $this->costoUnidad = $value;
        return $this;
    }

    public function getCosto(): ?string
    {
        return $this->costo;
    }

    public function setCosto(?string $value): static
    {
        $this->costo = $value;
        return $this;
    }

    public function getPrecioUnidad(): ?string
    {
        return $this->precioUnidad;
    }

    public function setPrecioUnidad(?string $value): static
    {
        $this->precioUnidad = $value;
        return $this;
    }

    public function getPrecio(): ?string
    {
        return $this->precio;
    }

    public function setPrecio(?string $value): static
    {
        $this->precio = $value;
        return $this;
    }

    public function getAlicuota(): ?string
    {
        return $this->alicuota;
    }

    public function setAlicuota(?string $value): static
    {
        $this->alicuota = $value;
        return $this;
    }
}
