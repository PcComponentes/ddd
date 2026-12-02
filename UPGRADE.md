# Upgrades

## 1.x to 2.0

* PHP 7.4 is now a requirement.
* Namespace changed from `Pccomponentes\Ddd` to `PcComponentes\Ddd`.

## 2.x to 3.0

* PHP 8 is now a requirement.
* Value object constructors are final private now for prevent unsafe usage, use "from" factory instead

## 3.x to 4.0

### Aggregate identifiers

* `AggregateMessage::fromPayload()` now requires a `PcComponentes\Ddd\Util\Message\ValueObject\AggregateId` for its second argument. This also applies to domain events. Replace a UUID passed in that position with `AggregateId::from($uuid->value())`. Use `Uuid` for the message ID and the ID passed to `AggregateRoot::reconstitute()`.
* `AggregateRoot` matches events to the aggregate by comparing the underlying ID strings exactly. Use the same ID string when constructing the aggregate and its events. `AggregateRoot::reconstitute()` and `AggregateMessage::fromPayload()` now declare `static` as their return type.
* If you stored PHP-serialized messages from 3.0.0 with a `Uuid` as their aggregate ID, read them with 3.0.0 and rebuild them in 4.0 using `AggregateId`.

### Aggregate message timestamps

* `AggregateMessageJsonApiSerializable` now writes `data.occurred_on` as a JSON string. With the default `U` format, a value previously emitted as `1700000000` is emitted as `"1700000000"`. Update consumers and JSON schemas that expect an integer.
* `AggregateMessageStream` now takes and returns a `float` for the timestamp. When building a stream from decoded JSON, cast the numeric timestamp string to `float`. Use the default `U` format for historical integer timestamps.
* Configure the same timestamp format on `AggregateMessageJsonApiSerializable` and `AggregateMessageStreamDeserializer`. The deserializer supports `U` (seconds), `U.v` (milliseconds), and `U.u` (microseconds). Use 4.0.1 or later if you need fractional seconds on deserialization. `DateTimeValueObject::fromFormat()` drops them in 4.0.0.

## 4.0–4.6 to 4.7

* The minimum runtime moves from PHP 8.0 to 8.3 (`^8.3`). Upgrade PHP in deployment and CI environments and update any Composer platform override before resolving 4.7. The minimum `ramsey/uuid` version also moves from 4.2 to 4.7 (`^4.7`).
* If you develop or test this library from its own checkout, use the PHP 8.4 Docker environment. The development constraint is PHPUnit `^13.4`, and PHPUnit 13.4.8 requires PHP 8.4.1 or later.

## 4.x to 5.0

### PHP requirement

The minimum runtime is PHP 8.4 (`^8.4`). Update the runtime, CI, and any Composer platform override before upgrading. If you are coming from 4.6 or earlier, also apply the `ramsey/uuid` requirement from 4.7.

### Value objects

* `UniqueId::from()` now validates IDs against `/^[A-Z0-9]{10}$/` and throws `\InvalidArgumentException` when the value fails validation. Generate new IDs with `UniqueId::create()`, which returns a 10-character uppercase alphanumeric ID. Use `UniqueId::isValid()` to audit stored IDs before upgrading and migrate invalid IDs together with their references.
* Replace the removed `DateTimeRangeValeObject` class with `DateTimeRangeValueObject` in imports and type declarations. If stored PHP-serialized objects reference the old class name, migrate those records before upgrading.
* `DateValueObject::from()` now converts the input to UTC and sets the time to midnight, including when called by `now()`. For example, `2025-02-11T00:30:00+02:00` becomes `2025-02-10 00:00:00 UTC`. Use `DateTimeValueObject` when you need to preserve the time of day.
* `DateTimeValueObject` and `DateValueObject` now throw `\InvalidArgumentException` from `fromFormat()` and `createFromFormat()` when PHP's parser returns `false`. Their timestamp factories propagate the same exception on parse failure. Replace checks for a `false` return value with exception handling.

### Collection iteration

* `CollectionValueObject` now implements `\IteratorAggregate` in place of `\Iterator`. Use `$collection->getIterator()` when an API requires an `\Iterator`, or accept `\Traversable` if you own the API. Remove any explicit `implements \Iterator` from subclasses and move custom iteration logic from cursor method overrides into `getIterator()`. By default, each `foreach` gets its own iterator and leaves the collection's manual cursor untouched.
* `current()` returns `null` where it previously returned `false` for an exhausted or empty collection. Use `key() === null` to detect when there is no current item, even if the collection contains `null`.

### Native PHP serialization

* The field order in the output of `serialize()` changes for aggregate roots, simple aggregate roots, aggregate messages, and aggregate message streams. Update byte-for-byte assertions, checksums, and cache keys derived from those serialized strings.
