<?php

namespace Drupal\expose_status\Plugin\ExposeStatusPlugin;

use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\update\UpdateManagerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Drupal\expose_status\ExposeStatusPluginBase;

/**
 * Prepares the system by making sure update info is up-to-date.
 *
 * @ExposeStatusPluginAnnotation(
 *   id = "expose_status_plugin_update_info",
 *   description = @Translation("Prepares the system by making sure update info is up-to-date."),
 *   weight = 100,
 *   examples = {
 *   },
 * )
 */
class PrepUpdates extends ExposeStatusPluginBase implements ContainerFactoryPluginInterface {

  /**
   * The plugin configuration.
   *
   * @var array
   */
  protected $configuration;

  /**
   * The plugin ID.
   *
   * @var string
   */
  protected $pluginId;

  /**
   * The plugin definition.
   *
   * @var mixed
   */
  protected $pluginDefinition;

  /**
   * The update manager.
   *
   * @var \Drupal\update\UpdateManagerInterface
   */
  protected $updateManager;

  /**
   * Constructs a PrepUpdates plugin.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, UpdateManagerInterface $update_manager) {
    $this->configuration = $configuration;
    $this->pluginId = $plugin_id;
    $this->pluginDefinition = $plugin_definition;
    $this->updateManager = $update_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('update.manager')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function prepare() {
    // This makes the update info up-to-date so that if you update a module,
    // that fact will be reflected immediately.
    if (function_exists('update_get_available')) {
      $this->updateManager->getAvailable(TRUE);
    }
  }

}
