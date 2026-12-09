<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Change Site Font - Language strings
 *
 * @package    local_sitefont
 * @copyright  2025 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['apicredentials'] = 'LMS Labs licence';
$string['apicredentials_desc'] = 'This plugin needs a one-time unlock for your site. Enter your LMS Labs Site ID and API key here (or once in LMS Labs Central Config). Both are on your dashboard at lms-labs.com.';
$string['apikey'] = 'API key';
$string['apikey_desc'] = 'Your API key from your LMS Labs dashboard.';
$string['bodysize'] = 'Body font size';
$string['bodysize_desc'] = 'The base font size for body text throughout the site.';
$string['bodyweight'] = 'Body font weight';
$string['bodyweight_desc'] = 'The font weight for body text. 400 is normal, 300 is light, 500 is medium.';
$string['centralconfig_fallback'] = 'Only needed if LMS Labs Central Config is not set up; Central Config is used first.';
$string['fontfamily'] = 'Font family';
$string['fontfamily_desc'] = 'Select the site-wide font family. All fonts are loaded from Google Fonts with optimized weights for both body text and headings.';
$string['fontsettings'] = 'Font Settings';
$string['headingscale'] = 'Heading size scale';
$string['headingscale_desc'] = 'A multiplier applied to all heading sizes. Use this to make headings proportionally larger or smaller.';
$string['headingweight'] = 'Heading font weight';
$string['headingweight_desc'] = 'The font weight for headings (h1-h6). 600 is semi-bold, 700 is bold.';
$string['lineheight'] = 'Line height';
$string['lineheight_desc'] = 'The line height (spacing between lines) for body text. 1.5 is standard, higher values are more relaxed.';
$string['plugin_locked'] = 'Plugin Locked';
$string['plugin_unlocked'] = 'Unlocked';
$string['pluginadministration'] = 'Change Site Font administration';
$string['pluginname'] = 'Change Site Font';
$string['privacy:metadata:googlefonts'] = 'When the chosen font is a Google font, each visitor\'s browser loads it from Google Fonts (fonts.googleapis.com). The plugin stores no personal data.';
$string['privacy:metadata:googlefonts:ipaddress'] = 'The visitor\'s IP address and browser details, sent by the browser when it requests the font.';
$string['privacy:metadata:lmslabs'] = 'The plugin checks its one-time unlock with LMS Labs (lms-labs.com). No user data is sent.';
$string['privacy:metadata:lmslabs:siteid'] = 'The site\'s LMS Labs Site ID and API key.';
$string['siteid'] = 'Site ID';
$string['siteid_desc'] = 'Your Site ID from your LMS Labs dashboard.';
$string['unlock_required'] = 'This plugin is locked. It needs a one-time unlock of {$a} LMS Labs credits for this site. Add your LMS Labs Site ID and API key (in LMS Labs Central Config or in this plugin\'s settings) and keep at least {$a} credits in your account: the plugin then unlocks itself. You can buy credits at lms-labs.com.';
