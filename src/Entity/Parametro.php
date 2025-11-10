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
 * Entity class for "Parametros" table
 */
#[Entity]
#[Table(name: "Parametros")]
class Parametro extends AbstractEntity
{
    #[Id]
    #[Column(name: "Alerta_Vencimiento_Contrato", type: "smallint")]
    private int $alertaVencimientoContrato;

    #[Id]
    #[Column(name: "Alerta_Vencido_Contrato", type: "smallint")]
    private int $alertaVencidoContrato;

    public function __construct(int $alertaVencimientoContrato, int $alertaVencidoContrato)
    {
        $this->alertaVencimientoContrato = $alertaVencimientoContrato;
        $this->alertaVencidoContrato = $alertaVencidoContrato;
        $this->alertaVencimientoContrato = 3;
        $this->alertaVencidoContrato = 5;
    }

    public function getAlertaVencimientoContrato(): int
    {
        return $this->alertaVencimientoContrato;
    }

    public function setAlertaVencimientoContrato(int $value): static
    {
        $this->alertaVencimientoContrato = $value;
        return $this;
    }

    public function getAlertaVencidoContrato(): int
    {
        return $this->alertaVencidoContrato;
    }

    public function setAlertaVencidoContrato(int $value): static
    {
        $this->alertaVencidoContrato = $value;
        return $this;
    }
}
