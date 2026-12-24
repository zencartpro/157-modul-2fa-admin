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

define('HEADING_TITLE','Admin Login Confirmation');
define('TEXT_MFA_INTRO','Please enter the OTP code from your Authenticator app below.');
define('TEXT_MFA_BOTTOM','If you have lost access to your Authenticator app, please contact the storeowner.');
define('TEXT_SUBMIT','Submit');
define('TEXT_MFA_INPUT','enter code');
define('TEXT_MFA_SELECT','Select a method for Multi-Factor Authentication:');
define('ERROR_WRONG_CODE','The token you entered is invalid.');
define('ERROR_SECURITY_ERROR','There was a security error when trying to login.');
define('TEXT_ERROR_ATTEMPTED_MFA_LOGIN_WITHOUT_CSRF_TOKEN','Invalid CSRF token during MFA validation');
define('TEXT_ERROR_ATTEMPTED_ADMIN_MFA_LOGIN_WITH_INVALID_CODE','Invalid MFA token during two-factor-auth');