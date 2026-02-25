<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[UniqueEntity(fields: ['email'], message: 'Ya hay una cuenta con este email')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(type: 'boolean')]
    private $isVerified = false;

    #[ORM\Column(length: 255)]
    private ?string $Nombre = null;

    #[ORM\Column(length: 255)]
    private ?string $Apellidos = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $Fecha_nacimiento = null;

    #[ORM\Column(nullable: true)]
    private ?int $Telefono = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $Direccion = null;

    #[ORM\Column(nullable: true)]
    private ?int $Codigo_postal = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $Provincia = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $Comunidad = null;

    #[ORM\OneToMany(mappedBy: 'creador', targetEntity: Proyectos::class)]
    private Collection $proyectos;

    #[ORM\OneToMany(mappedBy: 'Autor', targetEntity: Comentarios::class)]
    private Collection $comentarios;

    #[ORM\OneToMany(mappedBy: 'donante', targetEntity: Donaciones::class)]
    private Collection $donaciones;

    public function __construct()
    {
        $this->proyectos = new ArrayCollection();
        $this->comentarios = new ArrayCollection();
        $this->donaciones = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function setRoles(array $roles): self
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;

        return $this;
    }

    /**
     * @see UserInterface
     */
    public function eraseCredentials()
    {
        // If you store any temporary, sensitive data on the user, clear it here
        // $this->plainPassword = null;
    }

    public function isVerified(): bool
    {
        return $this->isVerified;
    }

    public function setIsVerified(bool $isVerified): self
    {
        $this->isVerified = $isVerified;

        return $this;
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

    public function getApellidos(): ?string
    {
        return $this->Apellidos;
    }

    public function setApellidos(string $Apellidos): self
    {
        $this->Apellidos = $Apellidos;

        return $this;
    }

    public function getFechaNacimiento(): ?\DateTimeInterface
    {
        return $this->Fecha_nacimiento;
    }

    public function setFechaNacimiento(\DateTimeInterface $Fecha_nacimiento): self
    {
        $this->Fecha_nacimiento = $Fecha_nacimiento;

        return $this;
    }

    public function getTelefono(): ?int
    {
        return $this->Telefono;
    }

    public function setTelefono(?int $Telefono): self
    {
        $this->Telefono = $Telefono;

        return $this;
    }

    public function getDireccion(): ?string
    {
        return $this->Direccion;
    }

    public function setDireccion(?string $Direccion): self
    {
        $this->Direccion = $Direccion;

        return $this;
    }

    public function getCodigoPostal(): ?int
    {
        return $this->Codigo_postal;
    }

    public function setCodigoPostal(?int $Codigo_postal): self
    {
        $this->Codigo_postal = $Codigo_postal;

        return $this;
    }

    public function getProvincia(): ?string
    {
        return $this->Provincia;
    }

    public function setProvincia(?string $Provincia): self
    {
        $this->Provincia = $Provincia;

        return $this;
    }

    public function getComunidad(): ?string
    {
        return $this->Comunidad;
    }

    public function setComunidad(?string $Comunidad): self
    {
        $this->Comunidad = $Comunidad;

        return $this;
    }

    /**
     * @return Collection<int, Proyectos>
     */
    public function getProyectos(): Collection
    {
        return $this->proyectos;
    }

    public function addProyecto(Proyectos $proyecto): self
    {
        if (!$this->proyectos->contains($proyecto)) {
            $this->proyectos->add($proyecto);
            $proyecto->setCreador($this);
        }

        return $this;
    }

    public function removeProyecto(Proyectos $proyecto): self
    {
        if ($this->proyectos->removeElement($proyecto)) {
            // set the owning side to null (unless already changed)
            if ($proyecto->getCreador() === $this) {
                $proyecto->setCreador(null);
            }
        }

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
            $comentario->setAutor($this);
        }

        return $this;
    }

    public function removeComentario(Comentarios $comentario): self
    {
        if ($this->comentarios->removeElement($comentario)) {
            // set the owning side to null (unless already changed)
            if ($comentario->getAutor() === $this) {
                $comentario->setAutor(null);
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
            $donacione->setDonante($this);
        }

        return $this;
    }

    public function removeDonacione(Donaciones $donacione): self
    {
        if ($this->donaciones->removeElement($donacione)) {
            // set the owning side to null (unless already changed)
            if ($donacione->getDonante() === $this) {
                $donacione->setDonante(null);
            }
        }

        return $this;
    }
}
