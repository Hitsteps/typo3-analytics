<?php

declare(strict_types=1);

/*
 * This file is part of the Hitsteps TYPO3 extension.
 *
 * Registers the frontend middleware stack entry. The heavy lifting lives in
 * Configuration/RequestMiddlewares.php, which is picked up by the TYPO3
 * middleware stack resolver once the extension is active.
 */

defined('TYPO3') or die('Access denied.');
