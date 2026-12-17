<?php

namespace Drupal\Tests\expose_status\Unit;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\expose_status\ExposeStatusPluginManager;

/**
 * Test ExposeStatusPluginManager.
 *
 * @group expose_status
 */
#[Group('expose_status')]
class ExposeStatusPluginManagerTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(ExposeStatusPluginManager::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
