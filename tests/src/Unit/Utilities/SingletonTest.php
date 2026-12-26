<?php

namespace Drupal\Tests\expose_status\Unit\Utilities;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\expose_status\Utilities\Singleton;

// @codingStandardsIgnoreStart
class DummySingletonObject {
  use Singleton;

}
// @codingStandardsIgnoreEnd

/**
 * Test Singleton.
 *
 * @group expose_status
 */
#[Group('expose_status')]
class SingletonTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $this->assertTrue(DummySingletonObject::instance() === DummySingletonObject::instance());
  }

}
