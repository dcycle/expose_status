<?php

namespace Drupal\Tests\expose_status_ignore\Unit\Plugin\ExposeStatusPlugin;

use Drupal\expose_status_ignore\Plugin\ExposeStatusPlugin\IgnoreLines;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;

/**
 * Tests the IgnoreLines plugin.
 *
 * @group expose_status
 */
#[Group('expose_status')]
class IgnoreLinesTest extends TestCase {

  /**
   * Tests alterResult().
   */
  #[DataProvider('providerAlterResult')]
  public function testAlterResult(
    string $message,
    array $result,
    string $ignore,
    string $ignore_negate,
    array $expected,
  ): void {
    $object = $this->getMockBuilder(IgnoreLines::class)
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    // Mock the query parameter bag.
    $query = new class($ignore, $ignore_negate) {

      /**
       * Stores the mock query parameters.
       *
       * @var array
       */
      private array $parameters;

      /**
       * Constructs the mock query parameter object.
       *
       * @param string $ignore
       *   The ignore parameter.
       * @param string $ignore_negate
       *   The ignore negate parameter.
       */
      public function __construct(string $ignore, string $ignore_negate) {
        $this->parameters = [
          'ignore' => $ignore,
          'ignore_negate' => $ignore_negate,
        ];
      }

      /**
       * Gets a query parameter.
       */
      public function get(string $key, $default = NULL) {
        return $this->parameters[$key] ?? $default;
      }

    };

    // Create a Request with an explicitly declared query property.
    $request = new class($query) extends Request {

      /**
       * Mock query parameter object.
       *
       * @var object
       */
      public $query;

      public function __construct($query) {
        $this->query = $query;
      }

    };

    $output = $result;

    $object->alterResult($request, $output);

    $this->assertSame($expected, $output, $message);
  }

  /**
   * Provides test cases.
   */
  public static function providerAlterResult(): array {
    $result = [
      'raw' => [
        'hello' => 'whatever',
        'world' => 'whatever',
      ],
    ];

    return [
      'basic case, no altering' => [
        'basic case, no altering',
        $result,
        '',
        '',
        $result,
      ],
      'remove non-existent key' => [
        'remove non-existent key',
        $result,
        'unknown',
        '',
        $result,
      ],
      'remove hello' => [
        'remove hello',
        $result,
        'hello',
        '',
        [
          'raw' => [
            'world' => 'whatever',
          ],
        ],
      ],
      'remove hello and non-existent key' => [
        'remove hello and non-existent key',
        $result,
        'hello,unknown',
        '',
        [
          'raw' => [
            'world' => 'whatever',
          ],
        ],
      ],
      'remove everything' => [
        'remove everything',
        $result,
        'hello,world',
        '',
        ['raw' => []],
      ],
      'negate hello' => [
        'negate hello',
        $result,
        'hello',
        '1',
        [
          'raw' => [
            'hello' => 'whatever',
          ],
        ],
      ],
      'negate world' => [
        'negate world',
        $result,
        'world',
        '1',
        [
          'raw' => [
            'world' => 'whatever',
          ],
        ],
      ],
      'negate multiple keys' => [
        'negate multiple keys',
        $result,
        'hello,world',
        '1',
        $result,
      ],
    ];
  }

}
