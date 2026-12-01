<?php
declare(strict_types=1);

namespace PcComponentes\Ddd\Util\Message\Serialization\JsonApi;

final class SimpleMessageStream
{
    public function __construct(private string $messageId, private string $messageName, private string $payload)
    {
    }

    public function messageId(): string
    {
        return $this->messageId;
    }

    public function messageName(): string
    {
        return $this->messageName;
    }

    public function payload(): string
    {
        return $this->payload;
    }
}
