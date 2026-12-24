# 157-modul-2fa-admin
Zwei-Faktor-Authentifizierung (2FA) für Admin Login für Zen Cart 1.5.7 deutsch

## Hinweis: 
Freigegebene getestete Versionen für den Einsatz in Livesystemen ausschließlich unter Releases herunterladen:
* https://github.com/zencartpro/157-modul-2fa-admin/releases

## Sinn und Zweck:
* Dieses Modul integriert eine Zwei-Faktor-Authentifizierung (auch als 2FA oder MFA bekannt) für das Admin Login in die deutsche Zen Cart Version 1.5.7
* Das bezieht sich rein auf den Adminbereich, das Login für ShopkundInnen im Frontend hat damit nichts zu tun und bleibt genauso wie es ist.
* Für alle 1.5.7k deutsch Shops empfohlen!
* Verwenden Sie eine Zwei-Faktor-Authentifizierung generell für Logins wo immer sie angeboten wird!

## Features:
* Jeder Admin-User richtet nach Aktivierung des Moduls seine eigene 2FA individuell ein. 
* Unterstützt werden zwei Authentifizierungsmethoden:
* Google Authenticator oder ähnliche mit Einmal-Passcodes kompatible App (z.B: Google Authenticator, Microsoft Authenticator, Stratum, 2FAS, Bitwarden Authenticator, Ente Auth, Duo Mobile, usw.) oder
* Empfang eines Codes per E-Mail bei jedem Anmeldeversuch

## Voraussetzungen:
* Dieses Modul kann nur in Zen Cart 1.5.7k deutsch verwendet werden. 
* Stellen Sie sicher, dass Sie Ihren Shop auf die neueste 1.5.7k Version aktualisiert haben, bevor Sie dieses Modul installieren.

## Installation

WICHTIG
* Dieses Modul erst in einem Testsystem einbauen und dort konfigurieren/testen und sich mit der Funktionsweise vertraut machen
* Erst dann in einem Liveshop einsetzen! 
* Sichern Sie unbedingt alle Dateien Ihres Shops per FTP und sichern Sie die Datenbank mit phpMyAdmin oder anderen geeigneten Tools!

Die Installation verläuft in folgenden Schritten, halten Sie diesen Ablauf ein:

1. Benennen Sie Im Ordner NEUE DATEIEN den Ordner DEINADMIN auf den Namen Ihres Adminverzeichnisses um
2. Laden Sie dann den Inhalt des Ordners NEUE DATEIEN in der vorgegebenen Struktur in Ihr Shopverzeichnis hoch, dabei werden keine bestehenden Dateien überschrieben
3. Im Ordner GEAENDERTE DATEIEN den Ordner DEINADMIN auf den Namen Ihres Adminverzeichnisses umbenennen.
Dieses Modul ändert die folgenden Dateien in ihrem Adminverzeichnis:
* DEINADMIN/admin_account.php
* DEINADMIN/login.php
* DEINADMIN/users.php
* DEINADMIN/includes/functions/admin_access.php
* DEINADMIN/includes/init_includes/init_admin_auth.php
* DEINADMIN/includes/init_includes/init_general_funcs.php
* DEINADMIN/includes/languages/german.php
* DEINADMIN/includes/languages/english.php
* DEINADMIN/includes/languages/german/admin_account.php
* DEINADMIN/includes/languages/german/email_extras.php
* DEINADMIN/includes/languages/german/users.php
* DEINADMIN/includes/languages/english/admin_account.php
* DEINADMIN/includes/languages/english/email_extras.php
* DEINADMIN/includes/languages/english/users.php
4. Sollten Sie bereits einmal Änderungen an diesen Dateien vorgenommen haben (z.B. durch den Einbau anderer Erweiterungen), dann laden Sie diese Dateien nun keinesfalls einfach so hoch.
Stattdessen vergleichen Sie sie mit den entsprechenden Dateien in Ihrem Shop und nehmen die Änderungen manuell per WinMerge oder BeyondCompare vor.
Laden Sie die Dateien danach in das Adminverzeichnis Ihres Shops hoch und überschreiben die bestehenden damit.
5. Loggen Sie sich nun in Ihre Zen Cart Administration ein und clicken auf irgendeinen Menüpunkt. Sie sehen eine grüne Erfolgsmeldung, dass das 2FA Modul erfolgreich installiert wurde. Unter Konfiguration ist nun der neue Menüpunkt Zwei-Faktor-Authentifizierung vorhanden.
6. Stellen Sie dort MFA Multi-Faktor Authentifizierung aktivieren? auf True. Das ist der generelle Schalter, mit dem auch die gesamte Funktionalität wieder deaktiviert werden kann.

## Konfiguration/Ersteinrichtung

Loggen Sie sich nun aus der Administration aus und wieder ein.<br>    
Da Sie die 2FA vorher generell aktiviert haben, werden Sie nun aufgefordert die Ersteinrichtung abzuschließen.<br>
Wählen Sie wie Sie die 2FA für diesen Adminuser nutzen wollen. Entweder per App (empfohlen) oder per Zusendung eines Codes per Email.<br> 
Je nachdem schließen Sie die Einrichtung durch Scannen des angezeigten QR Codes in Ihrer Authenticator-App oder durch Eingabe des per Email versandten 6-stelligen Codes ab.<br>  
Fertig<br>
Ab sofort werden Sie zum Admin Login mit diesem User immer die gewählte 2-Faktor Methode nutzen müssen.<br>  
Wenn Sie in Ihrem Shop mehrere Administratoren haben, dann lassen Sie die Ersteinrichtigung nun auch von Ihren anderen Administratoren durchführen.<br>

## Zurücksetzen der 2FA für einen bestimmten Admin User
In der Zen Cart Administration haben Sie unter Administratoren > Admin User nun zusätzliche Optionen zur Verfügung.<br>  
Wenn ein Admin-User die 2FA für sein Konto eingerichtet hat, aber Probleme bei der Nutzung hat und die 2FA zurücksetzen muss, um sie neu einzurichten (oder wenn er die Authenticator App gewechselt hat und eine neue Einrichtung benötigt) oder die MFA-Methode wechseln möchte (App vs. E-Mail):<br>  
Verwenden Sie den Button „Zurücksetzen“ neben seinem Namen und anschließend die Schaltfläche „Bestätigen“.<br>  
Dadurch werden alle bisherigen 2FA-Codes für sein Konto gelöscht (das bedeutet, dass er alle alten 2FA-Einrichtungen für den Admin-Bereich in seinen Apps für Einmal-Passcodes löschen sollte).<br> 
Bei der nächsten Anmeldung wird er dann aufgefordert, die MFA erneut einzurichten.

## 2FA für einen bestimmten Benutzer deaktivieren
Sie können die 2FA benutzerspezifisch unter Administratoren > Admin User auch für einen User komplett deaktivieren.<br>  
Falls für das Konto bereits 2FA eingerichtet ist, können Sie diese erst „Zurücksetzen“ (und durch Bestätigen) entfernen.<br>  
Und danach mit der Schaltfläche „Ausnehmen“ für den User deaktivieren<br>
Dadurch wird 2FA für den ausgewählten Admin User ab seiner nächsten Anmeldung deaktiviert und das Login so wie früher rein mit dem Passwort möglich sein.

## 2FA für die gesamte Website deaktivieren
Wenn Sie die 2FA nicht mehr verwenden möchten, können Sie die Funktionalität generell unter Konfiguration > Zwei-Faktor-Authentifierung komplett deaktivieren

## Notfall - Sie können als einziger Super Admin nicht mehr einloggen, da z.B. Smartphone verloren
In diesem Fall können Sie die 2FA ja nicht mehr via Shopadministration deaktivieren.<br> 
Deaktivieren Sie die 2FA daher in der Datenbank und stellen Sie MFA_ENABLED von True auf False  
