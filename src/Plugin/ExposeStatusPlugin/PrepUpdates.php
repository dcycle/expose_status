<?php

namespace Drupal\expose_status\Plugin\ExposeStatusPlugin;

use Drupal\update\UpdateManagerInterface;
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
class PrepUpdates extends ExposeStatusPluginBase {

  /**
   * {@inheritdoc}
   */
  public function prepare() {
    // @phpstan-ignore-next-line
    echo \Drupal::VERSION;
    // @phpstan-ignore-next-line
    if (\Drupal::moduleHandler()->loadInclude('update', 'inc', 'update.compare')) {
      echo TRUE;
    }

    // @phpstan-ignore-next-line
    if (\Drupal::moduleHandler()->moduleExists('update')) {
      // @phpstan-ignore-next-line
      \Drupal::service(UpdateManagerInterface::class)->getAvailable(TRUE);
    }
  }

}
