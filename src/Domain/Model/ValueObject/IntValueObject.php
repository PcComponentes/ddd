<?php
declare(strict_types=1);

namespace PcComponentes\Ddd\Domain\Model\ValueObject;

class IntValueObject implements ValueObject
{
    final private function __construct(private int $value)
    {
    }

    public static function from(int $value): static
    {
        return new static($value);
    }

    public function value(): int
    {
        return $this->value;
    }

    public function equalTo(self $other): bool
    {
        return static::class === $other::class && $this->value === $other->value;
    }

    public function isBiggerThan(self $other): bool
    {
        return static::class === $other::class && $this->value > $other->value;
    }

    final public function jsonSerialize(): int
    {
        return $this->value;
    }
}
