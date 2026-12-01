<?php
declare(strict_types=1);

namespace PcComponentes\Ddd\Domain\Model;

use PcComponentes\Ddd\Domain\Model\ValueObject\Uuid;

abstract class AggregateRoot implements \JsonSerializable
{
    // phpcs:disable SlevomatCodingStandard.Classes.RequireConstructorPropertyPromotion -- Preserve native serialization order.
    private Uuid $aggregateId;
    private array $events;
    private int $aggregateVersion;
    // phpcs:enable SlevomatCodingStandard.Classes.RequireConstructorPropertyPromotion

    final protected function __construct(Uuid $aggregateId, int $aggregateVersion = 0)
    {
        $this->aggregateId = $aggregateId;
        $this->events = [];
        $this->aggregateVersion = $aggregateVersion;
    }

    final public static function reconstitute(Uuid $id, DomainEvent ...$events): static
    {
        if (0 === \count($events)) {
            throw new \InvalidArgumentException('Can`t reconstitute without events');
        }

        $self = new static($id);
        $self->apply(...$events);
        $self->aggregateVersion = \end($events)->aggregateVersion();

        return $self;
    }

    abstract public static function modelName(): string;

    final public function aggregateId(): Uuid
    {
        return $this->aggregateId;
    }

    final public function events(): array
    {
        return $this->events;
    }

    final public function aggregateVersion(): int
    {
        return $this->aggregateVersion;
    }

    final public function replay(DomainEvent ...$events): self
    {
        if (0 === \count($events)) {
            throw new \InvalidArgumentException('Can`t replay without events');
        }

        $this->apply(...$events);
        $this->aggregateVersion = \end($events)->aggregateVersion();

        return $this;
    }

    final protected function recordThat(DomainEvent $event): void
    {
        $this->events[] = $event;
        $this->apply($event);
        $this->aggregateVersion += 1;
    }

    final protected function apply(DomainEvent ...$events): void
    {
        foreach ($events as $event) {
            if ($this->aggregateId->value() !== $event->aggregateId()->value()) {
                throw new \InvalidArgumentException(
                    \sprintf(
                        'The event with id %s not matching with the aggregate root with id %s.',
                        $event->aggregateId()->value(),
                        $this->aggregateId->value(),
                    ),
                );
            }

            $class = \explode('\\', $event::class);
            $className = \end($class);
            $method = 'apply' . $className;
            $this->$method($event);
        }
    }
}
