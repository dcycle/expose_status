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
 *   examples = {},
 * )
 */
class PrepUpdates extends ExposeStatusPluginBase implements ContainerFactoryPluginInterface {

  /**
   * The update manager.
   *
   * @var \Drupal\update\UpdateManagerInterface
   */
  protected $updateManager;

  /**
   * Constructs a PrepUpdates plugin.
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
    return new self(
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
    // Refresh update information.
    if (function_exists('update_get_available')) {
      update_get_available(TRUE);
    }
    else {
      $this->updateManager->getAvailable(TRUE);
    }
  }

}
