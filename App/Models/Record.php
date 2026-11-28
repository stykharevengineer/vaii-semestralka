<?php

namespace App\Models;

use Framework\Core\Model;

class Record extends Model
{
    protected ?int $id = null;
    protected ?string $title = null;
    protected ?string $artist = null;
    protected ?string $genre = null;
    protected ?int $releaseYear = null;
    protected ?string $description = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getArtist(): ?string
    {
        return $this->artist;
    }

    public function setArtist(string $artist): void
    {
        $this->artist = $artist;
    }

    public function getGenre(): ?string
    {
        return $this->genre;
    }

    public function setGenre(string $genre): void
    {
        $this->genre = $genre;
    }

    public function getReleaseYear(): ?int
    {
        return $this->releaseYear;
    }

    public function setReleaseYear(?int $releaseYear): void
    {
        $this->releaseYear = $releaseYear;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    /**
     * @return Review[]
     */
    public function getReviews(): array
    {
        return $this->getAllRelated(Review::class);
    }

    public function getAverageRating(): ?float
    {
        $reviews = $this->getReviews();
        if (count($reviews) === 0) {
            return null;
        }
        $sum = 0;
        foreach ($reviews as $review) {
            $sum += $review->getRating();
        }
        return $sum / count($reviews);
    }
}
