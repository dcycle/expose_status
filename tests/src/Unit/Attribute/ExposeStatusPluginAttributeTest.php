<?php

namespace Drupal\Tests\expose_status\Unit\Attribute;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\expose_status\Attribute\ExposeStatusPluginAttribute;

/**
 * Test ExposeStatusPluginAttribute.
 *
 * @group expose_status
 */
#[Group('expose_status')]
class ExposeStatusPluginAttributeTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(ExposeStatusPluginAttribute::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
