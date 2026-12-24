<?php
/**
* 2FA for Zen Cart 1.5.7k German
* Zen Cart German Specific
* @copyright Copyright 2003-2026 Zen Cart Development Team
* Zen Cart German Version - www.zen-cart-pro.at
* @copyright Portions Copyright 2003 osCommerce
* @license https://www.zen-cart-pro.at/license/3_0.txt GNU General Public License V3.0
* @version $Id: 1_0_0.php 2026-12-23 16:20:16Z webchills $
*/

// check if mfa column already exists - if not add it
$sql ="SHOW COLUMNS FROM ".TABLE_ADMIN." LIKE 'mfa'";
$result = $db->Execute($sql);
if(!$result->RecordCount())
{
$sql = "ALTER TABLE ".TABLE_ADMIN." ADD mfa text DEFAULT NULL";
$db->Execute($sql);
}
// create new table
$db->Execute("CREATE TABLE IF NOT EXISTS admin_expired_tokens (
admin_name varchar(44) NOT NULL default '',
otp_code varchar(32) NOT NULL default '',
used_date timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
PRIMARY KEY  (used_date, otp_code, admin_name),
KEY idx_admin_name_otp_code_zen (admin_name, otp_code))");

$db->Execute(" SELECT @gid:=configuration_group_id
FROM ".TABLE_CONFIGURATION_GROUP."
WHERE configuration_group_title= '2FA'
LIMIT 1;");

// add new configuration
$db->Execute("INSERT IGNORE INTO ".TABLE_CONFIGURATION." (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added, use_function, set_function) VALUES
('MFA Multi-Factor Authentication Required', 'MFA_ENABLED', 'False', 'Enable 2-Factor authentication for Admin users', @gid, 1, NOW(), NULL, 'zen_cfg_select_option(array(\'True\', \'False\'),')");
// add new configuration translation
$db->Execute("REPLACE INTO ".TABLE_CONFIGURATION_LANGUAGE." (configuration_title, configuration_key, configuration_description, configuration_language_id) VALUES
('MFA Multi-Faktor Authentifizierung aktivieren?', 'MFA_ENABLED','Wollen Sie die 2-Faktor Authentifizierung für Admin User aktivieren?', 43)");
$admin_page = 'config2FA';
// delete configuration menu
$db->Execute("DELETE FROM " . TABLE_ADMIN_PAGES . " WHERE page_key = '" . $admin_page . "' LIMIT 1;");
// add configuration menu
if (!zen_page_key_exists($admin_page)) {
$db->Execute(" SELECT @gid:=configuration_group_id
FROM ".TABLE_CONFIGURATION_GROUP."
WHERE configuration_group_title= '2FA'
LIMIT 1;");

$db->Execute("INSERT IGNORE INTO " . TABLE_ADMIN_PAGES . " (page_key,language_key,main_page,page_params,menu_key,display_on_menu,sort_order) VALUES 
('config2FA','BOX_CONFIGURATION_2FA','FILENAME_CONFIGURATION',CONCAT('gID=',@gid),'configuration','Y',@gid)");
$messageStack->add('2FA Konfiguration erfolgreich hinzugefügt.', 'success');  
}
