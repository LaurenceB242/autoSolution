<?php

namespace App\Entity;

use App\Repository\VoitureRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VoitureRepository::class)]
class Voiture
{   
 
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Veuillez renseigner la marque")]
    #[Assert\Length(min: 2, max: 255, minMessage: "La marque doit faire au moins 2 caractères", maxMessage: "La marque ne doit pas dépasser 255 caractères")]
    private ?string $marque = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: "Veuillez renseigner le modèle")]
    #[Assert\Length(min: 1, max: 255, maxMessage: "Le modèle ne doit pas dépasser 255 caractères")]
    private ?string $modele = null;

    #[ORM\Column(length: 255)]
    private ?string $imageCover = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez renseigner le kilométrage")]
    #[Assert\PositiveOrZero(message: "Le kilométrage ne peut pas être négatif")]
    private ?int $km = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    #[Assert\NotBlank(message: "Veuillez renseigner le prix")]
    #[Assert\Positive(message: "Le prix doit être supérieur à 0")]
    private ?string $prix = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez renseigner le nombre de propriétaires")]
    #[Assert\Range(min: 1, max:10,notInRangeMessage: "Le nombre de propriétaires doit être entre {{ min }} et {{ max }}")]
    private ?int $nbProprietaires = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez renseigner la cylindrée")]
    #[Assert\Positive(message: "La cylindrée doit être supérieure à 0")]
    private ?int $cylindre = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez renseigner la puissance")]
    #[Assert\Positive(message: "La puissance doit être supérieure à 0")]
    private ?int $puissance = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: "Veuillez choisir un carburant")]
    #[Assert\Choice(choices: ['Essence', 'Diesel', 'Hybride', 'Electrique'], message: "Carburant invalide")]
    private ?string $carburant = null;

    #[ORM\Column]
    #[Assert\NotBlank(message: "Veuillez renseigner l'année de mise en circulation")]
    #[Assert\Range(min: 1950, max: 2100, notInRangeMessage: "L'année doit être entre {{ min }} et {{ max }}")]
    private ?int $anneeCirculation = null;

    #[ORM\Column(length: 50)]
    #[Assert\NotBlank(message: "Veuillez choisir une transmission")]
    #[Assert\Choice(choices: ['Manuelle', 'Automatique'], message: "Transmission invalide")]
    private ?string $transmission = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: "Veuillez renseigner la description")]
    #[Assert\Length(min: 20, minMessage: "La description doit faire au moins 20 caractères")]
    private ?string $description = null;
   
    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: "Veuillez renseigner les options")]
    private ?string $options = null;

    /** 
     * Galerie est affecté à Collection
     * @var Collection<int, Galerie>
     */
    #[ORM\OneToMany(targetEntity: Galerie::class, mappedBy: 'voiture', orphanRemoval: true)]
    private Collection $galeries;

    public function __construct()
    {
        $this->galeries = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMarque(): ?string
    {
        return $this->marque;
    }

    public function setMarque(string $marque): static
    {
        $this->marque = $marque;

        return $this;
    }

    public function getModele(): ?string
    {
        return $this->modele;
    }

    public function setModele(string $modele): static
    {
        $this->modele = $modele;

        return $this;
    }

    public function getImageCover(): ?string
    {
        return $this->imageCover;
    }

    public function setImageCover(string $imageCover): static
    {
        $this->imageCover = $imageCover;

        return $this;
    }

    public function getKm(): ?int
    {
        return $this->km;
    }

    public function setKm(int $km): static
    {
        $this->km = $km;

        return $this;
    }

    public function getPrix(): ?string
    {
        return $this->prix;
    }

    public function setPrix(string $prix): static
    {
        $this->prix = $prix;

        return $this;
    }

    public function getNbProprietaires(): ?int
    {
        return $this->nbProprietaires;
    }

    public function setNbProprietaires(int $nbProprietaires): static
    {
        $this->nbProprietaires = $nbProprietaires;

        return $this;
    }

    public function getCylindre(): ?int
    {
        return $this->cylindre;
    }

    public function setCylindre(int $cylindre): static
    {
        $this->cylindre = $cylindre;

        return $this;
    }

    public function getPuissance(): ?int
    {
        return $this->puissance;
    }

    public function setPuissance(int $puissance): static
    {
        $this->puissance = $puissance;

        return $this;
    }

    public function getCarburant(): ?string
    {
        return $this->carburant;
    }

    public function setCarburant(string $carburant): static
    {
        $this->carburant = $carburant;

        return $this;
    }

    public function getAnneeCirculation(): ?int
    {
        return $this->anneeCirculation;
    }

    public function setAnneeCirculation(int $anneeCirculation): static
    {
        $this->anneeCirculation = $anneeCirculation;

        return $this;
    }

    public function getTransmission(): ?string
    {
        return $this->transmission;
    }

    public function setTransmission(string $transmission): static
    {
        $this->transmission = $transmission;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getOptions(): ?string
    {
        return $this->options;
    }

    public function setOptions(string $options): static
    {
        $this->options = $options;

        return $this;
    }

    /**
     * Retourne ma Galerie
     * @return Collection<int, Galerie>
     */
    public function getGaleries(): Collection
    {
        return $this->galeries;
    }

    public function addGalery(Galerie $galery): static
    {
        if (!$this->galeries->contains($galery)) {
            $this->galeries->add($galery);
            $galery->setVoiture($this);
        }

        return $this;
    }

    public function removeGalery(Galerie $galery): static
    {
        if ($this->galeries->removeElement($galery)) {
            if ($galery->getVoiture() === $this) {
                $galery->setVoiture(null);
            }
        }

        return $this;
    }
}
