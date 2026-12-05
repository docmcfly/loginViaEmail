<?php

declare(strict_types=1);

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

namespace Cylancer\Loginviaemail\Services;

use TYPO3\CMS\Core\Authentication\AbstractAuthenticationService;
use TYPO3\CMS\Core\Authentication\LoginType;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Database\Query\QueryHelper;
use TYPO3\CMS\Core\Database\Query\Restriction\DeletedRestriction;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * Finds the frontend user by the e-mail address entered as username.
 *
 * The service only looks up the user ("getUserFE"). The password is checked by the
 * core authentication service afterwards, so password rehashing, login logging and
 * the timing attack protection of the core stay active.
 */
class EMailFrontendUserAuthenticationService extends AbstractAuthenticationService
{
    private const EMAIL_COLUMN = 'email';

    /**
     * Returns the user whose username or e-mail address matches the entered value, but
     * only if exactly one user matches. Otherwise false is returned and the next service
     * (usually the core service, which searches by username) takes over.
     *
     * @return array<string, mixed>|false
     */
    public function getUser(): array|false
    {
        if (LoginType::tryFrom($this->login['status'] ?? '') !== LoginType::LOGIN) {
            return false;
        }
        $username = trim((string)($this->login['uname'] ?? ''));
        if ($username === '' || (string)($this->login['uident_text'] ?? '') === '') {
            // No password: the core service writes the log entry for this attempt.
            return false;
        }
        if (filter_var($username, FILTER_VALIDATE_EMAIL) === false) {
            // Plain username: nothing to do for this service.
            return false;
        }

        $table = (string)($this->db_user['table'] ?? '');
        $usernameColumn = (string)($this->db_user['username_column'] ?? '');
        if ($table === '' || $usernameColumn === '') {
            return false;
        }

        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)->getQueryBuilderForTable($table);
        // Same restrictions as the core: deleted records and the enable clause of the
        // user authentication (disabled, start/end time, storage folder check).
        $queryBuilder->getRestrictions()->removeAll()->add(GeneralUtility::makeInstance(DeletedRestriction::class));
        $username = $queryBuilder->createNamedParameter($username);
        $constraints = array_filter([
            $queryBuilder->expr()->or(
                $queryBuilder->expr()->eq($usernameColumn, $username),
                $queryBuilder->expr()->eq(self::EMAIL_COLUMN, $username)
            ),
            QueryHelper::stripLogicalOperatorPrefix((string)($this->db_user['enable_clause'] ?? '')),
        ]);

        // 0 rows: not found, 1 row: found, 2 rows: ambiguous.
        $rows = $queryBuilder
            ->select('*')
            ->from($table)
            ->where(...$constraints)
            ->setMaxResults(2)
            ->executeQuery()
            ->fetchAllAssociative();

        return count($rows) === 1 ? $rows[0] : false;
    }
}
