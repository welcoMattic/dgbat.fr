<?php

namespace App\Entity;

use App\Repository\ServiceCategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ServiceCategoryRepository::class)]
class ServiceCategory
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $slug = null;

    #[ORM\Column(length: 255)]
    private ?string $displayName = null;

    #[ORM\ManyToOne]
    private ?Media $bannerImage = null;

    #[ORM\ManyToOne]
    private ?Media $sidebarImage = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $descriptionTemplate = null;

    #[ORM\Column]
    private int $sortOrder = 0;

    #[ORM\Column]
    private bool $isPublished = true;

    /** @var Collection<int, LocationPage> */
    #[ORM\OneToMany(targetEntity: LocationPage::class, mappedBy: 'serviceCategory', cascade: ['persist', 'remove'])]
    private Collection $locationPages;

    public function __construct()
    {
        $this->locationPages = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->displayName ?? '';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getSlug(): ?string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): static
    {
        $this->slug = $slug;
        return $this;
    }

    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }

    public function setDisplayName(string $displayName): static
    {
        $this->displayName = $displayName;
        return $this;
    }

    public function getBannerImage(): ?Media
    {
        return $this->bannerImage;
    }

    public function setBannerImage(?Media $bannerImage): static
    {
        $this->bannerImage = $bannerImage;
        return $this;
    }

    public function getSidebarImage(): ?Media
    {
        return $this->sidebarImage;
    }

    public function setSidebarImage(?Media $sidebarImage): static
    {
        $this->sidebarImage = $sidebarImage;
        return $this;
    }

    public function getDescriptionTemplate(): ?string
    {
        return $this->descriptionTemplate;
    }

    public function setDescriptionTemplate(string $descriptionTemplate): static
    {
        $this->descriptionTemplate = $descriptionTemplate;
        return $this;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    public function setSortOrder(int $sortOrder): static
    {
        $this->sortOrder = $sortOrder;
        return $this;
    }

    public function isPublished(): bool
    {
        return $this->isPublished;
    }

    public function setIsPublished(bool $isPublished): static
    {
        $this->isPublished = $isPublished;
        return $this;
    }

    /** @return Collection<int, LocationPage> */
    public function getLocationPages(): Collection
    {
        return $this->locationPages;
    }
}
