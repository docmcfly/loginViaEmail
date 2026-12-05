<?php

/**
 *
 * This file is part of the "login via email" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025-2026 C. Gogolin <service@cylancer.net>
 *
 */

use Cylancer\Loginviaemail\Services\EMailFrontendUserAuthenticationService;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') || die('Access denied.');

// Finds the frontend user by e-mail address. Priority 60 > 50 (core service), so this
// service is asked first. The password is checked by the core service ("authUserFE").
ExtensionManagementUtility::addService(
    'loginviaemail',
    'auth',
    EMailFrontendUserAuthenticationService::class,
    [
        'title' => 'Login via email',
        'description' => 'Allows a frontend login with the e-mail address instead of the username',
        'subtype' => 'getUserFE',
        'available' => true,
        'priority' => 60,
        'quality' => 50,
        'os' => '',
        'exec' => '',
        'className' => EMailFrontendUserAuthenticationService::class,
    ]
);
