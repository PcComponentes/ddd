<?php
declare(strict_types=1);

namespace PcComponentes\Ddd\Util\Message\Serialization\JsonApi;

final class AggregateMessageStream
{
    public function __construct(
        private string $messageId,
        private string $aggregateId,
        private float $occurredOn,
        private string $messageName,
        private int $aggregateVersion,
        private string $payload,
    ) {
    }

    public function messageId(): string
    {
        return $this->messageId;
    }

    public function aggregateId(): string
    {
        return $this->aggregateId;
    }

    public function occurredOn(): float
    {
        return $this->occurredOn;
    }

    public function messageName(): string
    {
        return $this->messageName;
    }

    public function payload(): string
    {
        return $this->payload;
    }

    public function aggregateVersion(): int
    {
        return $this->aggregateVersion;
    }
}
