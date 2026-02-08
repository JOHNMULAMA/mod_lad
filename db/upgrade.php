<?php
/**
 * Database upgrade code for the Learning Analytics Dashboard (LAD) plugin.
 *
 * Handles database schema changes across different plugin versions.
 *
 * @package    mod_lad
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Performs database schema upgrades for mod_lad.
 *
 * @param int $oldversion The old database version.
 * @return bool True if successful, false otherwise.
 */
function xmldb_mod_lad_upgrade(int $oldversion) {
    global $DB;
    $dbman = $DB->get_manager();

    // Example: From 2024111500 to 2024111501 (placeholder)
    // This is the first version, so no upgrades yet. Subsequent versions
    // would add code here.

    // *** New version 2024111500 (Initial Release) Start ***
    // This is the initial installation. All tables are defined in install.xml.
    // No specific upgrade steps are needed for the first version as it's handled by install.xml
    // and the initial install process.
    // *** New version 2024111500 End ***

    // This is where you would add new upgrade steps for future versions.
    // For example:

    // if ($oldversion < YYYYMMDDXX) {
    //     // Define new table lad_additional_metrics.
    //     $table = new xmldb_table('lad_additional_metrics');
    //     // ... define fields, keys, indexes ...
    //     if (!$dbman->table_exists($table)) {
    //         $dbman->create_table($table);
    //     }
    // }

    // If you add a new field to an existing table:
    // if ($oldversion < YYYYMMDDXX) {
    //     $table = new xmldb_table('lad_courses');
    //     $field = new xmldb_field('newfieldname', XMLDB_TYPE_INT, '10', XMLDB_UNSIGNED, XMLDB_NOTNULL, null, '0', 'previousfield');
    //     if (!$dbman->field_exists($table, $field)) {
    //         $dbman->add_field($table, $field);
    //     }
    // }

    return true;
}
