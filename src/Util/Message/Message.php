<?php
declare(strict_types=1);

namespace PcComponentes\Ddd\Util\Message;

use PcComponentes\Ddd\Domain\Model\ValueObject\Uuid;

abstract class Message implements \JsonSerializable
{
    // phpcs:disable SlevomatCodingStandard.Classes.RequireConstructorPropertyPromotion -- Assign properties after payload validation.
    private Uuid $messageId;
    private array $payload;
    // phpcs:enable SlevomatCodingStandard.Classes.RequireConstructorPropertyPromotion

    protected function __construct(Uuid $messageId, array $payload)
    {
        \array_walk($payload, $this->assertPrimitivePayloadItem(...), 'payload');
        $this->messageId = $messageId;
        $this->payload = $payload;
    }

    abstract public static function messageName(): string;

    abstract public static function messageVersion(): string;

    abstract public static function messageType(): string;

    abstract public function accept(MessageVisitor $visitor): void;

    public function messageId(): Uuid
    {
        return $this->messageId;
    }

    public function messagePayload(): array
    {
        return $this->payload;
    }

    public function jsonSerialize(): array
    {
        return [
            'message_id' => $this->messageId(),
            'name' => static::messageName(),
            'version' => static::messageVersion(),
            'type' => static::messageType(),
            'payload' => $this->messagePayload(),
        ];
    }

    private function assertPrimitivePayloadItem(mixed $item, int|string $key, string $path): void
    {
        $itemPath = "{$path}.{$key}";

        if (true === \is_object($item)) {
            throw new \InvalidArgumentException(
                \sprintf(
                    'Attribute %s is an object. Payload parameters only can be primitive.',
                    $itemPath,
                ),
            );
        }

        if (false === \is_array($item)) {
            return;
        }

        \array_walk($item, $this->assertPrimitivePayloadItem(...), $itemPath);
    }
}
