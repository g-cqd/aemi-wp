<?php

declare(strict_types=1);

namespace AemiCompanion;

/**
 * Contract implemented by every feature class wired by the plugin bootstrap.
 *
 * Allows {@see Plugin::registerFeatures()} to invoke `register()` without
 * runtime `method_exists()` guards.
 */
interface Feature {

	/**
	 * Wire the feature's WordPress hooks.
	 */
	public function register(): void;
}
