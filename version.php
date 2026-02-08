<?php
/**
 * Version information for the Learning Analytics Dashboard (LAD) plugin.
 *
 * @package    mod_lad
 * @copyright  2024 John Mulama <johnmulama001@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author     John Mulama - Senior Software Engineer (johnmulama001@gmail.com)
 */

defined('MOODLE_INTERNAL') || die();

$plugin->component = 'mod_lad';
$plugin->version = 2024111500;   // YYYYMMDDXX format. Current date + 00.
$plugin->requires = 2023042400; // Moodle 4.5 minimum version.
$plugin->maturity = MATURITY_STABLE;
$plugin->release = '1.0.0 (Build 2024111500)';
$plugin->author = 'John Mulama - Senior Software Engineer';
$plugin->author_email = 'johnmulama001@gmail.com';
$plugin->description = 'A comprehensive Learning Analytics Dashboard for Moodle.';
