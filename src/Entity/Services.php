<?php

namespace App\Entity;

use App\Repository\ServicesRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ServicesRepository::class)]
class Services
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nomService = null;

    #[ORM\Column(length: 50)]
    private ?string $typeService = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $descriptionService = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $prixService = null;

    #[ORM\Column(length: 255)]
    private ?string $imageService = null;

    #[ORM\Column]
    private ?bool $disponibiliteService = null;

    #[ORM\Column(length: 25)]
    private ?string $statusService = null;

    #[ORM\ManyToOne(inversedBy: 'services')]
    private ?Users $user = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomService(): ?string
    {
        return $this->nomService;
    }

    public function setNomService(string $nomService): static
    {
        $this->nomService = $nomService;

        return $this;
    }

    public function getTypeService(): ?string
    {
        return $this->typeService;
    }

    public function setTypeService(string $typeService): static
    {
        $this->typeService = $typeService;

        return $this;
    }

    public function getDescriptionService(): ?string
    {
        return $this->descriptionService;
    }

    public function setDescriptionService(string $descriptionService): static
    {
        $this->descriptionService = $descriptionService;

        return $this;
    }

    public function getPrixService(): ?string
    {
        return $this->prixService;
    }

    public function setPrixService(string $prixService): static
    {
        $this->prixService = $prixService;

        return $this;
    }

    public function getImageService(): ?string
    {
        return $this->imageService;
    }

    public function setImageService(string $imageService): static
    {
        $this->imageService = $imageService;

        return $this;
    }

    public function isDisponibiliteService(): ?bool
    {
        return $this->disponibiliteService;
    }

    public function setDisponibiliteService(bool $disponibiliteService): static
    {
        $this->disponibiliteService = $disponibiliteService;

        return $this;
    }

    public function getStatusService(): ?string
    {
        return $this->statusService;
    }

    public function setStatusService(string $statusService): static
    {
        $this->statusService = $statusService;

        return $this;
    }

    public function getUser(): ?Users
    {
        return $this->user;
    }

    public function setUser(?Users $user): static
    {
        $this->user = $user;

        return $this;
    }
}
