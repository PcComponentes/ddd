<?php

declare(strict_types=1);
namespace PcComponentes\Ddd\Tests\Domain\Model\ValueObject;

use PcComponentes\Ddd\Domain\Model\ValueObject\BoolValueObject;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class BoolValueObjectTest extends TestCase
{
    #[Test]
    public function given_true_when_ask_to_get_info_then_return_expected_info()
    {
        $bool = BoolValueObject::from(true);
        $this->assertTrue($bool->value());
        $this->assertTrue($bool->isTrue());
        $this->assertFalse($bool->isFalse());
        $this->assertTrue($bool->jsonSerialize());
    }

    #[Test]
    public function given_false_when_ask_to_get_info_then_return_expected_info()
    {
        $bool = BoolValueObject::from(false);
        $this->assertFalse($bool->value());
        $this->assertFalse($bool->isTrue());
        $this->assertTrue($bool->isFalse());
        $this->assertFalse($bool->jsonSerialize());
    }
}
