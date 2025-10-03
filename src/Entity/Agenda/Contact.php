<?php

namespace App\Entity\Agenda;

use App\Repository\Agenda\ContactRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ContactRepository::class)]
#[ORM\Table(name: 'contact')]
class Contact
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $name = null;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $lastname = null;

    #[ORM\Column(type: 'string', length: 255, unique: true)]
    private ?string $mail = null;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $password = null;

    #[ORM\OneToMany(mappedBy: 'contact', targetEntity: CList::class, orphanRemoval: true, cascade: ['persist'])]
    private Collection $clists;

    public function __construct()
    {
        $this->clists = new ArrayCollection();
    }

    // getters / setters

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getLastname(): ?string
    {
        return $this->lastname;
    }

    public function setLastname(string $lastname): self
    {
        $this->lastname = $lastname;
        return $this;
    }

    public function getMail(): ?string
    {
        return $this->mail;
    }

    public function setMail(string $mail): self
    {
        $this->mail = $mail;
        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;
        return $this;
    }

    /**
     * @return Collection|CList[]
     */
    public function getClists(): Collection
    {
        return $this->clists;
    }

    public function addClist(CList $clist): self
    {
        if (!$this->clists->contains($clist)) {
            $this->clists->add($clist);
            $clist->setContact($this);
        }

        return $this;
    }

    public function removeClist(CList $clist): self
    {
        if ($this->clists->removeElement($clist)) {
            if ($clist->getContact() === $this) {
                $clist->setContact(null);
            }
        }

        return $this;
    }
}
