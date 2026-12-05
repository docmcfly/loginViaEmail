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

$EM_CONF[$_EXTKEY] = array(
    'title' => 'Login via email',
    'description' => 'Allows a frontend login with the e-mail address instead of the username',
    'category' => 'misc',
    'version' => '6.1.1',
    'state' => 'stable',
    'uploadfolder' => false,
    'clearcacheonload' => false,
    'author' => 'C. Gogolin',
    'author_email' => 'service@cylancer.net',
    'author_company' => NULL,
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.4-14.3.99',
            'php' => '8.2.0-8.5.99'
        ],
        'conflicts' => [],
        'suggests' => []
    ]
);