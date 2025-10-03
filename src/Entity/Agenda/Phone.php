<?php

namespace App\Entity\Agenda;

use App\Repository\Agenda\PhoneRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PhoneRepository::class)]
#[ORM\Table(name: 'phone')]
class Phone
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 50)]
    private ?string $number = null;

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    private ?string $type = null;

    #[ORM\ManyToOne(targetEntity: CList::class, inversedBy: 'phones')]
    #[ORM\JoinColumn(nullable: false)]
    private ?CList $clist = null;

    // getters / setters

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNumber(): ?string
    {
        return $this->number;
    }

    public function setNumber(string $number): self
    {
        $this->number = $number;
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getClist(): ?CList
    {
        return $this->clist;
    }

    public function setClist(?CList $clist): self
    {
        $this->clist = $clist;
        return $this;
    }
}
