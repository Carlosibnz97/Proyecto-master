<?php

namespace App\Entity;

use App\Repository\ProyectosRepository;
use App\Entity\User;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProyectosRepository::class)]
class Proyectos
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $Nombre = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $Resumen = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $Descripcion = null;

    #[ORM\Column(length: 255)]
    private ?string $imagen = null;

    #[ORM\Column]
    private ?int $objetivo = null;

    #[ORM\Column(nullable: true)]
    private ?int $recaudado = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $fecha_fin = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $multimedia = null;

    #[ORM\ManyToOne(inversedBy: 'proyectos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?user $creador = null;

    #[ORM\OneToMany(mappedBy: 'Proyecto_destino', targetEntity: Comentarios::class)]
    private Collection $comentarios;

    #[ORM\OneToMany(mappedBy: 'Destino', targetEntity: Donaciones::class)]
    private Collection $donaciones;

    public function __construct()
    {
        $this->comentarios = new ArrayCollection();
        $this->donaciones = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): ?string
    {
        return $this->Nombre;
    }

    public function setNombre(string $Nombre): self
    {
        $this->Nombre = $Nombre;

        return $this;
    }

    public function getResumen(): ?string
    {
        return $this->Resumen;
    }

    public function setResumen(string $Resumen): self
    {
        $this->Resumen = $Resumen;

        return $this;
    }

    public function getDescripcion(): ?string
    {
        return $this->Descripcion;
    }

    public function setDescripcion(string $Descripcion): self
    {
        $this->Descripcion = $Descripcion;

        return $this;
    }

    public function getImagen(): ?string
    {
        return $this->imagen;
    }

    public function setImagen(string $imagen): self
    {
        $this->imagen = $imagen;

        return $this;
    }

    public function getObjetivo(): ?int
    {
        return $this->objetivo;
    }

    public function setObjetivo(int $objetivo): self
    {
        $this->objetivo = $objetivo;

        return $this;
    }

    public function getRecaudado(): ?int
    {
        return $this->recaudado;
    }

    public function setRecaudado(?int $recaudado): self
    {
        $this->recaudado = $recaudado;

        return $this;
    }

    public function getFechaFin(): ?\DateTimeInterface
    {
        return $this->fecha_fin;
    }

    public function setFechaFin(\DateTimeInterface $fecha_fin): self
    {
        $this->fecha_fin = $fecha_fin;

        return $this;
    }

    public function getMultimedia(): ?string
    {
        return $this->multimedia;
    }

    public function setMultimedia(?string $multimedia): self
    {
        $this->multimedia = $multimedia;

        return $this;
    }

    public function getCreador(): ?user
    {
        return $this->creador;
    }

    public function setCreador(?user $creador): self
    {
        $this->creador = $creador;

        return $this;
    }

    /**
     * @return Collection<int, Comentarios>
     */
    public function getComentarios(): Collection
    {
        return $this->comentarios;
    }

    public function addComentario(Comentarios $comentario): self
    {
        if (!$this->comentarios->contains($comentario)) {
            $this->comentarios->add($comentario);
            $comentario->setProyectoDestino($this);
        }

        return $this;
    }

    public function removeComentario(Comentarios $comentario): self
    {
        if ($this->comentarios->removeElement($comentario)) {
            // set the owning side to null (unless already changed)
            if ($comentario->getProyectoDestino() === $this) {
                $comentario->setProyectoDestino(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Donaciones>
     */
    public function getDonaciones(): Collection
    {
        return $this->donaciones;
    }

    public function addDonacione(Donaciones $donacione): self
    {
        if (!$this->donaciones->contains($donacione)) {
            $this->donaciones->add($donacione);
            $donacione->setDestino($this);
        }

        return $this;
    }

    public function removeDonacione(Donaciones $donacione): self
    {
        if ($this->donaciones->removeElement($donacione)) {
            // set the owning side to null (unless already changed)
            if ($donacione->getDestino() === $this) {
                $donacione->setDestino(null);
            }
        }

        return $this;
    }
}
