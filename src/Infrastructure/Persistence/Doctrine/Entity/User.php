<?php

namespace App\Infrastructure\Persistence\Doctrine\Entity;

use App\Infrastructure\Persistence\Doctrine\Repository\UserRepository;
use DateTimeImmutable;
use DateTimeInterface;
use Deprecated;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Ds\Set;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`api_users`')]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL_API_USERS', fields: ['email'])]
class User implements UserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    private ?string $name = null;

    #[ORM\Column(length: 180, unique: true)]
    private ?string $email = null;

    #[ORM\Column(length: 255)]
    private ?string $password = null;

    #[ORM\OneToMany(targetEntity: ApiToken::class, mappedBy: 'user', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $apiTokens;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles;

    #[ORM\Column(type: 'datetime')]
    private DateTimeInterface $createdAt;

    public function __construct()
    {
        $this->createdAt = new DateTimeImmutable();
        $this->apiTokens = new ArrayCollection();
        $this->roles = ['ROLE_USER'];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): static
    {
        $this->password = $password;

        return $this;
    }

    public function getApiTokens(): Collection
    {
        return $this->apiTokens;
    }

    public function addApiToken(ApiToken $apiTokens): static
    {
        if (!$this->apiTokens->contains($apiTokens)) {
            $this->apiTokens->add($apiTokens);
            $apiTokens->setUser($this);
        }

        return $this;
    }

    public function removeApiToken(ApiToken $apiTokens): static
    {
        if ($this->apiTokens->removeElement($apiTokens)) {
            if ($apiTokens->getUser() === $this) {
                $apiTokens->setUser(null);
            }
        }

        return $this;
    }

    public function getActiveApiTokens(): Collection
    {
        return $this->apiTokens->filter(
            fn(ApiToken $token) => $token->isValid()
        );
    }

    public function revokeAllApiTokens(): void
    {
        foreach ($this->apiTokens as $token) {
            $token->revoke();
        }
    }

    public function getCreatedAt(): DateTimeInterface
    {
        return $this->createdAt;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = new Set($this->roles);
        $roles->add('ROLE_USER');

        return $roles->toArray();
    }

    /**
     * @param Set<string> $roles
     */
    public function setRoles(Set $roles): static
    {
        $this->roles = $roles->toArray();

        return $this;
    }

    /**
     * Ensure the session doesn't contain actual password hashes by CRC32C-hashing them, as supported since Symfony 7.3.
     */
    public function __serialize(): array
    {
        $data = (array)$this;
        $data["\0" . self::class . "\0password"] = hash('crc32c', $this->password);

        return $data;
    }

    #[Deprecated(message: 'Deprecated, to be removed when upgrading to Symfony 8', since: '8.0')]
    public function eraseCredentials(): void
    {
    }
}
