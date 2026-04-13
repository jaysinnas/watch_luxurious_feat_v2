<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255)]
    private ?string $slug = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $price = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, nullable: true)]
    private ?string $discountPrice = null;

    #[ORM\Column]
    private ?int $stock = null;

    #[ORM\Column(length: 100)]
    private ?string $brand = null;

    #[ORM\Column(length: 255)]
    private ?string $gender = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $movement = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $caseMaterial = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 1, nullable: true)]
    private ?string $caseDiameter = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $dialColor = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $strapMaterial = null;

    #[ORM\Column(nullable: true)]
    private ?int $waterResistance = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $reference = null;

    #[ORM\Column]
    private ?bool $isActive = null;

    #[ORM\Column]
    private ?bool $isLuxurious = null;

    #[ORM\Column]
    private ?bool $isPromotion = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $promotionEndAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\ManyToOne(inversedBy: 'products')]
    private ?Category $category = null;

    /**
     * @var Collection<int, ProductImage>
     */
    #[ORM\OneToMany(targetEntity: ProductImage::class,
     mappedBy: 'product', cascade: ['persist', 'remove'],
      orphanRemoval: true)]
    #[ORM\OrderBy(['position' => 'ASC'])]
    private Collection $images;

    public function __construct()
    {
        $this->images = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;
        // if (empty($this->slug)) {
        //     $this->slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        // }
        return $this;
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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(string $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getDiscountPrice(): ?string
    {
        return $this->discountPrice;
    }

    public function setDiscountPrice(?string $discountPrice): static
    {
        $this->discountPrice = $discountPrice;

        return $this;
    }

    public function getStock(): ?int
    {
        return $this->stock;
    }

    public function setStock(int $stock): static
    {
        $this->stock = $stock;

        return $this;
    }

    public function getBrand(): ?string
    {
        return $this->brand;
    }

    public function setBrand(string $brand): static
    {
        $this->brand = $brand;

        return $this;
    }

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function setGender(string $gender): static
    {
        $this->gender = $gender;

        return $this;
    }

    public function getMovement(): ?string
    {
        return $this->movement;
    }

    public function setMovement(?string $movement): static
    {
        $this->movement = $movement;

        return $this;
    }

    public function getCaseMaterial(): ?string
    {
        return $this->caseMaterial;
    }

    public function setCaseMaterial(?string $caseMaterial): static
    {
        $this->caseMaterial = $caseMaterial;

        return $this;
    }

    public function getCaseDiameter(): ?string
    {
        return $this->caseDiameter;
    }

    public function setCaseDiameter(?string $caseDiameter): static
    {
        $this->caseDiameter = $caseDiameter;

        return $this;
    }

    public function getDialColor(): ?string
    {
        return $this->dialColor;
    }

    public function setDialColor(?string $dialColor): static
    {
        $this->dialColor = $dialColor;

        return $this;
    }

    public function getStrapMaterial(): ?string
    {
        return $this->strapMaterial;
    }

    public function setStrapMaterial(?string $strapMaterial): static
    {
        $this->strapMaterial = $strapMaterial;

        return $this;
    }

    public function getWaterResistance(): ?int
    {
        return $this->waterResistance;
    }

    public function setWaterResistance(?int $waterResistance): static
    {
        $this->waterResistance = $waterResistance;

        return $this;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(?string $reference): static
    {
        $this->reference = $reference;

        return $this;
    }

    public function isActive(): ?bool
    {
        return $this->isActive;
    }

    public function setIsActive(bool $isActive): static
    {
        $this->isActive = $isActive;

        return $this;
    }

    public function isLuxurious(): ?bool
    {
        return $this->isLuxurious;
    }

    public function setIsLuxurious(bool $isLuxurious): static
    {
        $this->isLuxurious = $isLuxurious;

        return $this;
    }

    public function isPromotion(): ?bool
    {
        return $this->isPromotion;
    }

    public function setIsPromotion(bool $isPromotion): static
    {
        $this->isPromotion = $isPromotion;

        return $this;
    }

    public function getPromotionEndAt(): ?\DateTimeImmutable
    {
        return $this->promotionEndAt;
    }

    public function setPromotionEndAt(?\DateTimeImmutable $promotionEndAt): static
    {
        $this->promotionEndAt = $promotionEndAt;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;

        return $this;
    }

    /**
     * @return Collection<int, ProductImage>
     */
    public function getImages(): Collection
    {
        return $this->images;
    }

    public function addImage(ProductImage $image): static
    {
        if (!$this->images->contains($image)) {
            $this->images->add($image);
            $image->setProduct($this);
        }

        return $this;
    }
    
    public function removeImage(ProductImage $image): static
    {
        if ($this->images->removeElement($image)) {
            // set the owning side to null (unless already changed)
            if ($image->getProduct() === $this) {
                $image->setProduct(null);
            }
        }

        return $this;
    }
    public function __toString(): string
    {
        return $this->name;
    }

    public function getDiscountPercentage(): ?int
    {
        if (!$this->discountPrice || !$this->price) return null;
        return (int)(($this->price - $this->discountPrice) / $this->price * 100);
    }

    public function getFinalPrice(): float
    {
        return $this->discountPrice ?? $this->price;
    }
}
