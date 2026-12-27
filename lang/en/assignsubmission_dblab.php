<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * English strings for assignsubmission_dblab.
 *
 * @package    assignsubmission_dblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['customschemasql'] = 'Custom schema SQL';
$string['customschemasql_help'] = 'Optional DDL/seed SQL statements appended to or replacing the starter schema.';
$string['dataset'] = 'Dataset';
$string['dataset_help'] = 'Built-in dataset identifier (for example school, library, shop, school_doc, social_network, or skola, biblioteka, prodavnica).';
$string['default'] = 'Enabled by default';
$string['default_help'] = 'If set, this submission method will be enabled by default for all new assignments.';
$string['enabled'] = 'DBLab database lab';
$string['enabled_help'] = 'If enabled, students can write and run database queries or build an ER diagram as their assignment submission.';
$string['engine'] = 'Database engine / mode';
$string['engine_document'] = 'NoSQL — Document (MongoDB)';
$string['engine_er'] = 'Chen ER Diagram';
$string['engine_graph'] = 'NoSQL — Graph (Cypher)';
$string['engine_help'] = 'Choose whether students submit SQLite SQL, Relational Algebra, MariaDB/MySQL, NoSQL queries, or an ER diagram.';
$string['engine_kv'] = 'NoSQL — Key-Value (Redis)';
$string['engine_mysql'] = 'MariaDB / MySQL';
$string['engine_ra'] = 'Relational Algebra';
$string['engine_sqlite'] = 'SQLite (SQL)';
$string['error_invalider'] = 'The submitted ER diagram data is not valid.';
$string['error_toolarge'] = 'The submission exceeds the maximum allowed size of {$a} KB.';
$string['pluginname'] = 'DBLab database lab';
$string['privacy:metadata:assignmentid'] = 'Assignment ID.';
$string['privacy:metadata:payloadpurpose'] = 'The DBLab database lab data submitted by the student.';
$string['privacy:metadata:submissionpurpose'] = 'The submission ID that links to submissions for the user.';
$string['privacy:metadata:summarycountpurpose'] = 'Number of items in the submitted work.';
$string['privacy:metadata:tablepurpose'] = 'Stores the DBLab database lab work submitted for each assignment attempt.';
$string['startersql'] = 'Starter query or ER JSON';
$string['startersql_help'] = 'Optional starter query/script (or er-v1 JSON for ER mode) shown to students.';
$string['submissionlabel'] = 'DBLab database lab';
$string['summarycount'] = '{$a} lines / entities';
