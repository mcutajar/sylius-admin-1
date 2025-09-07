<?php

namespace App\Entity;

use App\Grid\BookGrid;
use App\Repository\BookRepository;
use Doctrine\ORM\Mapping as ORM;
use Sylius\Resource\Metadata\Show;
use Sylius\Resource\Metadata\Index;
use Sylius\Resource\Metadata\Create;
use Sylius\Resource\Metadata\Delete;
use Sylius\Resource\Metadata\Update;
use Sylius\Resource\Metadata\AsResource;
use Sylius\Resource\Metadata\BulkDelete;
use Sylius\Resource\Model\ResourceInterface;

#[AsResource(
    section     : 'admin',
    templatesDir: '@SyliusAdminUi/crud',
    routePrefix : '/admin',
    operations  : [
        new Index(
            grid: BookGrid::class,
        ),
        new Create(),
        new Update(),
        new Show(),
        new Delete(),
        new BulkDelete()
    ],
)]
#[ORM\Entity(repositoryClass: BookRepository::class)]
class Book implements ResourceInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(length: 255)]
    private ?string $author = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $description = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;

        return $this;
    }

    public function getAuthor(): ?string
    {
        return $this->author;
    }

    public function setAuthor(string $author): static
    {
        $this->author = $author;

        return $this;
    }

    public function getDescription(): ?string {
        return $this->description;
    }

    public function setDescription(?string $description): void {
        $this->description = $description;
    }
}
