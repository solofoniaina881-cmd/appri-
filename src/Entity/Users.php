<?php

namespace App\Entity;
 
use App\Repository\UsersRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Vich\UploaderBundle\Mapping\Attribute as Vich;

#[Vich\Uploadable]
#[ORM\Entity(repositoryClass: UsersRepository::class)]
#[UniqueEntity(
    fields: ['EmailUser'],
    message: 'There is already an account with this EmailUser'
)]
class Users implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // ==========================================
    // INFORMATIONS PERSONNELLES
    // ==========================================

    #[ORM\Column(length: 255)]
    private ?string $Nom = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $Prenom = null;

    #[ORM\Column]
    private ?\DateTime $DateNaiss = null;

    #[ORM\Column(length: 100)]
    private ?string $LieuNaiss = null;

    #[ORM\Column(length: 50)]
    private ?string $VilleNais = null;

    // ==========================================
    // CARTE D'IDENTITE NATIONALE
    // ==========================================

    #[ORM\Column(length: 15, nullable: true)]
    private ?string $Cinusers = null;

    #[ORM\Column(length: 150)]
    private ?string $LieuCin = null;

    #[ORM\Column]
    private ?\DateTime $DateCin = null;

    #[ORM\Column]
    private ?\DateTime $DateDelivranceCin = null;

    // ==========================================
    // ADRESSE UTILISATEUR
    // ==========================================

    #[ORM\Column(length: 50)]
    private ?string $AdresseUser = null;

    #[ORM\Column(length: 100)]
    private ?string $VilleUser = null;

    #[ORM\Column(length: 100)]
    private ?string $DistrictUser = null;

    #[ORM\Column(length: 50)]
    private ?string $ArondisementUser = null;

    // ==========================================
    // PROFESSION ET PARENTS
    // ==========================================

    #[ORM\Column(length: 25)]
    private ?string $ProfessionUser = null;

    #[ORM\Column(length: 150)]
    private ?string $PereUser = null;

    #[ORM\Column(length: 150)]
    private ?string $MereUser = null;

    // ==========================================
    // DUPLICATA CIN
    // ==========================================

    #[ORM\Column]
    private ?bool $DuplicateCin = null;

    #[ORM\Column]
    private ?\DateTime $DateDuplicate = null;

    #[ORM\Column(length: 100)]
    private ?string $LieuDuplicateCin = null;

    // ==========================================
    // PHOTO UTILISATEUR - VICH UPLOADER
    // ==========================================

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $PhotoUser = null;

    #[Vich\UploadableField(
        mapping: 'users',
        fileNameProperty: 'PhotoUser'
    )]
    private ?File $imageFile = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTime $updatedAt = null;

    public function getPhotoUser(): ?string
    {
        return $this->PhotoUser;
    }

    public function setPhotoUser(?string $PhotoUser): static
    {
        $this->PhotoUser = $PhotoUser;
        return $this;
    }

    public function getImageFile(): ?File
    {
        return $this->imageFile;
    }

    public function setImageFile(?File $imageFile): static
    {
        $this->imageFile = $imageFile;

        if ($imageFile instanceof UploadedFile) {
            $this->updatedAt = new \DateTime();
        }

        return $this;
    }

    // ==========================================
    // SERIALISATION (correction de l'erreur UploadedFile)
    // ==========================================

    public function __serialize(): array
    {
        $data = get_object_vars($this);

        // On ne sérialise jamais le fichier uploadé (UploadedFile non sérialisable)
        unset($data['imageFile']);

        return $data;
    }

    public function __unserialize(array $data): void
    {
        foreach ($data as $key => $value) {
            if (property_exists($this, $key)) {
                $this->$key = $value;
            }
        }

        // Le fichier n'est pas conservé en session
        $this->imageFile = null;
    }

    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updatedAt;
    }

    // ==========================================
    // INFORMATIONS DE CONNEXION
    // ==========================================

    #[ORM\Column(length: 255, unique: true)]
    private ?string $EmailUser = null;

    #[ORM\Column(length: 255)]
    private ?string $ContactUser = null;

    #[ORM\Column(length: 255)]
    private ?string $Motpasse = null;

    #[ORM\Column(type: 'json')]
    private array $Roles = [];

    /**
     * @var Collection<int, Services>
     */
    #[ORM\OneToMany(targetEntity: Services::class, mappedBy: 'user')]
    private Collection $services;

    public function __construct()
    {
        $this->services = new ArrayCollection();
    }

    // ==========================================
    // AUTHENTIFICATION SYMFONY
    // ==========================================

    public function getUserIdentifier(): string
    {
        return (string) $this->EmailUser;
    }

    public function getPassword(): ?string
    {
        return $this->Motpasse;
    }

    public function eraseCredentials(): void
    {
        // Aucun champ temporaire sensible à effacer.
    }

    // ==========================================
    // IDENTIFIANT
    // ==========================================

    public function getId(): ?int
    {
        return $this->id;
    }

    // ==========================================
    // NOM ET PRENOM
    // ==========================================

    public function getNom(): ?string
    {
        return $this->Nom;
    }

    public function setNom(string $Nom): static
    {
        $this->Nom = $Nom;
        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->Prenom;
    }

    public function setPrenom(?string $Prenom): static
    {
        $this->Prenom = $Prenom;
        return $this;
    }

    // ==========================================
    // DATE ET LIEU DE NAISSANCE
    // ==========================================

    public function getDateNaiss(): ?\DateTime
    {
        return $this->DateNaiss;
    }

    public function setDateNaiss(?\DateTime $DateNaiss): static
    {
        $this->DateNaiss = $DateNaiss;
        return $this;
    }

    public function getLieuNaiss(): ?string
    {
        return $this->LieuNaiss;
    }

    public function setLieuNaiss(string $LieuNaiss): static
    {
        $this->LieuNaiss = $LieuNaiss;
        return $this;
    }

    public function getVilleNais(): ?string
    {
        return $this->VilleNais;
    }

    public function setVilleNais(string $VilleNais): static
    {
        $this->VilleNais = $VilleNais;
        return $this;
    }

    // ==========================================
    // CARTE D'IDENTITE NATIONALE
    // ==========================================

    public function getCinusers(): ?string
    {
        return $this->Cinusers;
    }

    public function setCinusers(?string $Cinusers): static
    {
        $this->Cinusers = $Cinusers;
        return $this;
    }

    public function getLieuCin(): ?string
    {
        return $this->LieuCin;
    }

    public function setLieuCin(string $LieuCin): static
    {
        $this->LieuCin = $LieuCin;
        return $this;
    }

    public function getDateCin(): ?\DateTime
    {
        return $this->DateCin;
    }

    public function setDateCin(?\DateTime $DateCin): static
    {
        $this->DateCin = $DateCin;
        return $this;
    }

    public function getDateDelivranceCin(): ?\DateTime
    {
        return $this->DateDelivranceCin;
    }

    public function setDateDelivranceCin(?\DateTime $DateDelivranceCin): static
    {
        $this->DateDelivranceCin = $DateDelivranceCin;
        return $this;
    }

    // ==========================================
    // ADRESSE UTILISATEUR
    // ==========================================

    public function getAdresseUser(): ?string
    {
        return $this->AdresseUser;
    }

    public function setAdresseUser(string $AdresseUser): static
    {
        $this->AdresseUser = $AdresseUser;
        return $this;
    }

    public function getVilleUser(): ?string
    {
        return $this->VilleUser;
    }

    public function setVilleUser(string $VilleUser): static
    {
        $this->VilleUser = $VilleUser;
        return $this;
    }

    public function getDistrictUser(): ?string
    {
        return $this->DistrictUser;
    }

    public function setDistrictUser(string $DistrictUser): static
    {
        $this->DistrictUser = $DistrictUser;
        return $this;
    }

    public function getArondisementUser(): ?string
    {
        return $this->ArondisementUser;
    }

    public function setArondisementUser(string $ArondisementUser): static
    {
        $this->ArondisementUser = $ArondisementUser;
        return $this;
    }

    // ==========================================
    // PROFESSION ET PARENTS
    // ==========================================

    public function getProfessionUser(): ?string
    {
        return $this->ProfessionUser;
    }

    public function setProfessionUser(string $ProfessionUser): static
    {
        $this->ProfessionUser = $ProfessionUser;
        return $this;
    }

    public function getPereUser(): ?string
    {
        return $this->PereUser;
    }

    public function setPereUser(string $PereUser): static
    {
        $this->PereUser = $PereUser;
        return $this;
    }

    public function getMereUser(): ?string
    {
        return $this->MereUser;
    }

    public function setMereUser(string $MereUser): static
    {
        $this->MereUser = $MereUser;
        return $this;
    }

    // ==========================================
    // DUPLICATA CIN
    // ==========================================

    public function isDuplicateCin(): ?bool
    {
        return $this->DuplicateCin;
    }

    public function setDuplicateCin(?bool $DuplicateCin): static
    {
        $this->DuplicateCin = $DuplicateCin;
        return $this;
    }

    public function getDateDuplicate(): ?\DateTime
    {
        return $this->DateDuplicate;
    }

    public function setDateDuplicate(?\DateTime $DateDuplicate): static
    {
        $this->DateDuplicate = $DateDuplicate;
        return $this;
    }

    public function getLieuDuplicateCin(): ?string
    {
        return $this->LieuDuplicateCin;
    }

    public function setLieuDuplicateCin(string $LieuDuplicateCin): static
    {
        $this->LieuDuplicateCin = $LieuDuplicateCin;
        return $this;
    }

    // ==========================================
    // EMAIL UTILISATEUR
    // ==========================================

    public function getEmailUser(): ?string
    {
        return $this->EmailUser;
    }

    public function setEmailUser(string $EmailUser): static
    {
        $this->EmailUser = $EmailUser;
        return $this;
    }

    // ==========================================
    // CONTACT UTILISATEUR
    // ==========================================

    public function getContactUser(): ?string
    {
        return $this->ContactUser;
    }

    public function setContactUser(string $ContactUser): static
    {
        $this->ContactUser = $ContactUser;
        return $this;
    }

    // ==========================================
    // MOT DE PASSE
    // ==========================================

    public function getMotpasse(): ?string
    {
        return $this->Motpasse;
    }

    public function setMotpasse(string $Motpasse): static
    {
        $this->Motpasse = $Motpasse;
        return $this;
    }

    // ==========================================
    // GESTION DES ROLES
    // ==========================================

    public function getRoles(): array
    {
        $roles = $this->Roles;
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    public function setRoles(array $Roles): static
    {
        $this->Roles = $Roles;

        return $this;
    }

    /**
     * @return Collection<int, Services>
     */
    public function getServices(): Collection
    {
        return $this->services;
    }

    public function addService(Services $service): static
    {
        if (!$this->services->contains($service)) {
            $this->services->add($service);
            $service->setUser($this);
        }

        return $this;
    }

    public function removeService(Services $service): static
    {
        if ($this->services->removeElement($service)) {
            // set the owning side to null (unless already changed)
            if ($service->getUser() === $this) {
                $service->setUser(null);
            }
        }

        return $this;
    }
}