## [1.0.22] - 2026-12-09

### Fixed
- Privacy provider now also implements the request provider (export and delete do nothing, as no personal data is stored), as the lms-labs.com store requires.
- Privacy: the plugin now declares that visitors' browsers load Google fonts from Google Fonts, and that the unlock check talks to LMS Labs. It still stores no personal data.

## [1.0.21] - 2026-12-06

### Fixed
- The locked message said the plugin needed 1000 AI credits and pointed to an "AI Grader dashboard". It now gives the real price, a one-time unlock of 50 LMS Labs credits, and says where to enter the Site ID and API key.
- The plugin now unlocks itself when the site has 50 credits (it waited for 1000 before).
- On Moodle 4.4 and later the chosen font was applied even while the plugin was locked. The licence check now applies on every Moodle version.
- A locked site could lose its theme's font: Moodle loaded the plugin's font rules on every page even though the font settings were only set once unlocked. The rules now load only while the plugin is unlocked.
- A locked site no longer asks lms-labs.com on every page load; the answer is kept for five minutes, and the plugin's settings page always checks afresh.

## [v1.0.20] - 2026-08-29

### Changed
- RELEASE RECOVERY: Republished the reviewed authoritative source under a new immutable tag because the historical tag contained a different source tree. No functional changes.

# Changelog - Change Site Font

All notable changes to this plugin will be documented in this file.

## [1.0.5] - 2025-12-22

### Changed
- Default body size changed from 14px to 16px
- Updated settings labels to reflect new default

## [1.0.4] - 2025-12-22

### Fixed
- FontAwesome icon preservation (help icons, tooltips now display correctly)
- Added specific CSS rules to restore icon fonts

## [1.0.3] - 2025-12-22

### Enhanced
- Added !important CSS overrides for admin/settings pages
- Extended font coverage to all Moodle page layouts
- Added coverage for drawers, modals, tables, quiz elements

## [1.0.2] - 2025-12-22

### Fixed
- Moodle 4.4+ hook system compatibility
- Conditional legacy callback to avoid deprecation warnings
- Added hook_callbacks.php for new hook system

## [1.0.0] - 2025-12-22

### Added
- Initial release
- Site-wide font family selection with 11 Google Fonts options
- Body font size configuration (12px to 18px)
- Body font weight configuration (light, normal, medium)
- Heading font weight configuration (medium, semi-bold, bold)
- Heading size scale multiplier (1.0x to 1.3x)
- Line height configuration (1.3 to 1.7)
- CSS variables injection for theme compatibility
- Google Fonts auto-loading with optimized weights
- Privacy API compliance (null provider)
- Moodle 4.0 to 5.x compatibility
