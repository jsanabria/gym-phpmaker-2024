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
 * Entity class for "Articulo" table
 */
#[Entity]
#[Table(name: "Articulo")]
class Articulo extends AbstractEntity
{
    #[Id]
    #[Column(name: "Id", type: "integer", unique: true)]
    #[GeneratedValue]
    private int $id;

    #[Column(name: "Codigo_de_Barra", type: "string", nullable: true)]
    private ?string $codigoDeBarra;

    #[Column(name: "Nombre", type: "string", nullable: true)]
    private ?string $nombre;

    #[Column(name: "Categoria", type: "string", nullable: true)]
    private ?string $categoria;

    #[Column(name: "De_Inventario", type: "boolean")]
    private bool $deInventario;

    #[Column(name: "Cantidad_en_Mano", type: "integer")]
    private int $cantidadEnMano;

    #[Column(name: "Costo", type: "decimal")]
    private string $costo;

    #[Column(name: "Precio", type: "decimal")]
    private string $precio;

    #[Column(name: "Alicuota", type: "decimal")]
    private string $alicuota;

    #[Column(name: "Activo", type: "boolean", nullable: true)]
    private ?bool $activo;

    public function __construct()
    {
        $this->deInventario = false;
        $this->cantidadEnMano = 0;
        $this->costo = "0.00";
        $this->precio = "0.00";
        $this->alicuota = "0.00";
        $this->activo = true;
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

    public function getCodigoDeBarra(): ?string
    {
        return HtmlDecode($this->codigoDeBarra);
    }

    public function setCodigoDeBarra(?string $value): static
    {
        $this->codigoDeBarra = RemoveXss($value);
        return $this;
    }

    public function getNombre(): ?string
    {
        return HtmlDecode($this->nombre);
    }

    public function setNombre(?string $value): static
    {
        $this->nombre = RemoveXss($value);
        return $this;
    }

    public function getCategoria(): ?string
    {
        return HtmlDecode($this->categoria);
    }

    public function setCategoria(?string $value): static
    {
        $this->categoria = RemoveXss($value);
        return $this;
    }

    public function getDeInventario(): bool
    {
        return $this->deInventario;
    }

    public function setDeInventario(bool $value): static
    {
        $this->deInventario = $value;
        return $this;
    }

    public function getCantidadEnMano(): int
    {
        return $this->cantidadEnMano;
    }

    public function setCantidadEnMano(int $value): static
    {
        $this->cantidadEnMano = $value;
        return $this;
    }

    public function getCosto(): string
    {
        return $this->costo;
    }

    public function setCosto(string $value): static
    {
        $this->costo = $value;
        return $this;
    }

    public function getPrecio(): string
    {
        return $this->precio;
    }

    public function setPrecio(string $value): static
    {
        $this->precio = $value;
        return $this;
    }

    public function getAlicuota(): string
    {
        return $this->alicuota;
    }

    public function setAlicuota(string $value): static
    {
        $this->alicuota = $value;
        return $this;
    }

    public function getActivo(): ?bool
    {
        return $this->activo;
    }

    public function setActivo(?bool $value): static
    {
        $this->activo = $value;
        return $this;
    }
}
