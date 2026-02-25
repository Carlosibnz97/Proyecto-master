<?php

namespace App\Entity;

use App\Repository\PagoRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PagoRepository::class)]
class Pago
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $Tarjeta = null;

    #[ORM\OneToOne(cascade: ['persist', 'remove'])]
    private ?donaciones $Donacion = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTarjeta(): ?int
    {
        return $this->Tarjeta;
    }

    public function setTarjeta(int $Tarjeta): self
    {
        $this->Tarjeta = $Tarjeta;

        return $this;
    }

    public function getDonacion(): ?donaciones
    {
        return $this->Donacion;
    }

    public function setDonacion(?donaciones $Donacion): self
    {
        $this->Donacion = $Donacion;

        return $this;
    }
}
