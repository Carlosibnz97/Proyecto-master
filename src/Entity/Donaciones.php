<?php

namespace App\Entity;

use App\Repository\DonacionesRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DonacionesRepository::class)]
class Donaciones
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    #[Assert\Range(min: 1, max: 1000)]
    private ?int $Cantidad = null;

    #[ORM\Column]
    private ?bool $Aceptado = null;

    #[ORM\ManyToOne(inversedBy: 'donaciones')]
    private ?Proyectos $Destino = null;

    #[ORM\ManyToOne(inversedBy: 'donaciones')]
    private ?User $donante = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCantidad(): ?int
    {
        return $this->Cantidad;
    }

    public function setCantidad(int $Cantidad)
    {
        $this->Cantidad = $Cantidad;

        return $this;
    }

    public function isAceptado(): ?bool
    {
        return $this->Aceptado;
    }

    public function setAceptado(bool $Aceptado): self
    {
        $this->Aceptado = $Aceptado;

        return $this;
    }

    public function getDestino(): ?Proyectos
    {
        return $this->Destino;
    }

    public function setDestino(?Proyectos $Destino): self
    {
        $this->Destino = $Destino;

        return $this;
    }

    public function getDonante(): ?User
    {
        return $this->donante;
    }

    public function setDonante(?User $donante): self
    {
        $this->donante = $donante;

        return $this;
    }

}
