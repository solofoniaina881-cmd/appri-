<?php

namespace App\Entity;

use App\Repository\FormationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Vich\UploaderBundle\Mapping\Attribute as Vich;

#[Vich\Uploadable]
#[ORM\Entity(repositoryClass: FormationRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Formation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 15)]
    private ?string $codeFormation = null;

    #[ORM\Column(length: 100)]
    private ?string $nomFormation = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $descriptionFormation = null;

    #[ORM\Column(length: 20)]
    private ?string $niveauFormation = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateDebutF = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateFinF = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $fraisFormation = null;

    #[ORM\Column(length: 50)]
    private ?string $typeFormation = null;

    #[ORM\Column(length: 100)]
    private ?string $dureeFormation = null;

    #[ORM\Column(length: 100)]
    private ?string $domaineFormation = null;

    #[ORM\Column]
    private ?int $capaciteMaxF = null;

    #[ORM\Column(length: 255)]
    private ?string $lieuFormation = null;

    #[ORM\Column(length: 255)]
    private ?string $imageFormation = null;

    // Gestion de l'image avec VichUploader
    #[Vich\UploadableField(
        mapping: 'formation',
        fileNameProperty: 'imageFormation'
    )]
    private ?File $imageFile = null;

    #[ORM\Column]
    private array $modePaiement = [];

    #[ORM\Column]
    private array $statusFormation = [];

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    // Date de modification pour VichUploader
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    // Relation : une formation possède plusieurs inscriptions.
    /**
     * @var Collection<int, Inscription>
     */
    #[ORM\OneToMany(
        mappedBy: 'formation',
        targetEntity: Inscription::class
    )]
    private Collection $inscriptions;

    public function __construct()
    {
        $this->inscriptions = new ArrayCollection();
    }

    // ID
    public function getId(): ?int
    {
        return $this->id;
    }

    // Code formation
    public function getCodeFormation(): ?string
    {
        return $this->codeFormation;
    }

    public function setCodeFormation(string $codeFormation): static
    {
        $this->codeFormation = $codeFormation;
        return $this;
    }

    // Nom formation
    public function getNomFormation(): ?string
    {
        return $this->nomFormation;
    }

    public function setNomFormation(string $nomFormation): static
    {
        $this->nomFormation = $nomFormation;
        return $this;
    }

    // Description
    public function getDescriptionFormation(): ?string
    {
        return $this->descriptionFormation;
    }

    public function setDescriptionFormation(string $descriptionFormation): static
    {
        $this->descriptionFormation = $descriptionFormation;
        return $this;
    }

    // Niveau
    public function getNiveauFormation(): ?string
    {
        return $this->niveauFormation;
    }

    public function setNiveauFormation(string $niveauFormation): static
    {
        $this->niveauFormation = $niveauFormation;
        return $this;
    }

    // Date début
    public function getDateDebutF(): ?\DateTime
    {
        return $this->dateDebutF;
    }

    public function setDateDebutF(\DateTime $dateDebutF): static
    {
        $this->dateDebutF = $dateDebutF;
        return $this;
    }

    // Date fin
    public function getDateFinF(): ?\DateTime
    {
        return $this->dateFinF;
    }

    public function setDateFinF(\DateTime $dateFinF): static
    {
        $this->dateFinF = $dateFinF;
        return $this;
    }

    // Frais formation
    public function getFraisFormation(): ?string
    {
        return $this->fraisFormation;
    }

    public function setFraisFormation(string $fraisFormation): static
    {
        $this->fraisFormation = $fraisFormation;
        return $this;
    }

    // Type formation
    public function getTypeFormation(): ?string
    {
        return $this->typeFormation;
    }

    public function setTypeFormation(string $typeFormation): static
    {
        $this->typeFormation = $typeFormation;
        return $this;
    }

    // Durée
    public function getDureeFormation(): ?string
    {
        return $this->dureeFormation;
    }

    public function setDureeFormation(string $dureeFormation): static
    {
        $this->dureeFormation = $dureeFormation;
        return $this;
    }

    // Domaine
    public function getDomaineFormation(): ?string
    {
        return $this->domaineFormation;
    }

    public function setDomaineFormation(string $domaineFormation): static
    {
        $this->domaineFormation = $domaineFormation;
        return $this;
    }

    // Capacité maximale
    public function getCapaciteMaxF(): ?int
    {
        return $this->capaciteMaxF;
    }

    public function setCapaciteMaxF(int $capaciteMaxF): static
    {
        $this->capaciteMaxF = $capaciteMaxF;
        return $this;
    }

    // Lieu
    public function getLieuFormation(): ?string
    {
        return $this->lieuFormation;
    }

    public function setLieuFormation(string $lieuFormation): static
    {
        $this->lieuFormation = $lieuFormation;
        return $this;
    }

    // Image
    public function getImageFormation(): ?string
    {
        return $this->imageFormation;
    }

    public function setImageFormation(?string $imageFormation): static
    {
        $this->imageFormation = $imageFormation;
        return $this;
    }

    // Fichier image
    public function getImageFile(): ?File
    {
        return $this->imageFile;
    }

    public function setImageFile(?File $imageFile): static
    {
        $this->imageFile = $imageFile;

        if ($imageFile instanceof UploadedFile) {
            $this->updatedAt = new \DateTimeImmutable();
        }

        return $this;
    }

    // Mode de paiement
    public function getModePaiement(): array
    {
        return $this->modePaiement;
    }

    public function setModePaiement(array $modePaiement): static
    {
        $this->modePaiement = $modePaiement;
        return $this;
    }

    // Statut formation
    public function getStatusFormation(): array
    {
        return $this->statusFormation;
    }

    public function setStatusFormation(array $statusFormation): static
    {
        $this->statusFormation = $statusFormation;
        return $this;
    }

    // Date de création
    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    // Date de modification
    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }

    // Attribution automatique de la date de création
    #[ORM\PrePersist]
    public function setCreatedAtAutomatically(): void
    {
        if ($this->createdAt === null) {
            $this->createdAt = new \DateTimeImmutable();
        }
    }

    // Relation avec Inscription

    /**
     * @return Collection<int, Inscription>
     */
    public function getInscriptions(): Collection
    {
        return $this->inscriptions;
    }

    public function addInscription(Inscription $inscription): static
    {
        if (!$this->inscriptions->contains($inscription)) {
            $this->inscriptions->add($inscription);
            $inscription->setFormation($this);
        }

        return $this;
    }

    public function removeInscription(Inscription $inscription): static
    {
        if ($this->inscriptions->removeElement($inscription)) {
            if ($inscription->getFormation() === $this) {
                $inscription->setFormation(null);
            }
        }

        return $this;
    }

    // Affichage du nom dans les listes Symfony
    public function __toString(): string
    {
        return $this->nomFormation ?? 'Formation';
    }
}
