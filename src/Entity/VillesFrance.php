<?php

namespace App\Entity;

use App\Repository\VillesFranceRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VillesFranceRepository::class)]
class VillesFrance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 3, nullable: true)]
    private ?string $departement = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $slug = null;

    #[ORM\Column(length: 45, nullable: true)]
    private ?string $nom = null;

    #[ORM\Column(length: 45, nullable: true)]
    private ?string $nomSimple = null;

    #[ORM\Column(length: 45, nullable: true)]
    private ?string $nomReel = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $nomSoundex = null;

    #[ORM\Column(length: 22, nullable: true)]
    private ?string $nomMetaphone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codePostal = null;

    #[ORM\Column(length: 3, nullable: true)]
    private ?string $commune = null;

    #[ORM\Column(length: 5)]
    private ?string $codeCommune = null;

    #[ORM\Column(nullable: true)]
    private ?int $arrondissement = null;

    #[ORM\Column(length: 4, nullable: true)]
    private ?string $canton = null;

    #[ORM\Column(nullable: true)]
    private ?int $amdi = null;

    #[ORM\Column(nullable: true)]
    private ?int $population2010 = null;

    #[ORM\Column(nullable: true)]
    private ?int $population1999 = null;

    #[ORM\Column(nullable: true)]
    private ?int $population2012 = null;

    #[ORM\Column(nullable: true)]
    private ?int $densite2010 = null;

    #[ORM\Column(nullable: true)]
    private ?float $surface = null;

    #[ORM\Column(nullable: true)]
    private ?float $longitudeDeg = null;

    #[ORM\Column(nullable: true)]
    private ?float $latitudeDeg = null;

    #[ORM\Column(length: 9, nullable: true)]
    private ?string $longitudeGrd = null;

    #[ORM\Column(length: 8, nullable: true)]
    private ?string $latitudeGrd = null;

    #[ORM\Column(length: 9, nullable: true)]
    private ?string $longitudeDms = null;

    #[ORM\Column(length: 8, nullable: true)]
    private ?string $latitudeDms = null;

    #[ORM\Column(nullable: true)]
    private ?int $zmin = null;

    #[ORM\Column(nullable: true)]
    private ?int $zmax = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDepartement(): ?string
    {
        return $this->departement;
    }

    public function setDepartement(?string $departement): static
    {
        $this->departement = $departement;

        return $this;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(?string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getNomSimple(): ?string
    {
        return $this->nomSimple;
    }

    public function setNomSimple(?string $nomSimple): static
    {
        $this->nomSimple = $nomSimple;

        return $this;
    }

    public function getNomReel(): ?string
    {
        return $this->nomReel;
    }

    public function setNomReel(?string $nomReel): static
    {
        $this->nomReel = $nomReel;

        return $this;
    }

    public function getNomSoundex(): ?string
    {
        return $this->nomSoundex;
    }

    public function setNomSoundex(?string $nomSoundex): static
    {
        $this->nomSoundex = $nomSoundex;

        return $this;
    }

    public function getNomMetaphone(): ?string
    {
        return $this->nomMetaphone;
    }

    public function setNomMetaphone(?string $nomMetaphone): static
    {
        $this->nomMetaphone = $nomMetaphone;

        return $this;
    }

    public function getCodePostal(): ?string
    {
        return $this->codePostal;
    }

    public function setCodePostal(?string $codePostal): static
    {
        $this->codePostal = $codePostal;

        return $this;
    }

    public function getCommune(): ?string
    {
        return $this->commune;
    }

    public function setCommune(?string $commune): static
    {
        $this->commune = $commune;

        return $this;
    }

    public function getCodeCommune(): ?string
    {
        return $this->codeCommune;
    }

    public function setCodeCommune(string $codeCommune): static
    {
        $this->codeCommune = $codeCommune;

        return $this;
    }

    public function getArrondissement(): ?int
    {
        return $this->arrondissement;
    }

    public function setArrondissement(?int $arrondissement): static
    {
        $this->arrondissement = $arrondissement;

        return $this;
    }

    public function getCanton(): ?string
    {
        return $this->canton;
    }

    public function setCanton(?string $canton): static
    {
        $this->canton = $canton;

        return $this;
    }

    public function getAmdi(): ?int
    {
        return $this->amdi;
    }

    public function setAmdi(?int $amdi): static
    {
        $this->amdi = $amdi;

        return $this;
    }

    public function getPopulation2010(): ?int
    {
        return $this->population2010;
    }

    public function setPopulation2010(?int $population2010): static
    {
        $this->population2010 = $population2010;

        return $this;
    }

    public function getPopulation1999(): ?int
    {
        return $this->population1999;
    }

    public function setPopulation1999(?int $population1999): static
    {
        $this->population1999 = $population1999;

        return $this;
    }

    public function getPopulation2012(): ?int
    {
        return $this->population2012;
    }

    public function setPopulation2012(?int $population2012): static
    {
        $this->population2012 = $population2012;

        return $this;
    }

    public function getDensite2010(): ?int
    {
        return $this->densite2010;
    }

    public function setDensite2010(?int $densite2010): static
    {
        $this->densite2010 = $densite2010;

        return $this;
    }

    public function getSurface(): ?float
    {
        return $this->surface;
    }

    public function setSurface(?float $surface): static
    {
        $this->surface = $surface;

        return $this;
    }

    public function getLongitudeDeg(): ?float
    {
        return $this->longitudeDeg;
    }

    public function setLongitudeDeg(?float $longitudeDeg): static
    {
        $this->longitudeDeg = $longitudeDeg;

        return $this;
    }

    public function getLatitudeDeg(): ?float
    {
        return $this->latitudeDeg;
    }

    public function setLatitudeDeg(?float $latitudeDeg): static
    {
        $this->latitudeDeg = $latitudeDeg;

        return $this;
    }

    public function getLongitudeGrd(): ?string
    {
        return $this->longitudeGrd;
    }

    public function setLongitudeGrd(?string $longitudeGrd): static
    {
        $this->longitudeGrd = $longitudeGrd;

        return $this;
    }

    public function getLatitudeGrd(): ?string
    {
        return $this->latitudeGrd;
    }

    public function setLatitudeGrd(?string $latitudeGrd): static
    {
        $this->latitudeGrd = $latitudeGrd;

        return $this;
    }

    public function getLongitudeDms(): ?string
    {
        return $this->longitudeDms;
    }

    public function setLongitudeDms(?string $longitudeDms): static
    {
        $this->longitudeDms = $longitudeDms;

        return $this;
    }

    public function getLatitudeDms(): ?string
    {
        return $this->latitudeDms;
    }

    public function setLatitudeDms(?string $latitudeDms): static
    {
        $this->latitudeDms = $latitudeDms;

        return $this;
    }

    public function getZmin(): ?int
    {
        return $this->zmin;
    }

    public function setZmin(?int $zmin): static
    {
        $this->zmin = $zmin;

        return $this;
    }

    public function getZmax(): ?int
    {
        return $this->zmax;
    }

    public function setZmax(?int $zmax): static
    {
        $this->zmax = $zmax;

        return $this;
    }
}
