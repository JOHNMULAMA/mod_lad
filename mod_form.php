<?php
/**
 * Form definition for the Learning Analytics Dashboard (LAD) activity module.
 *
 * Defines the standard Moodle activity module settings form.
 *
 * @package    mod_lad
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/course/moodleform_mod.php');

/**
 * Class mod_lad_mod_form.
 */
class mod_lad_mod_form extends mootleform_mod {

    /**
     * Creates the form definition for the LAD activity module.
     */
    public function definition() {
        $mform = $this->_form;

        // General settings.
        $mform->addElement('header', 'general', get_string('general', 'form'));

        $mform->addElement('text', 'name', get_string('ladname', 'mod_lad'), array('size' => '64'));
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required', null, 'client');
        $mform->addRule('name', get_string('maximumchars', '', 255), 'maxlength', 255, 'client');

        $this->add_intro_editor(true, get_string('ladsummary', 'mod_lad'));

        // Add all the standard Moodle activity configuration fields.
        $this->standard_grading_coursemodule_elements();
        $this->standard_coursemodule_elements();

        // Add all the standard Moodle activity configuration buttons.
        $this->add_action_buttons();
    }

    /**
     * Defines advanced form elements (if any) - not used for basic LAD form.
     */
    public function definition_after_data() {
        // No advanced settings specific to the activity instance for LAD.
        // Most LAD configuration is global or per-user through the dashboard itself.
    }

    /**
     * Fetches default values for LAD activity instance settings.
     *
     * @param stdClass $course The course object.
     * @return array An array of default form values.
     */
    public function get_default_mod_config(stdClass $course) {
        return [
            // Default values can be set here if needed.
            // For LAD, default configuration is mostly at the plugin admin settings level.
        ];
    }
}
