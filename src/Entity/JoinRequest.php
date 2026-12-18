<?php

namespace App\Entity;

use App\Enum\JoinRequestStatus;
use App\Repository\JoinRequestRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: JoinRequestRepository::class)]
#[ORM\HasLifecycleCallbacks]
class JoinRequest
{
    use TimestampableTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $message = null;

    /**
     * Nom du fichier de la capture d'écran du profil joueur, une fois uploadée.
     */
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $captureProfil = null;

    #[ORM\Column(length: 20, enumType: JoinRequestStatus::class)]
    private JoinRequestStatus $statut = JoinRequestStatus::EnAttente;

    #[ORM\ManyToOne(inversedBy: 'joinRequests')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Game $game = null;

    #[ORM\ManyToOne(inversedBy: 'joinRequests')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $joueur = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMessage(): ?string
    {
        return $this->message;
    }

    public function setMessage(string $message): static
    {
        $this->message = $message;

        return $this;
    }

    public function getCaptureProfil(): ?string
    {
        return $this->captureProfil;
    }

    public function setCaptureProfil(?string $captureProfil): static
    {
        $this->captureProfil = $captureProfil;

        return $this;
    }

    public function getStatut(): JoinRequestStatus
    {
        return $this->statut;
    }

    public function setStatut(JoinRequestStatus $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getGame(): ?Game
    {
        return $this->game;
    }

    public function setGame(?Game $game): static
    {
        $this->game = $game;

        return $this;
    }

    public function getJoueur(): ?User
    {
        return $this->joueur;
    }

    public function setJoueur(?User $joueur): static
    {
        $this->joueur = $joueur;

        return $this;
    }
}
