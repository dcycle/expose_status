<?php

namespace Drupal\Tests\expose_status\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\TestCase;
use Drupal\expose_status\ExposeStatusPluginCollection;

/**
 * Test ExposeStatusPluginCollection.
 *
 * @group expose_status
 */
#[Group('expose_status')]
class ExposeStatusPluginCollectionTest extends TestCase {

  /**
   * Test for pluginDefinitions().
   *
   * @param string $message
   *   The test message.
   * @param array $input
   *   The mock definitions.
   * @param array $expected
   *   The expected output.
   *
   * @cover ::pluginDefinitions
   * @dataProvider providerPluginDefinitions
   */
  #[DataProvider('providerPluginDefinitions')]
  public function testPluginDefinitions(string $message, array $input, array $expected) {
    $object = $this->getMockBuilder(ExposeStatusPluginCollection::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([
        'pluginManager',
      ])
      ->disableOriginalConstructor()
      ->getMock();

    // @codingStandardsIgnoreStart
    $object->method('pluginManager')
      ->willReturn(new class($input) {

      /**
       * The mock plugin definitions.
       *
       * @var array
       */
      private array $input;

      public function __construct(array $input) {
        $this->input = $input;
      }

      public function getDefinitions(): array {
        return $this->input;
      }

    });

    $output = $object->pluginDefinitions();

    if ($output != $expected) {
      print_r([
        'message' => $message,
        'output' => $output,
        'expected' => $expected,
      ]);
    }

    $this->assertTrue($output == $expected, $message);
    // @codingStandardsIgnoreEnd
  }

  /**
   * Provider for testPluginDefinitions().
   */
  public static function providerPluginDefinitions() {
    return [
      [
        'message' => 'Already sorted',
        'input' => [
          'a' => [
            'weight' => 1,
          ],
          'b' => [
            'weight' => 2,
          ],
        ],
        'expected' => [
          'a' => [
            'weight' => 1,
          ],
          'b' => [
            'weight' => 2,
          ],
        ],
      ],
      [
        'message' => 'Not sorted',
        'input' => [
          'a' => [
            'weight' => 3,
          ],
          'b' => [
            'weight' => 2,
          ],
        ],
        'expected' => [
          'b' => [
            'weight' => 2,
          ],
          'a' => [
            'weight' => 3,
          ],
        ],
      ],
    ];
  }

  /**
   * Test for plugins().
   *
   * @param string $message
   *   The test message.
   * @param array $input
   *   The input.
   * @param array $expected
   *   The expected result; ignored if an exception is expected.
   *
   * @cover ::plugins
   * @dataProvider providerPlugins
   */
  #[DataProvider('providerPlugins')]
  public function testPlugins(string $message, array $input, array $expected) {
    $object = $this->getMockBuilder(ExposeStatusPluginCollection::class)
      // [] no methods are mocked; otherwise list the methods here.
      ->onlyMethods([
        'pluginDefinitions',
        'pluginManager',
      ])
      ->disableOriginalConstructor()
      ->getMock();

    // @codingStandardsIgnoreStart
    $object->method('pluginDefinitions')
      ->willReturn($input);
    $object->method('pluginManager')
      ->willReturn(new class() {
        function __construct() {}
        function createInstance($x) {
          return 'instance of ' . $x;
        }
      });

    $object->expects($this->once())
      ->method('pluginDefinitions');
    $output = $object->plugins(TRUE);
    $object->expects($this->never())
      ->method('pluginDefinitions');
    $output2 = $object->plugins();

    $this->assertTrue($output == $output2, 'static memory works.');

    if ($output != $expected) {
      print_r([
        'output' => $output,
        'expected' => $expected,
      ]);
    }

    $this->assertTrue($output == $expected, $message);
    // @codingStandardsIgnoreEnd
  }

  /**
   * Provider for testPlugins().
   */
  public static function providerPlugins() {
    return [
      [
        'message' => 'Plugins exist',
        'input' => [
          'plugin_id_1' => 'whatever',
          'plugin_id_2' => 'whatever',
        ],
        'expected' => [
          'plugin_id_1' => 'instance of plugin_id_1',
          'plugin_id_2' => 'instance of plugin_id_2',
        ],
      ],
      [
        'message' => 'No plugin',
        'input' => [],
        'expected' => [],
      ],
    ];
  }

}
