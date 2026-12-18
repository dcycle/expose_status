<?php

namespace Drupal\Tests\expose_status_details\Unit\Plugin\ExposeStatusPlugin;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Drupal\expose_status_details\Plugin\ExposeStatusPlugin\Details;

/**
 * Test Details.
 *
 * @group expose_status
 */
#[Group('expose_status')]
class DetailsTest extends TestCase {

  /**
   * Test for alterResponse().
   *
   * @cover ::alterResponse
   */
  public function testAlterResponse() {
    $object = $this->getMockBuilder(Details::class)
      // NULL = no methods are mocked; otherwise list the methods here.
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    $output = [];

    $object->alterResponse(new Request(), [
      'raw' => [
        'a' => [
          'severity' => 1,
        ],
        'b' => [
          'severity' => 2,
        ],
      ],
    ], $output);

    $message = 'Details should be added to output';
    $expected = [
      'details' => [
        'a' => 1,
        'b' => 2,
      ],
    ];

    if ($output != $expected) {
      print_r([
        'message' => $message,
        'output' => $output,
        'expected' => $expected,
      ]);
    }

    $this->assertTrue($output == $expected, $message);
  }

}
