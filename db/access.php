<?php
/**
 * Capabilities definition for the Learning Analytics Dashboard (LAD) plugin.
 *
 * Defines the permissions and access control for various LAD features.
 *
 * @package    mod_lad
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

defined('MOODLE_INTERNAL') || die();

$capabilities = array(
    'mod/lad:addinstance' => array(
        'riskbitmask' => RISK_SPAM | RISK_XSS,
        'captype' => 'write',
        'contextlevel' => CONTEXT_COURSE,
        'archetypes' => array(
            'editingteacher' => CAP_ALLOW,
            'manager' => CAP_ALLOW
        ),
        'clonepermissionsfrom' => 'moodle/course:manageactivities'
    ),

    'mod/lad:viewdashboard' => array(
        'captype' => 'read',
        'contextlevel' => CONTEXT_MODULE,
        'archetypes' => array(
            'student' => CAP_ALLOW, // Students can view their own dashboard/leaderboard
            'editingteacher' => CAP_ALLOW,
            'manager' => CAP_ALLOW,
            'coursecreator' => CAP_ALLOW
        ),
        'description' => 'Allows users to view the Learning Analytics Dashboard.'
    ),

    'mod/lad:configure' => array(
        'riskbitmask' => RISK_CONFIG,
        'captype' => 'write',
        'contextlevel' => CONTEXT_MODULE,
        'archetypes' => array(
            'editingteacher' => CAP_ALLOW,
            'manager' => CAP_ALLOW
        ),
        'description' => 'Allows users to configure LAD dashboard settings and reports (e.g. widget layout).'
    ),

    'mod/lad:receivealerts' => array(
        'captype' => 'read',
        'contextlevel' => CONTEXT_MODULE,
        'archetypes' => array(
            'editingteacher' => CAP_ALLOW,
            'manager' => CAP_ALLOW
        ),
        'description' => 'Allows users to receive predictive alerts for at-risk students.'
    ),

    'mod/lad:exportreports' => array(
        'riskbitmask' => RISK_PERSONAL | RISK_DATALOSS,
        'captype' => 'read',
        'contextlevel' => CONTEXT_MODULE,
        'archetypes' => array(
            'editingteacher' => CAP_ALLOW,
            'manager' => CAP_ALLOW,
            'coursecreator' => CAP_ALLOW
        ),
        'description' => 'Allows users to export dashboard data to PDF or Excel formats.'
    ),

    'mod/lad:managealerts' => array(
        'captype' => 'write',
        'contextlevel' => CONTEXT_MODULE,
        'archetypes' => array(
            'editingteacher' => CAP_ALLOW,
            'manager' => CAP_ALLOW,
        ),
        'description' => 'Allows users to manage (dismiss, resolve) predictive alerts.'
    ),

     'mod/lad:viewgamification' => array(
        'captype' => 'read',
        'contextlevel' => CONTEXT_MODULE,
        'archetypes' => array(
            'student' => CAP_ALLOW, // Students can view the leaderboard (if enabled)
            'editingteacher' => CAP_ALLOW,
            'manager' => CAP_ALLOW
        ),
        'description' => 'Allows users to view gamification metrics and leaderboards.'
    ),

    'mod/lad:administer' => array(
        'captype' => 'write',
        'contextlevel' => CONTEXT_SYSTEM,
        'archetypes' => array(
            'manager' => CAP_ALLOW,
            'siteadmin' => CAP_ALLOW
        ),
        'description' => 'Allows site administrators and managers to configure global LAD settings.'
    )
);
