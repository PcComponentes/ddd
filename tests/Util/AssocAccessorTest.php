<?php

declare(strict_types=1);
namespace PcComponentes\Ddd\Tests\Util;

use PcComponentes\Ddd\Util\AssocAccessor;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class AssocAccessorTest extends TestCase
{
    #[Test]
    public function given_array_when_ask_to_take_an_available_index_value_or_exception_then_return_it()
    {
        $this->assertEquals(1234, AssocAccessor::get(['test' => 1234], 'test'));
    }

    #[Test]
    public function given_array_when_ask_to_take_an_unavailable_index_value_or_exception_then_throw_exception()
    {
        $this->expectException(\InvalidArgumentException::class);
        AssocAccessor::get(['test' => 1234], 'other');
    }

    #[Test]
    public function given_array_when_ask_to_take_an_available_advanced_index_value_or_exception_then_return_it()
    {
        $data = [
            'test' => [
                'other' => [9, 8, 7]
            ]
        ];

        $this->assertEquals(8, AssocAccessor::get($data, 'test.other.1'));
    }

    #[Test]
    public function given_array_when_ask_to_take_an_unavailable_advanced_index_value_or_exception_then_return_it()
    {
        $data = [
            'test' => [
                'other' => [9, 8, 7]
            ]
        ];

        $this->expectException(\InvalidArgumentException::class);

        AssocAccessor::get($data, 'test.other.3');
    }

    #[Test]
    public function given_array_when_ask_to_take_an_available_index_value_or_default_then_return_it()
    {
        $this->assertEquals(1234, AssocAccessor::getOrDefault(['test' => 1234], 'test', 0));
    }

    #[Test]
    public function given_array_when_ask_to_take_an_unavailable_index_value_or_default_then_return_default()
    {
        $this->assertEquals(0, AssocAccessor::getOrDefault(['other' => 1234], 'test', 0));
    }

    #[Test]
    public function given_array_when_ask_to_take_an_available_advanced_index_value_or_default_then_return_it()
    {
        $data = [
            'test' => [
                'other' => [9, 8, 7]
            ]
        ];

        $this->assertEquals(8, AssocAccessor::getOrDefault($data, 'test.other.1', 0));
    }

    #[Test]
    public function given_array_when_ask_to_take_an_unavailable_advanced_index_value_or_default_then_return_default()
    {
        $data = [
            'test' => [
                'other' => [9, 8, 7]
            ]
        ];

        $this->assertEquals(0, AssocAccessor::getOrDefault($data, 'test.other.3', 0));
    }
}
