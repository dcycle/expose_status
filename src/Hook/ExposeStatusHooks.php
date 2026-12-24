<?php

namespace Drupal\expose_status\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\expose_status\ExposeStatusInterface;

/**
 * Provides hooks for expose_status.
 */
class ExposeStatusHooks {

  /**
   * Constructs the ExposeStatusHooks object.
   *
   * @param \Drupal\expose_status\ExposeStatusInterface $exposeStatus
   *   The expose status service.
   */
  public function __construct(
    protected ExposeStatusInterface $exposeStatus,
  ) {}

  /**
   * Implements hook_runtime_requirements().
   */
  #[Hook('runtime_requirements')]
  public function runtimeRequirements(): array {
    return $this->exposeStatus->hookRequirements('runtime');
  }

}
