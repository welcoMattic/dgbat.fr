<?php

namespace App\Entity;

use App\Repository\SeoLinkRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SeoLinkRepository::class)]
class SeoLink
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $label = null;

    #[ORM\ManyToOne]
    private ?ServiceCategory $serviceCategory = null;

    #[ORM\ManyToOne]
    private ?City $city = null;

    #[ORM\Column]
    private int $sortOrder = 0;

    public function __toString(): string
    {
        return $this->label ?? '';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function setLabel(string $label): static
    {
        $this->label = $label;
        return $this;
    }

    public function getServiceCategory(): ?ServiceCategory
    {
        return $this->serviceCategory;
    }

    public function setServiceCategory(?ServiceCategory $serviceCategory): static
    {
        $this->serviceCategory = $serviceCategory;
        return $this;
    }

    public function getCity(): ?City
    {
        return $this->city;
    }

    public function setCity(?City $city): static
    {
        $this->city = $city;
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

    public function getUrl(): string
    {
        if ($this->serviceCategory && $this->city) {
            return sprintf('/fr/page/%s/%s', $this->serviceCategory->getSlug(), $this->city->getSlug());
        }
        return '#';
    }
}
