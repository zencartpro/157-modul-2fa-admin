<?php
/**
 * 2FA for Zen Cart 1.5.7k German
 * Zen Cart German Specific
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * Zen Cart German Version - www.zen-cart-pro.at
 * @copyright Portions Copyright 2003 osCommerce
 * @license https://www.zen-cart-pro.at/license/3_0.txt GNU General Public License V3.0
 * @version $Id: mfa.php 2026-12-23 16:55:16Z webchills $
 */

define('HEADING_TITLE', 'Bestätigung der Admin-Anmeldung');
define('TEXT_MFA_INTRO', 'Bitte geben Sie unten den OTP-Code aus Ihrer Authenticator-App ein.');
define('TEXT_MFA_BOTTOM','Wenn Sie keinen Zugriff mehr auf Ihre Authenticator-App haben, wenden Sie sich bitte an den Shopbetreiber.');
define('TEXT_SUBMIT','Absenden');
define('TEXT_MFA_INPUT','Code eingeben');
define('TEXT_MFA_SELECT','Wählen Sie eine Methode für die Multi-Faktor-Authentifizierung aus:');
define('ERROR_WRONG_CODE','Das von Ihnen eingegebene Token ist ungültig.');
define('ERROR_SECURITY_ERROR','Beim Anmeldeversuch ist ein Sicherheitsfehler aufgetreten.');
define('TEXT_ERROR_ATTEMPTED_MFA_LOGIN_WITHOUT_CSRF_TOKEN','Ungültiges CSRF-Token bei der MFA-Validierung');
define('TEXT_ERROR_ATTEMPTED_ADMIN_MFA_LOGIN_WITH_INVALID_CODE','Ungültiges MFA-Token bei der Zwei-Faktor-Authentifizierung');