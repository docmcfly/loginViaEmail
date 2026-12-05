# Typo3 Extension :: Login via email

With the core login (extension "Frontend Login", felogin), frontend users can only log in with
their username. The e-mail address stored in their user record cannot be used.

This extension adds an authentication service: if an e-mail address is entered in the username
field, the matching frontend user is looked up. The login only takes place if exactly one user
matches. The password is then checked by the TYPO3 core as usual.

## Change log

> Not every version listed here has been released. Especially during larger restructurings,
> intermediate steps are listed as versions of their own, so that it stays clear how the finally
> released state was reached.

* 6.1.1 :: MTN: Uniform file headers, license file renamed to LICENSE.txt. Title and description in ext_emconf.php aligned with composer.json. DOC: README rewritten in English with installation, behaviour and known issues.
* 6.1.0 :: UPD: The service now only finds the user (getUserFE); the password is checked by the core again. Other authentication services (authUserFE) with a lower priority are asked again (before, this extension ended the chain for every frontend login). The methods authUser(), checkPassword() and getServiceKey() of the service class were removed. FIX: This restores password rehashing, the log entries for failed logins and the timing attack protection, and avoids an error 500 for users with an invalid password hash. FIX: No more exception at login when the login form has no storage folder (empty pid list); the storage folder check of the core is used.
* 6.0.1 :: MTN: Complete the metadata in composer.json (PHP requirement, version, providesPackages), keep ext_emconf.php in sync; remove the empty ext_tables.php (deprecated in TYPO3 14); register the service with the correct extension key
* 6.0.0 :: TYPO3 13.4 and 14.3 compatibility

<details>
<summary>Versions before 6.0</summary>

* 5.1.0 :: Change service API
* 5.0.2 :: Clean coding
* 5.0.1 :: Add a extension icon
* 5.0.0 :: TYPO3 13.4 compatibility
* 4.0.0 :: TYPO3 12.4 compatibility
* 3.0.2 :: Small optimation
* 3.0.1 :: Update the extension icon
* 3.0.0 :: Initial

</details>

## Requirements

* TYPO3 13.4 or 14.3
* PHP 8.2 or newer
* A frontend login form, usually the core extension "Frontend Login" (felogin)

## Limitations

* Frontend users only. The backend login is not changed.
* The e-mail address is read from the field `email` of the frontend user record.
* An e-mail address that is stored for more than one user (in the storage folders of the login
  form) cannot be used for the login. These users have to log in with their username.

## Installation

1. Install the extension:
   * Composer mode: `composer require cylancer/loginviaemail`
   * Classic mode: install it in the Extension Manager (Admin Tools > Extensions).
2. Flush all caches (Admin Tools > Maintenance > Flush TYPO3 and PHP Cache).

There is nothing else to set up: no site set, no TypoScript, no database tables. The extension
works with the existing login form.

## Configuration

None needed. The service is registered with priority 60, so it runs before the core service
(priority 50). If you need to change this, you can override it in your `config/system/additional.php`
(or `typo3conf/system/additional.php` in classic mode):

```php
$GLOBALS['TYPO3_CONF_VARS']['T3_SERVICES']['auth'][\Cylancer\Loginviaemail\Services\EMailFrontendUserAuthenticationService::class]['priority'] = 60;
```

## Using

The user enters the e-mail address instead of the username in the login form, together with the
password. What happens:

| Entered value | Result |
| --- | --- |
| Username | Unchanged: the core finds the user by username. |
| E-mail address of exactly one user | This user is found, the core checks the password. |
| E-mail address of several users | Not found by e-mail; login fails unless the value is also a username. |
| E-mail address of a disabled or expired user, or of a user outside the storage folder of the login form | Not found, login fails. |

Spaces before and after the entered value are ignored.

## Known issues

* **A username that looks like an e-mail address:** If user A has the username `max@example.org`
  and user B has the e-mail address `max@example.org`, the value is ambiguous. This extension then
  does not pick a user, and the core logs in user A (match by username). User B has to log in with
  the username.
* **Upper and lower case** of the e-mail address: whether `Max@Example.org` matches
  `max@example.org` depends on the collation of your database (MySQL/MariaDB usually ignore the
  case, PostgreSQL does not).
