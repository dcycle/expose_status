<?php

namespace Drupal\Tests\expose_status_ignore\Unit\Plugin\ExposeStatusPlugin;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\expose_status_ignore\Plugin\ExposeStatusPlugin\IgnoreLines;
use Symfony\Component\HttpFoundation\Request;

/**
 * Tests IgnoreLines.
 *
 * @group expose_status
 */
#[Group('expose_status')]
class IgnoreLinesTest extends TestCase {

  /**
   * Tests alterResult().
   *
   * @param string $message
   *   The test message.
   * @param array $result
   *   The mock result.
   * @param string $get
   *   The ignore query parameter.
   * @param array $expected
   *   The expected result.
   *
   * @dataProvider providerAlterResult
   */
  #[DataProvider('providerAlterResult')]
  public function testAlterResult(
    string $message,
    array $result,
    string $get,
    array $expected,
  ): void {
    $object = $this->getMockBuilder(IgnoreLines::class)
      ->onlyMethods([])
      ->disableOriginalConstructor()
      ->getMock();

    // Create a mock query parameter object.
    $query = new class($get) {

      /**
       * The query parameters.
       *
       * @var array
       */
      private array $parameters;

      /**
       * Constructs the query parameter object.
       *
       * @param string $get
       *   The ignore parameter.
       */
      public function __construct(string $get) {
        $this->parameters = [
          'ignore' => $get,
          'ignore_negate' => '',
        ];
      }

      /**
       * Gets a query parameter.
       *
       * @param string $key
       *   The parameter name.
       *
       * @return string
       *   The parameter value.
       */
      public function get(string $key): string {
        return $this->parameters[$key] ?? '';
      }

    };

    // Create a request with an explicitly declared query property.
    $request = new class($query) extends Request {

      /**
       * Mock query parameter object.
       *
       * @var object
       */
      public $query;

      /**
       * Constructs the request.
       *
       * @param object $query
       *   The mock query parameter object.
       */
      public function __construct($query) {
        $this->query = $query;
      }

    };

    $output = $result;

    $object->alterResult($request, $output);

    $this->assertEquals($expected, $output, $message);
  }

  /**
   * Provider for testAlterResult().
   */
  public static function providerAlterResult(): array {
    return [
      [
        'message' => 'basic case, no altering',
        'result' => [
          'raw' => [
            'hello' => 'whatever',
            'world' => 'whatever',
          ],
        ],
        'get' => '',
        'expected' => [
          'raw' => [
            'hello' => 'whatever',
            'world' => 'whatever',
          ],
        ],
      ],
      [
        'message' => 'remove non-exisitant',
        'result' => [
          'raw' => [
            'hello' => 'whatever',
            'world' => 'whatever',
          ],
        ],
        'get' => 'key does not exist',
        'expected' => [
          'raw' => [
            'hello' => 'whatever',
            'world' => 'whatever',
          ],
        ],
      ],
      [
        'message' => 'remove hello',
        'result' => [
          'raw' => [
            'hello' => 'whatever',
            'world' => 'whatever',
          ],
        ],
        'get' => 'hello',
        'expected' => [
          'raw' => [
            'world' => 'whatever',
          ],
        ],
      ],
      [
        'message' => 'remove hello and non-existant',
        'result' => [
          'raw' => [
            'hello' => 'whatever',
            'world' => 'whatever',
          ],
        ],
        'get' => 'hello,some other key',
        'expected' => [
          'raw' => [
            'world' => 'whatever',
          ],
        ],
      ],
      [
        'message' => 'remove everything',
        'result' => [
          'raw' => [
            'hello' => 'whatever',
            'world' => 'whatever',
          ],
        ],
        'get' => 'hello,world',
        'expected' => [
          'raw' => [],
        ],
      ],
    ];
  }

}
