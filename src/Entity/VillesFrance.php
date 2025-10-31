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
    private ?string $nomsimple = null;

    #[ORM\Column(length: 45, nullable: true)]
    private ?string $nomreel = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $nomsoundex = null;

    #[ORM\Column(length: 22, nullable: true)]
    private ?string $nommetaphone = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $codepostal = null;

    #[ORM\Column(length: 3, nullable: true)]
    private ?string $commune = null;

    #[ORM\Column(length: 5)]
    private ?string $codecommune = null;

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
    private ?float $longitudedeg = null;

    #[ORM\Column(nullable: true)]
    private ?float $latitudedeg = null;

    #[ORM\Column(length: 9, nullable: true)]
    private ?string $longitudegrd = null;

    #[ORM\Column(length: 8, nullable: true)]
    private ?string $latitudegrd = null;

    #[ORM\Column(length: 9, nullable: true)]
    private ?string $longitudedms = null;

    #[ORM\Column(length: 8, nullable: true)]
    private ?string $latitudedms = null;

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

    public function getNomsimple(): ?string
    {
        return $this->nomsimple;
    }

    public function setNomsimple(?string $nomsimple): static
    {
        $this->nomsimple = $nomsimple;

        return $this;
    }

    public function getNomreel(): ?string
    {
        return $this->nomreel;
    }

    public function setNomreel(?string $nomreel): static
    {
        $this->nomreel = $nomreel;

        return $this;
    }

    public function getNomsoundex(): ?string
    {
        return $this->nomsoundex;
    }

    public function setNomsoundex(?string $nomsoundex): static
    {
        $this->nomsoundex = $nomsoundex;

        return $this;
    }

    public function getNommetaphone(): ?string
    {
        return $this->nommetaphone;
    }

    public function setNommetaphone(?string $nommetaphone): static
    {
        $this->nommetaphone = $nommetaphone;

        return $this;
    }

    public function getCodepostal(): ?string
    {
        return $this->codepostal;
    }

    public function setCodepostal(?string $codepostal): static
    {
        $this->codepostal = $codepostal;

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

    public function getCodecommune(): ?string
    {
        return $this->codecommune;
    }

    public function setCodecommune(string $codecommune): static
    {
        $this->codecommune = $codecommune;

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

    public function getLongitudedeg(): ?float
    {
        return $this->longitudedeg;
    }

    public function setLongitudedeg(?float $longitudedeg): static
    {
        $this->longitudedeg = $longitudedeg;

        return $this;
    }

    public function getLatitudedeg(): ?float
    {
        return $this->latitudedeg;
    }

    public function setLatitudedeg(?float $latitudedeg): static
    {
        $this->latitudedeg = $latitudedeg;

        return $this;
    }

    public function getLongitudegrd(): ?string
    {
        return $this->longitudegrd;
    }

    public function setLongitudegrd(?string $longitudegrd): static
    {
        $this->longitudegrd = $longitudegrd;

        return $this;
    }

    public function getLatitudegrd(): ?string
    {
        return $this->latitudegrd;
    }

    public function setLatitudegrd(?string $latitudegrd): static
    {
        $this->latitudegrd = $latitudegrd;

        return $this;
    }

    public function getLongitudedms(): ?string
    {
        return $this->longitudedms;
    }

    public function setLongitudedms(?string $longitudedms): static
    {
        $this->longitudedms = $longitudedms;

        return $this;
    }

    public function getLatitudedms(): ?string
    {
        return $this->latitudedms;
    }

    public function setLatitudedms(?string $latitudedms): static
    {
        $this->latitudedms = $latitudedms;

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
