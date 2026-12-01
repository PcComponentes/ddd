<?php
declare(strict_types=1);

namespace PcComponentes\Ddd\Domain\Model\ValueObject;

class FloatValueObject implements ValueObject
{
    private float $value;

    final private function __construct(float $value)
    {
        $this->value = $value;
    }

    public static function from(float $value): static
    {
        return new static($value);
    }

    public function value(): float
    {
        return $this->value;
    }

    public function equalTo(self $other): bool
    {
        return static::class === $other::class && $other->value === $this->value;
    }

    public function isBiggerThan(self $other): bool
    {
        return static::class === $other::class && $this->value > $other->value;
    }

    final public function jsonSerialize(): float
    {
        return $this->value;
    }
}
