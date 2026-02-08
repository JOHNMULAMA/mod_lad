<?php
/**
 * Admin settings for the Learning Analytics Dashboard (LAD) plugin.
 *
 * Defines global configuration options for the LAD activity module.
 *
 * @package    mod_lad
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

defined('MOODLE_INTERNAL') || die();

if ($ADMIN->fulltree) {

    $settings = new admin_setting_confignavigation('mod_lad_settings', get_string('adminsubtitle', 'mod_lad'));
    $ADMIN->add('mod_lad', $settings);

    // Default Dashboard Layout.
    $name = 'mod_lad/default_dashboard_layout';
    $title = get_string('defaultdashboardlayout', 'mod_lad');
    $description = get_string('defaultdashboardlayout_desc', 'mod_lad');
    $default = json_encode([
        ['id' => 'engagement_summary', 'title' => get_string('widgetengagementsummary', 'mod_lad'), 'column' => 1, 'order' => 1],
        ['id' => 'grades_overview', 'title' => get_string('widgetgradesoverview', 'mod_lad'), 'column' => 1, 'order' => 2],
        ['id' => 'at_risk_students', 'title' => get_string('widgetatriskstudents', 'mod_lad'), 'column' => 2, 'order' => 1],
        ['id' => 'completion_trends', 'title' => get_string('widgetcompletiontrends', 'mod_lad'), 'column' => 2, 'order' => 2]
    ], JSON_PRETTY_PRINT);
    $setting = new admin_setting_configtextarea($name, $title, $description, $default, PARAM_RAW, 80, 20);
    $setting->set_updatedcallback('lad_reset_dashboard_layout_cache');
    $ADMIN->add('mod_lad_settings', $setting);

    // Predictive Alert Thresholds.
    $name = 'mod_lad/predictive_alert_thresholds';
    $title = get_string('predictivealertthresholds', 'mod_lad');
    $description = get_string('predictivealertthresholds_desc', 'mod_lad');
    $default = json_encode([
        'engagement_low' => 40,
        'grades_low' => 60,
        'completion_low' => 30
    ], JSON_PRETTY_PRINT);
    $setting = new admin_setting_configtextarea($name, $title, $description, $default, PARAM_RAW, 80, 10);
    $ADMIN->add('mod_lad_settings', $setting);

    // Email Notification Templates (Simplified, could be multiple fields).
    $name = 'mod_lad/email_notification_template';
    $title = get_string('emailnotificationtemplates', 'mod_lad');
    $description = get_string('emailnotificationtemplates_desc', 'mod_lad');
    $default = get_string('notificationemailsubject', 'mod_lad') . "\n\n" . get_string('alertemailbody', 'mod_lad', (object)['studentname' => '##STUDENTNAME##', 'coursename' => '##COURSENAME##', 'alertmessage' => '##ALERTMESSAGE##', 'ladurl' => '##LADURL##']);
    $setting = new admin_setting_configtextarea($name, $title, $description, $default, PARAM_RAW, 80, 20);
    $ADMIN->add('mod_lad_settings', $setting);

    // Data Retention Policy.
    $name = 'mod_lad/data_retention_policy';
    $title = get_string('dataretentionpolicy', 'mod_lad');
    $description = get_string('dataretentionpolicy_desc', 'mod_lad');
    $default = 365; // Retain data for 365 days by default.
    $setting = new admin_setting_configinteger($name, $title, $description, $default, PARAM_INT);
    $ADMIN->add('mod_lad_settings', $setting);

    // Enable Gamification Metrics.
    $name = 'mod_lad/enable_gamification';
    $title = get_string('enablegamification', 'mod_lad');
    $description = get_string('enablegamification_desc', 'mod_lad');
    $default = 0; // Disabled by default.
    $setting = new admin_setting_configcheckbox($name, $title, $description, $default);
    $ADMIN->add('mod_lad_settings', $setting);

    // Enable Student Leaderboard View.
    $name = 'mod_lad/enable_student_leaderboard';
    $title = get_string('enablestudentleaderboard', 'mod_lad');
    $description = get_string('enablestudentleaderboard_desc', 'mod_lad');
    $default = 0; // Disabled by default.
    $setting = new admin_setting_configcheckbox($name, $title, $description, $default);
    $ADMIN->add('mod_lad_settings', $setting);

    // Enable Data Aggregation.
    $name = 'mod_lad/enable_data_aggregation';
    $title = get_string('enabledataaggregation', 'mod_lad');
    $description = get_string('enabledataaggregation_desc', 'mod_lad');
    $default = 1; // Enabled by default.
    $setting = new admin_setting_configcheckbox($name, $title, $description, $default);
    $ADMIN->add('mod_lad_settings', $setting);
}

/**
 * Callback function to reset dashboard layout cache after admin settings change.
 *
 * @param string $value The new value of the setting.
 * @param string $name The name of the setting.
 * @return void
 */
function lad_reset_dashboard_layout_cache($value, $name) {
    // Invalidate any cached dashboard layouts when the global default changes.
    global $CACHE;
    $CACHE->get_manager()->get_store('mod_lad', 'dashboard_layouts')->purge();
}
