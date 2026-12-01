<?php

declare(strict_types=1);
namespace PcComponentes\Ddd\Tests\Domain\Model\ValueObject;

use PcComponentes\Ddd\Domain\Model\ValueObject\DateTimeValueObject;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class DateTimeValueObjectTest extends TestCase
{
    #[Test]
    public function given_date_when_ask_to_get_info_then_return_expected_info()
    {
        $expectedValue = '2000-01-02T03:04:05+00:00';
        $datetime = DateTimeValueObject::from('2000-01-02 03:04:05');
        $this->assertEquals($expectedValue, $datetime->jsonSerialize());
        $this->assertEquals($expectedValue, $datetime->value());
    }

    #[Test]
    public function given_date_in_timestamp_with_microseconds_when_ask_to_get_info_then_return_expected_info()
    {
        $dateTimeMicroSeconds = '1663839726.123456';

        $datetime = DateTimeValueObject::fromFormat('U.u', $dateTimeMicroSeconds);
        $this->assertEquals($dateTimeMicroSeconds, $datetime->format('U.u'));
    }
}
