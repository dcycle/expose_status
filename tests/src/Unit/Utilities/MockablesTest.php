<?php

namespace Drupal\Tests\expose_status\Unit\Utilities;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\expose_status\Utilities\Mockables;

// @codingStandardsIgnoreStart
class DummyMockablesObject {
  use Mockables;

}
// @codingStandardsIgnoreEnd

/**
 * Test Mockables.
 *
 * @group expose_status
 */
#[Group('expose_status')]
class MockablesTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = new DummyMockablesObject();

    $this->assertTrue(is_object($object));
  }

}
