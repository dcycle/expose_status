<?php

namespace Drupal\Tests\expose_status\Unit;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\expose_status\ExposeStatus;

/**
 * Test ExposeStatus.
 *
 * @group expose_status
 */
#[Group('expose_status')]
class ExposeStatusTest extends TestCase {

  /**
   * Smoke test.
   */
  public function testSmoke() {
    $object = $this->getMockBuilder(ExposeStatus::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $this->assertTrue(is_object($object));
  }

  /**
   * Test that enum severities are not reported as "ok".
   */
  public function testEnumSeverities() {
    $object = $this->getMockBuilder(ExposeStatus::class)
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $raw = $object->normalizeSeverities([
      'none' => [],
      'int' => ['severity' => 0],
      'enum' => ['severity' => DummySeverity::Error],
    ]);

    $this->assertSame([
      'none' => [],
      'int' => ['severity' => 0],
      'enum' => ['severity' => 2],
    ], $raw);
    $this->assertSame('issues found; please check', $object->rawDataToStatus($raw));
  }

}

/**
 * Stand-in for Drupal's RequirementSeverity enum.
 */
enum DummySeverity: int {

  case Error = 2;

}
