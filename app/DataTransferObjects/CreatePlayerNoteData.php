<?php

declare(strict_types=1);

namespace App\DataTransferObjects;

/**
 * Data Transfer Object for creating a new PlayerNote.
 * Implements immutability pattern for data integrity.
 */
final readonly class CreatePlayerNoteData
{
    public function __construct(
        public int $playerId,
        public int $authorId,
        public string $content,
    ) {}

    /**
     * Create instance from array data.
     *
     * @param array{player_id: int, author_id: int, content: string} $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            playerId: $data['player_id'],
            authorId: $data['author_id'],
            content: $data['content'],
        );
    }

    /**
     * Convert to array for database insertion.
     *
     * @return array{player_id: int, author_id: int, content: string}
     */
    public function toArray(): array
    {
        return [
            'player_id' => $this->playerId,
            'author_id' => $this->authorId,
            'content' => $this->content,
        ];
    }
}
