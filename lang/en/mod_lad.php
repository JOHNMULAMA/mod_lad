<?php
/**
 * Language strings for the Learning Analytics Dashboard (LAD) plugin.
 *
 * @package    mod_lad
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

$string['pluginname'] = 'Learning Analytics Dashboard';
$string['ladname'] = 'Dashboard name';
$string['modulename'] = 'Learning Analytics Dashboard';
$string['modulenameplural'] = 'Learning Analytics Dashboards';
$string['lad:addinstance'] = 'Add a new Learning Analytics Dashboard activity';
$string['lad:viewdashboard'] = 'View Learning Analytics Dashboard';
$string['lad:configure'] = 'Configure LAD dashboard settings';
$string['lad:receivealerts'] = 'Receive LAD predictive alerts';
$string['lad:exportreports'] = 'Export LAD reports';
$string['lad:managealerts'] = 'Manage LAD alerts (dismiss/resolve)';
$string['lad:viewgamification'] = 'View LAD gamification leaderboard';
$string['lad:administer'] = 'Administer global LAD settings';

$string['ladsummary'] = 'Dashboard summary';
$string['introtext'] = 'Introduction text';

$string['errorinsertinglad'] = 'Error inserting Learning Analytics Dashboard activity.';
$string['errorupdatinglad'] = 'Error updating Learning Analytics Dashboard activity.';
$string['errordeletinglad'] = 'Error deleting Learning Analytics Dashboard activity.';
$string['ladnotfound'] = 'Learning Analytics Dashboard instance not found.';
$string['invalidcoursemodule'] = 'Course module ID is incorrect.';
$string['coursemisconfigured'] = 'Course is misconfigured.';
$string['invalidid'] = 'Learning Analytics Dashboard ID is incorrect.';

// Admin settings.
$string['adminsubtitle'] = 'Learning Analytics Dashboard Settings';
$string['defaultdashboardlayout'] = 'Default Dashboard Layout';
$string['defaultdashboardlayout_desc'] = 'Define the default layout and widgets for new LAD instances (JSON format).';
$string['predictivealertthresholds'] = 'Predictive Alert Thresholds';
$string['predictivealertthresholds_desc'] = 'Set thresholds for identifying at-risk students (JSON: engagement_low, grades_low, completion_low).';
$string['emailnotificationtemplates'] = 'Email Notification Templates';
$string['emailnotificationtemplates_desc'] = 'Configure email templates for alerts and summaries.';
$string['dataretentionpolicy'] = 'Data Retention Policy (days)';
$string['dataretentionpolicy_desc'] = 'Number of days to retain historical student activity data. Set to 0 for infinite.';
$string['enablegamification'] = 'Enable Gamification Metrics';
$string['enablegamification_desc'] = 'Enable/disable the display of gamification-related data (leaderboards, points).';
$string['enablestudentleaderboard'] = 'Enable Student Leaderboard View';
$string['enablestudentleaderboard_desc'] = 'Allow students to view the gamification leaderboard themselves.';
$string['enabledataaggregation'] = 'Enable Data Aggregation';
$string['enabledataaggregation_desc'] = 'Enable background data aggregation for analytics. Disable for performance optimization on very large sites, if using external analytics.';

// Dashboard strings.
$string['viewdashboard'] = 'View Dashboard';
$string['configureddashboard'] = 'Configure Dashboard';
$string['exportpdf'] = 'Export to PDF';
$string['exportexcel'] = 'Export to Excel';
$string['nowidgetsconfigured'] = 'No dashboard widgets are configured yet. Please configure the dashboard.';
$string['widgetplaceholder'] = 'Placeholder for %s Widget Content';
$string['widgetengagementsummary'] = 'Engagement Summary';
$string['widgetgradesoverview'] = 'Grades Overview';
$string['widgetatriskstudents'] = 'At-Risk Students';
$string['widgetcompletiontrends'] = 'Completion Trends';
$string['widgetgamificationleaderboard'] = 'Gamification Leaderboard';
$string['atriskstudentsalerts'] = 'At-Risk Student Alerts';
$string['loadingalerts'] = 'Loading alerts...';
$string['leaderboard'] = 'Leaderboard';
$string['student'] = 'Student';
$string['points'] = 'Points';
$string['badges'] = 'Badges';
$string['nogamificationdata'] = 'No gamification data available or gamification is disabled.';
$string['notificationemailsubject'] = 'Learning Analytics Dashboard Notification: {$a->subject}';

// Alert strings.
$string['alertlowengagement'] = 'Student {$a->studentname} has low engagement.';
$string['alertlowgrades'] = 'Student {$a->studentname} has lower than expected grades.';
$string['alertlowcompletion'] = 'Student {$a->studentname} has low course completion progress.';
$string['alertemailsubject'] = 'LAD Alert: At-Risk Student {$a->studentname} in {$a->coursename}';
$string['alertemailbody'] = '<p>Dear Instructor/Manager,</p><p>This is an automated alert from the Learning Analytics Dashboard for course 