<?php

namespace App\Entity;

use App\Repository\LocationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LocationRepository::class)]
class Location
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $ID_location = null;

    #[ORM\Column(length: 170)]
    private ?string $name = null;

    /**
     * @var Collection<int, Measurments>
     */
    #[ORM\OneToMany(targetEntity: Measurments::class, mappedBy: 'location')]
    private Collection $measurments;

    public function __construct()
    {
        $this->measurments = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIDLocation(): ?int
    {
        return $this->ID_location;
    }

    public function setIDLocation(int $ID_location): static
    {
        $this->ID_location = $ID_location;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return Collection<int, Measurments>
     */
    public function getMeasurments(): Collection
    {
        return $this->measurments;
    }

    public function addMeasurment(Measurments $measurment): static
    {
        if (!$this->measurments->contains($measurment)) {
            $this->measurments->add($measurment);
            $measurment->setLocation($this);
        }

        return $this;
    }

    public function removeMeasurment(Measurments $measurment): static
    {
        if ($this->measurments->removeElement($measurment)) {
            // set the owning side to null (unless already changed)
            if ($measurment->getLocation() === $this) {
                $measurment->setLocation(null);
            }
        }

        return $this;
    }
}
