<?php

namespace Drupal\expose_status\Plugin\ExposeStatusPlugin;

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
    if (function_exists('update_get_available')) {
      // This makes the update info up-to-date so that if you update a module,
      // that fact will be reflected immediately. This function is deprecated,
      // but its replacement, UpdateManagerInterface::getAvailable(), does not
      // exist before Drupal 11.5.
      // @phpstan-ignore-next-line
      update_get_available(TRUE);
    }
  }

}
