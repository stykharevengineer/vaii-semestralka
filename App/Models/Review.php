<?php

namespace App\Models;

use Framework\Core\Model;

class Review extends Model
{
    protected ?int $id = null;
    protected ?int $recordId = null;
    protected ?int $userId = null;
    protected ?int $rating = null;
    protected ?string $text = null;
    protected ?string $createdAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRecordId(): ?int
    {
        return $this->recordId;
    }

    public function setRecordId(?int $recordId): void
    {
        $this->recordId = $recordId;
    }

    public function getRecord(): ?Record
    {
        return $this->getOneRelated(Record::class);
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(?int $userId): void
    {
        $this->userId = $userId;
    }

    public function getUser(): ?User
    {
        return $this->getOneRelated(User::class);
    }

    public function getAuthor(): string
    {
        return $this->getUser()?->getLogin() ?? '';
    }

    public function getRating(): ?int
    {
        return $this->rating;
    }

    public function setRating(?int $rating): void
    {
        $this->rating = $rating;
    }

    public function getText(): ?string
    {
        return $this->text;
    }

    public function setText(string $text): void
    {
        $this->text = $text;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function getStars(): string
    {
        $rating = $this->rating ?? 0;
        return str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);
    }

    public function getFormattedDate(): string
    {
        return $this->createdAt ? date('j. n. Y', strtotime($this->createdAt)) : '';
    }
}
