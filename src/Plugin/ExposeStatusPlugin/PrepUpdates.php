<?php

namespace Drupal\expose_status\Plugin\ExposeStatusPlugin;

use Drupal\Component\Plugin\ContainerFactoryPluginInterface;
use Drupal\expose_status\ExposeStatusPluginBase;
use Drupal\update\UpdateManagerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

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
   * The update manager service.
   *
   * @var \Drupal\update\UpdateManagerInterface
   */
  protected UpdateManagerInterface $updateManager;

  /**
   * Constructs a PrepUpdates plugin.
   *
   * @param array $configuration
   *   A configuration array containing information about the plugin instance.
   * @param string $plugin_id
   *   The plugin ID.
   * @param mixed $plugin_definition
   *   The plugin definition.
   * @param \Drupal\update\UpdateManagerInterface $update_manager
   *   The update manager service.
   */
  public function __construct(
    array $configuration,
    $plugin_id,
    $plugin_definition,
    UpdateManagerInterface $update_manager,
  ) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);
    $this->updateManager = $update_manager;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(
    ContainerInterface $container,
    array $configuration,
    $plugin_id,
    $plugin_definition,
  ): static {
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
    // Refresh update information so newly installed or updated modules
    // are reflected immediately.
    $this->updateManager->getAvailable(TRUE);
  }

}
