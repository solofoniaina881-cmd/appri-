<?php

namespace App\Entity;

use App\Repository\OffreRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OffreRepository::class)]
class Offre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nomOffre = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $detailOffre = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateDebut = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateFin = null;

    #[ORM\Column(length: 20)]
    private ?string $dureeOffre = null;

    #[ORM\Column]
    private ?int $capaciteMax = null;

    #[ORM\Column]
    private ?int $placesDisponibles = null;

    #[ORM\Column(length: 20)]
    private ?string $statusOffre = null;

    #[ORM\Column(length: 255)]
    private ?string $destinationOffre = null;

    #[ORM\ManyToOne(inversedBy: 'offres')]
    private ?Services $service = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomOffre(): ?string
    {
        return $this->nomOffre;
    }

    public function setNomOffre(string $nomOffre): static
    {
        $this->nomOffre = $nomOffre;

        return $this;
    }

    public function getDetailOffre(): ?string
    {
        return $this->detailOffre;
    }

    public function setDetailOffre(string $detailOffre): static
    {
        $this->detailOffre = $detailOffre;

        return $this;
    }

    public function getDateDebut(): ?\DateTime
    {
        return $this->dateDebut;
    }

    public function setDateDebut(\DateTime $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    public function getDateFin(): ?\DateTime
    {
        return $this->dateFin;
    }

    public function setDateFin(\DateTime $dateFin): static
    {
        $this->dateFin = $dateFin;

        return $this;
    }

    public function getDureeOffre(): ?string
    {
        return $this->dureeOffre;
    }

    public function setDureeOffre(string $dureeOffre): static
    {
        $this->dureeOffre = $dureeOffre;

        return $this;
    }

    public function getCapaciteMax(): ?int
    {
        return $this->capaciteMax;
    }

    public function setCapaciteMax(int $capaciteMax): static
    {
        $this->capaciteMax = $capaciteMax;

        return $this;
    }

    public function getPlacesDisponibles(): ?int
    {
        return $this->placesDisponibles;
    }

    public function setPlacesDisponibles(int $placesDisponibles): static
    {
        $this->placesDisponibles = $placesDisponibles;

        return $this;
    }

    public function getStatusOffre(): ?string
    {
        return $this->statusOffre;
    }

    public function setStatusOffre(string $statusOffre): static
    {
        $this->statusOffre = $statusOffre;

        return $this;
    }

    public function getDestinationOffre(): ?string
    {
        return $this->destinationOffre;
    }

    public function setDestinationOffre(string $destinationOffre): static
    {
        $this->destinationOffre = $destinationOffre;

        return $this;
    }

    public function getService(): ?Services
    {
        return $this->service;
    }

    public function setService(?Services $service): static
    {
        $this->service = $service;

        return $this;
    }
}