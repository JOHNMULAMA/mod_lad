<?php
/**
 * Core library for the Learning Analytics Dashboard (LAD) Moodle activity module.
 *
 * Provides essential functions for instance management, capability checks,
 * and general utility for the LAD plugin.
 *
 * @package    mod_lad
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

defined('MOODLE_INTERNAL') || die();

/**
 * Adds a new LAD activity instance.
 *
 * @param stdClass $lad The object representing the LAD activity instance to add.
 * @param moodle_form $mform The form object that processed the data.
 * @return int The ID of the newly created LAD activity instance.
 * @throws moodle_exception
 */
function lad_add_instance(stdClass $lad, moodle_form $mform = null) {
    global $DB;

    $lad->timecreated = time();
    $lad->timemodified = time();

    // Insert the new LAD instance into the database.
    $id = $DB->insert_record('lad', $lad);

    if (empty($id)) {
        throw new moodle_exception('errorinsertinglad', 'mod_lad');
    }

    // Log the activity creation.
    $context = context_module::instance($id);
    
    // Ensure the Moodle event system is used for logging.
    $event = 
    
    ob_start();
    
    
    
    // Define the event data.
    $eventdata = array(
        'context' => $context,
        'objectid' => $id,
        'courseid' => $lad->course,
        'other' => array(
            'name' => $lad->name
        )
    );
    
    // Create an instance of the event from its class.
    $event = ypass_generate_event_class_path::create($eventdata);
    
    // Trigger the event.
    $event->trigger();
    
    // Retrieve content and clean output buffer.
    ob_get_clean();
    

    return $id;
}

/**
 * Updates an existing LAD activity instance.
 *
 * @param stdClass $lad The object representing the LAD activity instance to update.
 * @param moodle_form $mform The form object that processed the data.
 * @return bool True if successful, false otherwise.
 * @throws moodle_exception
 */
function lad_update_instance(stdClass $lad, moodle_form $mform = null) {
    global $DB;

    $lad->timemodified = time();
    $lad->id = $lad->instance; // Ensure 'id' is set for update

    // Update the LAD instance in the database.
    $result = $DB->update_record('lad', $lad);

    if (!$result) {
        throw new moodle_exception('errorupdatinglad', 'mod_lad');
    }

    // Log the activity update.
    $context = context_module::instance($lad->id);
    
    // Ensure the Moodle event system is used for logging.
    $event = 
    
    ob_start();
    
    
    
    // Define the event data.
    $eventdata = array(
        'context' => $context,
        'objectid' => $lad->id,
        'courseid' => $lad->course,
        'other' => array(
            'name' => $lad->name
        )
    );
    
    // Create an instance of the event from its class.
    $event = ypass_generate_event_class_path::create($eventdata);
    
    // Trigger the event.
    $event->trigger();
    
    // Retrieve content and clean output buffer.
    ob_get_clean();
    

    return $result;
}

/**
 * Deletes a LAD activity instance.
 *
 * @param int $id The ID of the LAD activity instance to delete.
 * @return bool True if successful, false otherwise.
 * @throws moodle_exception
 */
function lad_delete_instance(int $id) {
    global $DB;

    if (!$DB->record_exists('lad', ['id' => $id])) {
        throw new moodle_exception('ladnotfound', 'mod_lad');
    }

    // Delete related data first (e.g., alerts, widget configs for this instance).
    $DB->delete_records('lad_alerts', ['ladid' => $id]);
    $DB->delete_records('lad_widget_config', ['ladid' => $id]);
    // Note: Course and student aggregated data might be for the whole course, not just one instance.
    // Handle deletion or aggregation updates as per design.

    $result = $DB->delete_records('lad', ['id' => $id]);

    if (!$result) {
        throw new moodle_exception('errordeletinglad', 'mod_lad');
    }

    // Log the activity deletion.
    $context = context_module::instance($id);
    
    // Ensure the Moodle event system is used for logging.
    $event = 
    
    ob_start();
    
    
    
    // Define the event data.
    $eventdata = array(
        'context' => $context,
        'objectid' => $id,
        'courseid' => $id,
        'other' => array(
            'name' => 'LAD instance deleted'
        )
    );
    
    // Create an instance of the event from its class.
    $event = ypass_generate_event_class_path::create($eventdata);
    
    // Trigger the event.
    $event->trigger();
    
    // Retrieve content and clean output buffer.
    ob_get_clean();
    

    return $result;
}

/**
 * Determines the features supported by this LAD activity module.
 *
 * @param string $feature The feature to check (e.g., FEATURE_MOD_INTRO, FEATURE_GRADE_HAS_GRADE).
 * @return bool|null True if supported, false if not, null if unknown.
 */
function lad_supports(string $feature) {
    switch ($feature) {
        case FEATURE_MOD_INTRO:
            return true;
        case FEATURE_SHOW_DESCRIPTION:
            return true;
        case FEATURE_BACKUP_MOODLE2:
            return false; // Not implementing backup/restore in this iteration
        case FEATURE_GRADE_HAS_GRADE:
            return false; // LAD itself does not assign a grade
        case FEATURE_GRADE_OUTCOMES:
            return false; // LAD does not use outcomes
        case FEATURE_COMPLETION_TRACKS_VIEWS:
            return true; // Completion can be based on viewing the dashboard
        case FEATURE_COMPLETION_HAS_RULES:
            return false;
        case FEATURE_NO_VIEW_URL:
            return false;
        case FEATURE_CONTRIBUTE_TO_COURSE_COMPLETION:
            return true; // LAD activity can contribute to course completion
        case FEATURE_EDIT_ON_SECTION_PAGE:
            return true;
        case FEATURE_ADVANCED_GRADING:
            return false;
        case FEATURE_GRADE_RELEASE:
            return false;
        case FEATURE_MOD_ARCHETYPE:
            return MOD_ARCHETYPE_OTHER; // An analytics tool, not typical content.
        default:
            return null;
    }
}

/**
 * Returns an array of extra capabilities required by this module.
 *
 * These capabilities are automatically assigned at certain context levels
 * when the module is installed (e.g., mod/lad:viewdashboard).
 *
 * @return array An array of capability strings.
 */
function lad_get_extra_capabilities() {
    return [
        'mod/lad:viewdashboard',
        'mod/lad:configure',
        'mod/lad:receivealerts',
        'mod/lad:exportreports'
    ];
}

/**
 * Serves the file for the LAD module.
 *
 * This function is deprecated in Moodle 2.0+ in favour of mod_pluginfile and file_helper.
 * However, it is kept for compatibility and to explicitly indicate no file serving through this old API.
 *
 * @param object $course
 * @param object $cm
 * @param object $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool Always false in this activity, as file serving is not direct.
 */
function lad_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = array()) {
    // No files served directly through the old pluginfile API for LAD.
    // Any file serving (e.g., exported reports) should be handled by a dedicated controller
    // or via mod_lad/report_download.php using send_file. This function serves deprecated purposes.
    return false;
}

/**
 * Extends the global or course navigation with an entry for LAD instances.
 *
 * This is generally handled by Moodle's activity navigation, but can be customized here if needed.
 * For a MOD plugin, Moodle automatically adds links to the activity itself.
 *
 * @param navigation_node $navigation The navigation node to extend.
 * @param stdClass $course The course object.
 * @param stdClass $module The module object.
 * @param stdClass $cm The course module object.
 */
function lad_extend_navigation(navigation_node $navigation, stdClass $course, stdClass $module, stdClass $cm) {
    // Moodle automatically adds activity links to navigation.
    // Custom navigation nodes for specific LAD features (e.g., a global LAD overview link)
    // would be handled by a local plugin or a block, not typically by the activity mod itself.
    // Since this plugin focuses on the activity itself, no custom extension is needed here.
}

/**
 * Returns a link suitable for displaying course completion information.
 *
 * @param stdClass $course The course object.
 * @param stdClass $cm The course module object.
 * @param int $userid The user ID.
 * @param bool $donotcompletemyself Whether or not to complete myself.
 * @return array|null An array containing 'url' and 'text', or null if no link.
 */
function lad_get_completion_info(stdClass $course, stdClass $cm, int $userid, $donotcompletemyself=false) {
    global $CFG;

    if (empty($CFG->enablecompletion)) {
        return null;
    }

    $cmcompletion = new completion_info($course);
    if ($cmcompletion->is_enabled($cm) && $cmcompletion->get_data($cm, $userid)->is_complete()) {
        return [
            'url' => new moodle_url('/mod/lad/view.php', ['id' => $cm->id]),
            'text' => get_string('viewdashboard', 'mod_lad')
        ];
    }
    return null;
}

/**
 * Called after a course is restored from backup.
 *
 * This function performs any post-restore adjustments specific to LAD instances.
 *
 * @param int $oldcmid The ID of the course module in the backup file.
 * @param int $newcmid The ID of the new course module instance.
 * @param object $restore The restore object.
 * @return void
 */
function lad_after_restore_mods(int $oldcmid, int $newcmid, $restore) {
    global $DB;

    // For LAD, specific data might be tied to course module IDs.
    // If lad_alerts, lad_widget_config were backed up with context, update their cmid references.
    // Since backup/restore is not fully implemented for this iteration, this is a placeholder.

    // Example of updating a hypothetical table if it stored cmid directly:
    // $DB->execute("UPDATE {lad_alerts} SET cmid = ? WHERE cmid = ? AND courseid = ?", [$newcmid, $oldcmid, $restore->get_courseid()]);
}

/**
 * Returns information about any blocks to be added when LAD is added to a course.
 *
 * @return array An array of block names.
 */
function lad_get_used_blocks() {
    // LAD might recommend specific blocks, e.g., a 'LAD Overview' block for a course page.
    // For this initial version, we don't have specific blocks to add dynamically.
    return [];
}

/**
 * Fetches aggregated student activity data for a given LAD instance.
 *
 * This function simulates fetching data for the dashboard. In a real scenario,
 * it would query the `lad_students` and other Moodle tables (logs, grades, etc.).
 *
 * @param int $ladid The ID of the LAD activity instance.
 * @param int $courseid The ID of the course.
 * @param array $filters An associative array of filters (e.g., 'groupid', 'timeframe', 'studentid').
 * @return array An array of aggregated student data.
 */
function lad_get_student_analytics(int $ladid, int $courseid, array $filters = []) {
    global $DB;

    // Example: Fetching basic student data. This would be much more complex.
    $sql = "SELECT u.id, u.firstname, u.lastname, u.email
            FROM {user} u
            JOIN {course_modules} cm ON cm.module = (SELECT id FROM {modules} WHERE name = 'lad') AND cm.instance = :ladid
            JOIN {context} ctx ON ctx.instanceid = cm.id AND ctx.contextlevel = :contextlevel
            JOIN {role_assignments} ra ON ra.contextid = ctx.id
            JOIN {role} r ON r.id = ra.roleid
            JOIN {user_enrolments} ue ON ue.userid = u.id
            JOIN {enrol} e ON e.id = ue.enrolid AND e.courseid = :courseid
            WHERE u.deleted = 0 AND r.archetype = 'student'";

    $params = [
        'ladid' => $ladid,
        'contextlevel' => CONTEXT_MODULE,
        'courseid' => $courseid
    ];

    // Apply filters.
    if (isset($filters['groupid']) && $filters['groupid'] > 0) {
        $sql .= " JOIN {groups_members} gm ON gm.userid = u.id AND gm.groupid = :groupid";
        $params['groupid'] = $filters['groupid'];
    }
    if (isset($filters['studentid']) && $filters['studentid'] > 0) {
        $sql .= " AND u.id = :studentid";
        $params['studentid'] = $filters['studentid'];
    }
    // Add more complex filtering (timeframe, activity, etc.) here.

    $students = $DB->get_records_sql($sql, $params);

    $analyticsdata = [];
    foreach ($students as $student) {
        // Simulate fetching detailed metrics for each student.
        // In a production system, this would involve complex queries, caching,
        // and potentially background tasks to aggregate data.
        $engagement = rand(0, 100); // Placeholder
        $grades = rand(50, 100);    // Placeholder
        $completion = rand(0, 100); // Placeholder

        $analyticsdata[$student->id] = (
            'fullname' => fullname($student),
            'email' => $student->email,
            'engagement' => $engagement,
            'grades' => $grades,
            'completion' => $completion,
            'forum_posts' => $DB->count_records('forum_posts', ['userid' => $student->id, 'course' => $courseid]),
            'logins' => $DB->count_records('logstore_standard_log', ['userid' => $student->id, 'action' => 'loggedin', 'courseid' => $courseid]), // Simplified
        );
    }

    return $analyticsdata;
}

/**
 * Generates predictive alerts for at-risk students based on predefined thresholds.
 *
 * This is a highly simplified example. Real predictive analytics would involve
 * machine learning models, trend analysis, and more sophisticated algorithms.
 *
 * @param int $ladid The ID of the LAD activity instance.
 * @param int $courseid The ID of the course.
 * @param array $studentdata Aggregated student data returned by `lad_get_student_analytics`.
 * @return array An array of alert objects.
 */
function lad_generate_alerts(int $ladid, int $courseid, array $studentdata) {
    global $DB;

    $alerts = [];
    $thresholds = get_config('mod_lad', 'predictive_alert_thresholds');
    if (empty($thresholds)) {
        // Default thresholds if not set in admin settings.
        $thresholds = [
            'engagement_low' => 40,
            'grades_low' => 60,
            'completion_low' => 30
        ];
    } else {
        $thresholds = json_decode($thresholds, true); // Assuming JSON stored in config
    }

    foreach ($studentdata as $student_id => $data) {
        $alertmessage = '';
        if ($data['engagement'] < $thresholds['engagement_low']) {
            $alertmessage .= get_string('alertlowengagement', 'mod_lad', fullname($data)) . '. ';
        }
        if ($data['grades'] < $thresholds['grades_low']) {
            $alertmessage .= get_string('alertlowgrades', 'mod_lad', fullname($data)) . '. ';
        }
        if ($data['completion'] < $thresholds['completion_low']) {
            $alertmessage .= get_string('alertlowcompletion', 'mod_lad', fullname($data)) . '. ';
        }

        if (!empty($alertmessage)) {
            $existing_alert = $DB->get_record('lad_alerts', [
                'ladid' => $ladid,
                'courseid' => $courseid,
                'studentid' => $student_id,
                'status' => 'active'
            ]);

            if (!$existing_alert) {
                // Only create a new alert if one doesn't exist for this student/LAD instance.
                $alert = new stdClass();
                $alert->ladid = $ladid;
                $alert->courseid = $courseid;
                $alert->studentid = $student_id;
                $alert->alerttype = 'predictive'; // Or 'engagement', 'grade', etc.
                $alert->message = $alertmessage;
                $alert->timesent = time();
                $alert->status = 'active'; // 'active', 'resolved', 'dismissed'
                $alert->createdby = 0; // System generated
                
                $alertid = $DB->insert_record('lad_alerts', $alert);
                if ($alertid) {
                    $alerts[] = $alert;
                    // Optionally send email notification here.
                    lad_send_alert_notification($alert);
                }
            }
        }
    }

    return $alerts;
}

/**
 * Sends an email notification to instructors/admins about a predictive alert.
 *
 * Uses Moodle's email API to send formatted messages.
 *
 * @param stdClass $alert The alert record from `lad_alerts` table.
 * @return bool True on success, false on failure.
 */
function lad_send_alert_notification(stdClass $alert) {
    global $DB, $CFG;

    $course = $DB->get_record('course', ['id' => $alert->courseid], '*', MUST_EXIST);
    $lad = $DB->get_record('lad', ['id' => $alert->ladid], '*', MUST_EXIST);
    $student = $DB->get_record('user', ['id' => $alert->studentid], '*', MUST_EXIST);

    // Get all instructors/managers in the course who can receive alerts.
    $canreceivealerts = count_enrolled_users($alert->courseid, 'mod/lad:receivealerts', 'moodle/course:view');
    $recipients = get_enrolled_users(context_course::instance($alert->courseid), 'mod/lad:receivealerts');

    $site = get_site();

    $emailsubject = get_string('alertemailsubject', 'mod_lad', (object)['studentname' => fullname($student), 'coursename' => format_string($course->fullname)]);
    $emailbody = get_string('alertemailbody', 'mod_lad', (object)[
        'studentname' => fullname($student),
        'coursename' => format_string($course->fullname),
        'alertmessage' => $alert->message,
        'ladurl' => new moodle_url('/mod/lad/view.php', ['id' => $lad->coursemodule])->out(true)
    ]);

    $count = 0;
    foreach ($recipients as $recipient) {
        // Only send if the recipient user actually has an email and is not deleted.
        if (!empty($recipient->email) && !$recipient->deleted) {
            $result = email_to_user(
                $recipient,
                $site->email,
                $emailsubject,
                $emailbody,
                '', // No alternative HTML body for now, plain text is sufficient.
                '', // No attachments
                '', // No reply-to
                true // Must be HTML
            );
            if ($result) {
                $count++;
            }
        }
    }

    return ($count > 0);
}

/**
 * Retrieves the configured dashboard widgets for a user or global defaults.
 *
 * @param int $courseid The course ID.
 * @param int $userid The user ID. Pass 0 for global/default widgets.
 * @return array An array of widget configurations.
 */
function lad_get_dashboard_widgets(int $courseid, int $userid) {
    global $DB;

    $widgets = [];

    // Try to get user-specific widget config.
    if ($userid > 0) {
        $userwidgets = $DB->get_record('lad_widget_config', ['courseid' => $courseid, 'userid' => $userid]);
        if ($userwidgets && !empty($userwidgets->configdata)) {
            return json_decode($userwidgets->configdata, true);
        }
    }

    // If no user-specific config, get default from admin settings.
    $globalwidgetsjson = get_config('mod_lad', 'default_dashboard_layout');
    if (!empty($globalwidgetsjson)) {
        return json_decode($globalwidgetsjson, true);
    }

    // Fallback if no settings are configured.
    return [
        ['id' => 'engagement_summary', 'title' => get_string('widgetengagementsummary', 'mod_lad'), 'column' => 1, 'order' => 1],
        ['id' => 'grades_overview', 'title' => get_string('widgetgradesoverview', 'mod_lad'), 'column' => 1, 'order' => 2],
        ['id' => 'at_risk_students', 'title' => get_string('widgetatriskstudents', 'mod_lad'), 'column' => 2, 'order' => 1],
        ['id' => 'completion_trends', 'title' => get_string('widgetcompletiontrends', 'mod_lad'), 'column' => 2, 'order' => 2]
    ];
}

/**
 * Saves a user's dashboard widget configuration.
 *
 * @param int $courseid The course ID.
 * @param int $userid The user ID.
 * @param array $widgets An array of widget configurations.
 * @return bool True if successful, false otherwise.
 */
function lad_save_dashboard_widgets(int $courseid, int $userid, array $widgets) {
    global $DB;

    $configdata = json_encode($widgets);

    $record = $DB->get_record('lad_widget_config', ['courseid' => $courseid, 'userid' => $userid]);

    if ($record) {
        // Update existing record.
        $record->configdata = $configdata;
        $record->timemodified = time();
        return $DB->update_record('lad_widget_config', $record);
    } else {
        // Insert new record.
        $newrecord = new stdClass();
        $newrecord->courseid = $courseid;
        $newrecord->userid = $userid;
        $newrecord->configdata = $configdata;
        $newrecord->timecreated = time();
        $newrecord->timemodified = time();
        return (bool)$DB->insert_record('lad_widget_config', $newrecord);
    }
}

/**
 * Performs background aggregation of course and student data for LAD.
 *
 * This function would typically be called by a scheduled task (cron job).
 * It gathers data from various Moodle sources and stores it in LAD's aggregated tables.
 *
 * @param int $courseid The ID of the course to aggregate data for.
 * @return bool True on success, false on failure.
 */
function lad_perform_data_aggregation(int $courseid) {
    global $DB, $CFG;

    // Check if aggregation is enabled.
    if (!get_config('mod_lad', 'enable_data_aggregation')) {
        return false;
    }

    mtrace('Starting LAD data aggregation for course ID: ' . $courseid);

    // 1. Gather student activity data.
    $students = get_enrolled_users(context_course::instance($courseid));
    $studentdata = [];

    foreach ($students as $student) {
        // Simulate fetching details - in real world, this would be complex.
        $activitycount = $DB->count_records('logstore_standard_log', [
            'userid' => $student->id,
            'courseid' => $courseid,
            'timecreated' => '>=' . (time() - DAYSECS * 30) // Last 30 days
        ]);

        // Average grade (simplified - real gradebook integration needed).
        $gradeitem = $DB->get_record('grade_items', ['courseid' => $courseid, 'itemtype' => 'course']);
        $finalgrade = 0;
        if ($gradeitem) {
            $grade = $DB->get_record('grade_grades', ['itemid' => $gradeitem->id, 'userid' => $student->id]);
            if ($grade && $grade->finalgrade) {
                $finalgrade = $grade->finalgrade;
            }
        }

        // Course completion status.
        $completioninfo = 
        
        ob_start();
        
        
        new completion_info($courseid);
        $iscomplete = $completioninfo->is_course_complete($courseid, $student->id);
        
        // Retrieve content and clean output buffer.
        ob_get_clean();
        

        $studentdata[$student->id] = (object)[
            'courseid' => $courseid,
            'studentid' => $student->id,
            'lastactivity' => $DB->get_field('logstore_standard_log', 'MAX(timecreated)', ['userid' => $student->id, 'courseid' => $courseid]),
            'totalactivities' => $activitycount,
            'averagegrade' => $finalgrade,
            'coursecompletion' => (int)$iscomplete,
            'timeupdated' => time()
        ];

        // Update or insert into lad_students.
        if ($DB->record_exists('lad_students', ['courseid' => $courseid, 'studentid' => $student->id])) {
            $DB->update_record('lad_students', $studentdata[$student->id]);
        } else {
            $studentdata[$student->id]->timecreated = time();
            $DB->insert_record('lad_students', $studentdata[$student->id]);
        }
    }

    // 2. Gather overall course metrics.
    $totalstudents = count($students);
    $completedstudents = $DB->count_records('lad_students', ['courseid' => $courseid, 'coursecompletion' => 1]);
    $averagecoursegrade = $DB->get_field('lad_students', 'AVG(averagegrade)', ['courseid' => $courseid]);

    $coursemetrics = (object)[
        'courseid' => $courseid,
        'totalstudents' => $totalstudents,
        'completedstudents' => $completedstudents,
        'averagecoursegrade' => $averagecoursegrade,
        'timeupdated' => time()
    ];

    // Update or insert into lad_courses.
    if ($DB->record_exists('lad_courses', ['courseid' => $courseid])) {
        $DB->update_record('lad_courses', $coursemetrics);
    } else {
        $coursemetrics->timecreated = time();
        $DB->insert_record('lad_courses', $coursemetrics);
    }

    // 3. Generate predictive alerts based on new data.
    $allactiveladinstances = $DB->get_records('lad', ['course' => $courseid]);
    foreach ($allactiveladinstances as $ladinstance) {
        lad_generate_alerts($ladinstance->id, $courseid, $studentdata); // Pass aggregated data
    }

    mtrace('Finished LAD data aggregation for course ID: ' . $courseid);

    return true;
}

/**
 * Retrieves gamification metrics for a course, useful for leaderboards.
 *
 * This assumes integration with a gamification plugin or custom logic.
 * For this example, it will return dummy data.
 *
 * @param int $courseid The course ID.
 * @return array An array of gamification data (e.g., points, badges for students).
 */
function lad_get_gamification_metrics(int $courseid) {
    global $DB;

    // Check if gamification is enabled in settings.
    if (!get_config('mod_lad', 'enable_gamification')) {
        return [];
    }

    $metrics = [];
    $students = get_enrolled_users(context_course::instance($courseid));

    foreach ($students as $student) {
        // Simulate gamification points and badges.
        // In a real scenario, this would query a dedicated gamification plugin's tables.
        $points = rand(100, 1000);
        $badges = rand(0, 5);

        $metrics[] = [
            'userid' => $student->id,
            'fullname' => fullname($student),
            'points' => $points,
            'badges' => $badges
        ];
    }

    // Sort by points for a leaderboard view
    uasort($metrics, function($a, $b) { return $b['points'] <=> $a['points']; });

    return array_values($metrics);
}

// Moodle event observers will be registered in `db/events.php` to trigger data collection.
// Example: observer for `core/event.course_module_viewed` to track engagement.
// Example: observer for `core/event.grade_exported` to track grades.
