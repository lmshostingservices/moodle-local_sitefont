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
 * Change Site Font - Library functions
 *
 * This file provides the legacy callback for Moodle 4.0-4.3 only.
 * Moodle 4.4+ uses the hook system defined in db/hooks.php.
 *
 * @package    local_sitefont
 * @copyright  2025 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Only define the legacy callback if the new hook system doesn't exist.
// This prevents the deprecation warning in Moodle 4.4+.
if (!class_exists('\core\hook\output\before_standard_head_html_generation')) {
    /**
     * Add the font settings to the page head (legacy callback, Moodle 4.0 to 4.3).
     *
     * On Moodle 4.4 and later the before_standard_head_html_generation hook does this.
     *
     * @return string HTML for the page head.
     */
    function local_sitefont_before_standard_html_head() {
        return \local_sitefont\hook_callbacks::get_font_output();
    }
}
