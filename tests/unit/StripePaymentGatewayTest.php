<?php

use App\Libraries\StripePaymentGateway;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class StripePaymentGatewayTest extends CIUnitTestCase
{
    public function testDevelopmentRequiresMatchingTestKeys(): void
    {
        $this->assertTrue(StripePaymentGateway::hasMatchingKeys('pk_test_example', 'sk_test_example', 'development'));
        $this->assertTrue(StripePaymentGateway::hasMatchingKeys('pk_test_example', 'rk_test_example', 'development'));
        $this->assertFalse(StripePaymentGateway::hasMatchingKeys('pk_live_example', 'sk_live_example', 'development'));
        $this->assertFalse(StripePaymentGateway::hasMatchingKeys('pk_test_example', 'sk_live_example', 'development'));
        $this->assertFalse(StripePaymentGateway::hasMatchingKeys('pk_test_example', 'rk_live_example', 'development'));
    }

    public function testProductionRequiresMatchingLiveKeys(): void
    {
        $this->assertTrue(StripePaymentGateway::hasMatchingKeys('pk_live_example', 'sk_live_example', 'production'));
        $this->assertTrue(StripePaymentGateway::hasMatchingKeys('pk_live_example', 'rk_live_example', 'production'));
        $this->assertFalse(StripePaymentGateway::hasMatchingKeys('pk_test_example', 'sk_test_example', 'production'));
        $this->assertFalse(StripePaymentGateway::hasMatchingKeys('pk_live_example', 'rk_test_example', 'production'));
    }
}
