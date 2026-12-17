<?php

namespace Drupal\expose_status\Attribute;

use Drupal\Component\Plugin\Attribute\Plugin;

/**
 * Defines an Expose Status Plugin attribute.
 */
#[\Attribute(\Attribute::TARGET_CLASS)]
class ExposeStatusPluginAttribute extends Plugin {

  /**
   * A brief, human-readable description of the modifier.
   *
   * @var \Drupal\Core\Annotation\Translation|string
   */
  public $description;

  /**
   * Examples of how to use the plugin.
   *
   * @var array
   */
  public $examples;

  /**
   * How this modifier should be ordered.
   *
   * @var float
   */
  public $weight;

  /**
   * Constructs an Expose Status Plugin attribute.
   *
   * @param array $values
   *   The plugin definition values.
   */
  public function __construct(array $values) {
    parent::__construct($values);

    $this->description = $values['description'] ?? '';
    $this->examples = $values['examples'] ?? [];
    $this->weight = $values['weight'] ?? 0;
  }

}
