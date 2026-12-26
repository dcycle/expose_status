<?php

namespace Drupal\Tests\expose_status_severity\Unit\Plugin\ExposeStatusPlugin;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\expose_status_severity\Plugin\ExposeStatusPlugin\SeverityLevel;
use Symfony\Component\HttpFoundation\Request;

/**
 * Tests SeverityLevel.
 *
 * @group expose_status
 */
#[Group('expose_status')]
class SeverityLevelTest extends TestCase {

  /**
   * Tests alterResponse().
   *
   * @param string $message
   *   The test message.
   * @param array $result
   *   The mock value of result.
   * @param array $response
   *   The mock value of response to be altered.
   * @param string $get
   *   The mock value of the "level" GET parameter.
   * @param array $expected
   *   The expected altered response.
   *
   * @dataProvider providerAlterResponse
   */
  #[DataProvider('providerAlterResponse')]
  public function testAlterResponse(
    string $message,
    array $result,
    array $response,
    string $get,
    array $expected,
  ): void {
    $object = $this->getMockBuilder(SeverityLevel::class)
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
       *   The level parameter.
       */
      public function __construct(string $get) {
        $this->parameters = [
          'level' => $get,
          'only_above_level' => '',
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

    $output = $response;

    $object->alterResponse($request, $result, $output);

    $this->assertEquals($expected, $output, $message);
  }

  /**
   * Provider for testAlterResponse().
   */
  public static function providerAlterResponse(): array {
    return [
      [
        'message' => 'basic case, no altering',
        'result' => [
          'raw' => [
            'hello' => [
              'severity' => 10,
            ],
            'world' => [
              'severity' => 11,
            ],
          ],
        ],
        'response' => [
          'status' => 'anything',
        ],
        'get' => '',
        'expected' => [
          'status' => 'anything',
        ],
      ],
      [
        'message' => 'altering does not apply',
        'result' => [
          'raw' => [
            'hello' => [
              'severity' => 10,
            ],
            'world' => [
              'severity' => 15,
            ],
          ],
        ],
        'response' => [
          'status' => 'anything',
        ],
        'get' => '400',
        'expected' => [
          'status' => 'ok',
        ],
      ],
      [
        'message' => 'altering applies to one',
        'result' => [
          'raw' => [
            'hello' => [
              'severity' => 10,
            ],
            'world' => [
              'severity' => 15,
            ],
          ],
        ],
        'response' => [
          'status' => 'anything',
        ],
        'get' => '12',
        'expected' => [
          'status' => 'issues found; please check',
        ],
      ],
      [
        'message' => 'altering applies to all',
        'result' => [
          'raw' => [
            'hello' => [
              'severity' => 10,
            ],
            'world' => [
              'severity' => 15,
            ],
          ],
        ],
        'response' => [
          'status' => 'anything',
        ],
        'get' => '-12',
        'expected' => [
          'status' => 'issues found; please check',
        ],
      ],
      [
        'message' => 'float',
        'result' => [
          'raw' => [
            'hello' => [
              'severity' => 10,
            ],
            'world' => [
              'severity' => 15,
            ],
          ],
        ],
        'response' => [
          'status' => 'anything',
        ],
        'get' => '-12.60',
        'expected' => [
          'status' => 'issues found; please check',
        ],
      ],
      [
        'message' => 'undecipherable get parameter',
        'result' => [
          'raw' => [
            'hello' => [
              'severity' => 10,
            ],
            'world' => [
              'severity' => 11,
            ],
          ],
        ],
        'response' => [
          'status' => 'anything',
        ],
        'get' => 'hello world bla bla bla <&hello>',
        'expected' => [
          'status' => 'anything',
        ],
      ],
    ];
  }

}
