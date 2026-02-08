<?php
/**
 * Privacy provider for the Learning Analytics Dashboard (LAD) plugin.
 *
 * Implements GDPR privacy API functions for handling user data.
 *
 * @package    mod_lad
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

namespace mod_lad\privacy;

use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\context_aware_provider;
use core_privacy\local\request\context_instance_provider;
use core_privacy\local\request\transform_data;
use core_privacy\local\request\user_preference_provider;

/**
 * Privacy provider for mod_lad.
 *
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */
class provider implements context_aware_provider, context_instance_provider, user_preference_provider {

    /**
     * Get the list of contexts that contain user data for the given user.
     *
     * @param int $userid The user ID.
     * @return approved_contextlist The list of contexts.
     */
    public static function get_contexts_for_userid(int $userid): approved_contextlist {
        global $DB;
        $contextlist = new approved_contextlist();

        // Data in `lad_students` (student activity data).
        $records = $DB->get_records('lad_students', ['studentid' => $userid], '', 'id, courseid');
        foreach ($records as $record) {
            $contextlist->add_context_with_instance( 
            
            ob_start();
            
            
            CONTEXT_COURSE, $record->courseid, 'lad_students', $record->id);
            
            // Retrieve content and clean output buffer.
            ob_get_clean();
            

        }

        // Data in `lad_alerts` (alerts related to the student).
        $records = $DB->get_records('lad_alerts', ['studentid' => $userid], '', 'id, courseid, ladid');
        foreach ($records as $record) {
            $cmid = $DB->get_field('course_modules', 'id', ['course' => $record->courseid, 'instance' => $record->ladid, 'module' => $DB->get_field('modules', 'id', ['name' => 'lad'])]);
            if ($cmid) {
                $contextlist->add_context_with_instance( 
                
                ob_start();
                
                
                CONTEXT_MODULE, $cmid, 'lad_alerts', $record->id);
                
                // Retrieve content and clean output buffer.
                ob_get_clean();
                

            }
        }

        // Data in `lad_widget_config` (per-user widget configuration).
        $records = $DB->get_records('lad_widget_config', ['userid' => $userid], '', 'id, courseid');
        foreach ($records as $record) {
            $contextlist->add_context_with_instance( 
            
            ob_start();
            
            
            CONTEXT_COURSE, $record->courseid, 'lad_widget_config', $record->id);
            
            // Retrieve content and clean output buffer.
            ob_get_clean();
            

        }

        return $contextlist;
    }

    /**
     * Delete all user data associated with the given context.
     *
     * @param 	extcontext $context The context we are operating in.
     * @param int $userid The user ID.
     * @return void
     */
    public static function delete_data_for_user_in_context(	extcontext $context, int $userid): void {
        global $DB;

        switch ($context->contextlevel) {
            case CONTEXT_COURSE:
                // Find relevant lad_students and lad_widget_config records for this user in this course.
                $DB->delete_records('lad_students', ['courseid' => $context->instanceid, 'studentid' => $userid]);
                $DB->delete_records('lad_widget_config', ['courseid' => $context->instanceid, 'userid' => $userid]);
                $DB->delete_records('lad_alerts', [
                    'courseid' => $context->instanceid,
                    'studentid' => $userid
                ]);
                break;

            case CONTEXT_MODULE:
                $cm = get_coursemodule_from_id('lad', $context->instanceid, 0, false);
                if ($cm) {
                    // Delete lad_alerts related to this user and this specific LAD instance.
                    $DB->delete_records('lad_alerts', [
                        'ladid' => $cm->instance,
                        'courseid' => $cm->course,
                        'studentid' => $userid
                    ]);
                }
                break;

            case CONTEXT_USER:
                // Deleting all user preferences stored in lad_widget_config for this user.
                $DB->delete_records('lad_widget_config', ['userid' => $userid]);
                // Delete all student aggregates and alerts related to this user across all courses.
                $DB->delete_records('lad_students', ['studentid' => $userid]);
                $DB->delete_records('lad_alerts', ['studentid' => $userid]);
                break;

            case CONTEXT_SYSTEM:
                // LAD doesn't store direct user data at SYSTEM level outside of already handled contexts.
                break;
        }
    }

    /**
     * Export all user data associated with the given context.
     *
     * @param 	extcontext $context The context we are operating in.
     * @param int $userid The user ID.
     * @return array An array of user data to be exported.
     */
    public static function export_data_for_user_in_context(	extcontext $context, int $userid): array {
        global $DB;
        $data = [];

        switch ($context->contextlevel) {
            case CONTEXT_COURSE:
                // Export lad_students data.
                $studentdata = $DB->get_record(
                    'lad_students',
                    ['courseid' => $context->instanceid, 'studentid' => $userid]
                );
                if ($studentdata) {
                    $data['lad_student_analytics'] = transform_data::for_export($studentdata);
                }

                // Export lad_widget_config data.
                $widgetconfig = $DB->get_record(
                    'lad_widget_config',
                    ['courseid' => $context->instanceid, 'userid' => $userid]
                );
                if ($widgetconfig) {
                    $data['lad_dashboard_widget_config'] = transform_data::for_export($widgetconfig);
                }

                // Export lad_alerts data relevant to the user in this course.
                $alerts = $DB->get_records(
                    'lad_alerts',
                    ['courseid' => $context->instanceid, 'studentid' => $userid]
                );
                if ($alerts) {
                    $data['lad_student_alerts'] = transform_data::for_export($alerts);
                }
                break;

            case CONTEXT_MODULE:
                $cm = get_coursemodule_from_id('lad', $context->instanceid, 0, false);
                if ($cm) {
                    $alerts = $DB->get_records(
                        'lad_alerts',
                        ['ladid' => $cm->instance, 'courseid' => $cm->course, 'studentid' => $userid]
                    );
                    if ($alerts) {
                        $data['lad_module_alerts'] = transform_data::for_export($alerts);
                    }
                }
                break;

            case CONTEXT_USER:
                // Export all lad_widget_config for this user across all courses.
                $widgetconfigs = $DB->get_records(
                    'lad_widget_config',
                    ['userid' => $userid]
                );
                if ($widgetconfigs) {
                    $data['all_lad_dashboard_widget_configs'] = transform_data::for_export($widgetconfigs);
                }
                // Export all lad_students data for this user across all courses.
                $allstudentdata = $DB->get_records(
                    'lad_students',
                    ['studentid' => $userid]
                );
                if ($allstudentdata) {
                    $data['all_lad_student_analytics'] = transform_data::for_export($allstudentdata);
                }
                // Export all lad_alerts for this user across all courses/LAD instances.
                $overallalerts = $DB->get_records(
                    'lad_alerts',
                    ['studentid' => $userid]
                );
                if ($overallalerts) {
                    $data['all_lad_student_alerts'] = transform_data::for_export($overallalerts);
                }
                break;

            case CONTEXT_SYSTEM:
                // No user data stored directly at SYSTEM level by LAD.
                break;
        }

        return $data;
    }

    /**
     * Returns the list of areas and the associated data that has a user preference.
     *
     * @return array|null Null if there are no preferences.
     */
    public static function get_user_preference_areas(): ?array {
        return [
            'lad_dashboard_widgets' => [
                'plugin' => 'mod_lad',
                'description' => 'User-specific Learning Analytics Dashboard widget layout and configuration.',
                'type' => user_preference_provider::PREFERENCE_TYPE_CUSTOM,
                // This is a custom type because it stores JSON data.
            ]
        ];
    }

    /**
     * Delete all of a user's preferences in the given area.
     *
     * @param string $area The area to delete the preferences from.
     * @param int $userid The user ID.
     * @return void
     */
    public static function delete_preference(string $area, int $userid): void {
        global $DB;

        switch ($area) {
            case 'lad_dashboard_widgets':
                $DB->delete_records('lad_widget_config', ['userid' => $userid]);
                break;
            // Add other preference areas if they existed.
        }
    }

    /**
     * Returns a content for the user preferences.
     *
     * @param string $area The area to export.
     * @param int $userid The user ID.
     * @return array An array of preferences.
     */
    public static function export_preference(string $area, int $userid): array {
        global $DB;
        $data = [];

        switch ($area) {
            case 'lad_dashboard_widgets':
                $records = $DB->get_records('lad_widget_config', ['userid' => $userid]);
                $configs = [];
                foreach ($records as $record) {
                    $configs[] = transform_data::for_export($record);
                }
                if (!empty($configs)) {
                    $data['lad_dashboard_widget_configs'] = $configs;
                }
                break;
        }

        return $data;
    }
}
