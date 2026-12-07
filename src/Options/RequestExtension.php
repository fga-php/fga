<?php

declare(strict_types=1);

namespace Fga\Options;

/**
 * Marker interface for driver-specific request options.
 *
 * Drivers read their own key from `RequestOptions::$extensions` and validate
 * the value against their concrete extension type.
 *
 * @api
 */
interface RequestExtension {}
