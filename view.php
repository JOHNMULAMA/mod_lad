<?php
/**
 * Main view for the Learning Analytics Dashboard (LAD) activity module.
 *
 * Displays the interactive dashboard with student analytics and reports.
 *
 * @package    mod_lad
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

require_once('../../config.php');
require_once('lib.php');
require_once($CFG->libdir . '/completionlib.php');

// Ensure script is run within Moodle and context is logged in.
$id = required_param('id', PARAM_INT); // course_module ID

if (!$cm = get_coursemodule_from_id('lad', $id)) {
    print_error('invalidcoursemodule');
}
if (!$course = $DB->get_record('course', ['id' => $cm->course])) {
    print_error('coursemisconfigured', 'mod_lad');
}
if (!$lad = $DB->get_record('lad', ['id' => $cm->instance])) {
    print_error('invalidid', 'mod_lad');
}

// Require login and capability to view the dashboard.
require_login($course, true, $cm);
$context = context_module::instance($cm->id);
require_capability('mod/lad:viewdashboard', $context);

// Add module to navigation with title.
$PAGE->set_url('/mod/lad/view.php', ['id' => $id]);
$PAGE->set_title(format_string($lad->name));
$PAGE->set_heading(format_string($course->fullname));

// Output header.
echo $OUTPUT->header();

// Check if user has capability to configure dashboard.
$canconfigure = has_capability('mod/lad:configure', $context);
$canexport = has_capability('mod/lad:exportreports', $context);
$canreceivealerts = has_capability('mod/lad:receivealerts', $context);

// Display the LAD dashboard content.

echo $OUTPUT->box_start('generalbox mod_lad_dashboard');
echo html_writer::tag('h2', format_string($lad->name));
echo $OUTPUT->box(format_module_intro('lad', $lad, $cm), 'boxaligncenter');

// Dashboard filtering and options (if applicable for this view).
echo '<div class="mod_lad_controls">';
if (has_capability('mod/lad:configure', $context)) {
    echo html_writer::link(new moodle_url('/mod/lad/dashboard_settings.php', ['id' => $cm->id]), get_string('configureddashboard', 'mod_lad'), ['class' => 'btn btn-primary']);
}
if (has_capability('mod/lad:exportreports', $context)) {
    echo html_writer::link(new moodle_url('/mod/lad/report_download.php', ['id' => $cm->id, 'format' => 'pdf', 'sesskey' => sesskey()]), get_string('exportpdf', 'mod_lad'), ['class' => 'btn btn-secondary']);
    echo html_writer::link(new moodle_url('/mod/lad/report_download.php', ['id' => $cm->id, 'format' => 'excel', 'sesskey' => sesskey()]), get_string('exportexcel', 'mod_lad'), ['class' => 'btn btn-secondary']);
}
echo '</div>';

// Placeholder for dashboard widgets.
echo '<div class="mod_lad_widgets" id="lad_dashboard_widgets">';

// Fetch and display widgets based on user configuration or defaults.
$widgets = lad_get_dashboard_widgets($cm->course, $USER->id);

if (empty($widgets)) {
    echo $OUTPUT->notification(get_string('nowidgetsconfigured', 'mod_lad'));
} else {
    // Widget rendering logic goes here.
    // In a real application, this would involve a renderer and Mustache templates.
    echo '<div class="row">';
    $column1_widgets = array_filter($widgets, function($w) { return $w['column'] == 1; });
    usort($column1_widgets, function($a, $b) { return $a['order'] <=> $b['order']; });

    $column2_widgets = array_filter($widgets, function($w) { return $w['column'] == 2; });
    usort($column2_widgets, function($a, $b) { return $a['order'] <=> $b['order']; });

    echo '<div class="col-md-6">';
    foreach ($column1_widgets as $widget) {
        echo html_writer::tag('div', html_writer::tag('h3', s($widget['title'])) . 
                          html_writer::tag('div', get_string('widgetplaceholder', 'mod_lad', s($widget['id'])), ['class' => 'lad_widget_content']),
                          ['class' => 'lad_widget', 'data-widget-id' => $widget['id']]);
    }
    echo '</div>'; // col-md-6

    echo '<div class="col-md-6">';
    foreach ($column2_widgets as $widget) {
        echo html_writer::tag('div', html_writer::tag('h3', s($widget['title'])) . 
                          html_writer::tag('div', get_string('widgetplaceholder', 'mod_lad', s($widget['id'])), ['class' => 'lad_widget_content']),
                          ['class' => 'lad_widget', 'data-widget-id' => $widget['id']]);
    }
    echo '</div>'; // col-md-6
    echo '</div>'; // row

    // Example of displaying real-time content for a specific widget if dynamic logic is here.
    if (in_array('at_risk_students', array_column($widgets, 'id')) && has_capability('mod/lad:receivealerts', $context)) {
        echo html_writer::tag('div', html_writer::tag('h3', get_string('atriskstudentsalerts', 'mod_lad')).
                              html_writer::tag('div', get_string('loadingalerts', 'mod_lad'), ['id' => 'lad_alerts_area']),
                              ['class' => 'lad_widget', 'data-widget-id' => 'at_risk_students_dynamic']);
        // In a real scenario, this would be an AJAX call to load alerts.
    }

    if (in_array('gamification_leaderboard', array_column($widgets, 'id')) && get_config('mod_lad', 'enable_gamification')) {
        if (get_config('mod_lad', 'enable_student_leaderboard') || !is_siteadmin($USER->id) && !is_manager() && !is_teacher_in_course($course->id)) {
            $gamification_metrics = lad_get_gamification_metrics($course->id);
            if (!empty($gamification_metrics)) {
                $leaderboard_html = '<h4>' . get_string('leaderboard', 'mod_lad') . '</h4>';
                $leaderboard_html .= '<table class="table table-striped">';
                $leaderboard_html .= '<thead><tr><th>#</th><th>' . get_string('student', 'mod_lad') . '</th><th>' . get_string('points', 'mod_lad') . '</th><th>' . get_string('badges', 'mod_lad') . '</th></tr></thead>';
                $leaderboard_html .= '<tbody>';
                $rank = 1;
                foreach ($gamification_metrics as $metric) {
                    $leaderboard_html .= '<tr>';
                    $leaderboard_html .= '<td>' . $rank++ . '</td>';
                    $leaderboard_html .= '<td>' . s($metric['fullname']) . '</td>';
                    $leaderboard_html .= '<td>' . s($metric['points']) . '</td>';
                    $leaderboard_html .= '<td>' . s($metric['badges']) . '</td>';
                    $leaderboard_html .= '</tr>';
                }
                $leaderboard_html .= '</tbody></table>';
            } else {
                $leaderboard_html = $OUTPUT->notification(get_string('nogamificationdata', 'mod_lad'));
            }
            echo html_writer::tag('div', html_writer::tag('h3', get_string('gamificationleaderboard', 'mod_lad')) . $leaderboard_html,
                                  ['class' => 'lad_widget', 'data-widget-id' => 'gamification_leaderboard_dynamic']);
        }
    }
}

echo '</div>'; // mod_lad_widgets

echo $OUTPUT->box_end();

// Output footer.
echo $OUTPUT->footer();

// Add any necessary JavaScript for dashboard interactivity (drag-and-drop, charting).
// This would typically involve a separate AMD module.
$PAGE->requires->js_call_amd('mod_lad/dashboard', 'init', [
    ['id' => $cm->id],
    ['canconfigure' => $canconfigure],
    ['sesskey' => sesskey()]
]);

// Add CSS for the dashboard.
$PAGE->requires->css('/mod/lad/styles.css');
