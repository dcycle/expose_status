<?php

namespace Drupal\Tests\expose_status\Unit\Annotation;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\expose_status\Annotation\ExposeStatusPluginAnnotation;

/**
 * Test ExposeStatusPluginAnnotation.
 *
 * @group expose_status
 */
#[Group('expose_status')]
class ExposeStatusPluginAnnotationTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(ExposeStatusPluginAnnotation::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

}
