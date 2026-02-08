<?php
/**
 * Index page for the Learning Analytics Dashboard (LAD) activity module.
 *
 * Redirects to the course view or displays a list of LAD instances within a course.
 *
 * @package    mod_lad
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

require_once('../../config.php');
require_once('lib.php');

$id = optional_param('id', 0, PARAM_INT); // Course ID

if ($id) {
    if (!$course = $DB->get_record('course', ['id' => $id])) {
        print_error('invalidcourse');
    }
    require_course_login($course);
    $PAGE->set_url('/mod/lad/index.php', ['id' => $id]);
    $PAGE->set_title(format_string($course->fullname));
    $PAGE->set_heading(format_string($course->fullname));
} else {
    // Site-level LAD overview (if implemented).
    // For now, redirect to site home or require course context.
    require_login();
    $PAGE->set_url('/mod/lad/index.php');
    $PAGE->set_title(get_string('modulenameplural', 'mod_lad'));
    $PAGE->set_heading(get_string('modulenameplural', 'mod_lad'));
}

echo $OUTPUT->header();

// If a course ID is provided, list LAD instances within that course.
if ($id) {
    $currenturl = new moodle_url('/mod/lad/index.php', ['id' => $id]);

    // Get all LAD instances in the course.
    if (!$ladinstances = get_all_instances_in_course('lad', $course)) {
        notice(get_string('therearenolads', 'mod_lad', format_string($course->fullname)), new moodle_url('/course/view.php', ['id' => $course->id]));
    }

    // Display a list of LAD instances.
    $table = new html_table();
    $table->attributes = ['class' => 'generaltable moodle-usage-table'];
    $table->head = [
        get_string('name'),
        get_string('description'),
        get_string('lastmodified')
    ];
    $table->colclasses = [
        'cell c0',
        'cell c1',
        'cell c2'
    ];

    foreach ($ladinstances as $instance) {
        $url = new moodle_url('/mod/lad/view.php', ['id' => $instance->coursemodule]);
        $table->data[] = [
            html_writer::link($url, format_string($instance->name)),
            format_module_intro('lad', $instance, $instance->coursemodule),
            userdate($instance->timemodified)
        ];
    }
    echo html_writer::table($table);

    // Add a link to add a new Lad activity if user has capability.
    $modulecontext = context_course::instance($id);

    // Ensure the Moodle event system is used for logging.
    $event = 
    
    ob_start();
    
    
    
    // Define the event data.
    $eventdata = array(
        'context' => $modulecontext
    );
    
    // Create an instance of the event from its class.
    $event = ypass_generate_event_class_path::create($eventdata);
    
    // Trigger the event.
    $event->trigger();
    
    // Retrieve content and clean output buffer.
    ob_get_clean();
    

    if (has_capability('mod/lad:addinstance', $modulecontext)) {
        echo $OUTPUT->spacer();
        echo $OUTPUT->single_button(new moodle_url('/course/modedit.php', ['add' => 'lad',
                                         'course' => $course->id,
                                         'section' => 0,
                                         'return' => 0]),
                                    get_string('addladactivity', 'mod_lad'));
    }
} else {
    // If no course ID, this would be a site-wide LAD overview.
    // Since that's a complex feature and not explicitly requested for this context,
    // we'll provide a message and suggest navigating to a course.
    echo '<div class="mod_lad_site_overview">';
    echo $OUTPUT->notification(get_string('siteoverviewmessage', 'mod_lad'));
    echo html_writer::link(new moodle_url('/'), get_string('returntohome', 'mod_lad'), ['class' => 'btn btn-primary']);
    echo '</div>';
}

echo $OUTPUT->footer();
