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

namespace assignsubmission_dblab;

use assign;
use assign_submission_dblab;
use assignsubmission_dblab\privacy\provider;
use context_module;
use core_privacy\local\metadata\collection;

/**
 * Unit tests for the DBLab assignment submission plugin.
 *
 * @package    assignsubmission_dblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \assign_submission_dblab
 */
final class locallib_test extends \advanced_testcase {
    /**
     * Create an assignment with DBLab submission enabled and an enrolled student.
     *
     * @param string $engine
     * @return array{assign: assign, plugin: assign_submission_dblab, student: \stdClass}
     */
    private function create_assign_with_dblab(string $engine = 'sqlite'): array {
        global $CFG;
        require_once($CFG->dirroot . '/mod/assign/locallib.php');

        $this->resetAfterTest();
        $course = $this->getDataGenerator()->create_course();
        $student = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $instance = $this->getDataGenerator()->create_module('assign', [
            'course' => $course->id,
            'assignsubmission_dblab_enabled' => 1,
            'assignsubmission_dblab_engine' => $engine,
        ]);
        $cm = get_coursemodule_from_instance('assign', $instance->id);
        $context = context_module::instance($cm->id);
        $assign = new assign($context, $cm, $course);
        $plugin = $assign->get_submission_plugin_by_type('dblab');

        return ['assign' => $assign, 'plugin' => $plugin, 'student' => $student];
    }

    /**
     * Build a minimal valid er-v1 JSON payload with the requested number of entities.
     *
     * @param int $entitycount
     * @return string
     */
    private function sample_er(int $entitycount): string {
        $entities = [];
        for ($i = 1; $i <= $entitycount; $i++) {
            $entities[] = ['id' => 'e' . $i, 'name' => 'Entity' . $i, 'attributes' => []];
        }
        return json_encode([
            'schema' => 'er-v1',
            'entities' => $entities,
            'relationships' => [],
            'generalizations' => [],
        ]);
    }

    /**
     * Saving SQL stores it, reports non-empty and formats the line count summary.
     */
    public function test_save_and_view_summary(): void {
        ['assign' => $assign, 'plugin' => $plugin, 'student' => $student] = $this->create_assign_with_dblab();
        $submission = $assign->get_user_submission($student->id, true);

        $this->assertTrue($plugin->is_empty($submission));

        $sql = "SELECT id, name\nFROM students\nWHERE grade > 4;";
        $this->assertTrue($plugin->save($submission, (object) [assign_submission_dblab::FIELD => $sql]));
        $this->assertFalse($plugin->is_empty($submission));

        $showviewlink = false;
        $summary = $plugin->view_summary($submission, $showviewlink);
        $this->assertTrue($showviewlink);
        $this->assertSame(get_string('summarycount', 'assignsubmission_dblab', 3), $summary);

        // Updating replaces the stored payload and line count.
        $this->assertTrue($plugin->save($submission, (object) [assign_submission_dblab::FIELD => 'SELECT 1;']));
        $this->assertSame(
            get_string('summarycount', 'assignsubmission_dblab', 1),
            $plugin->view_summary($submission, $showviewlink)
        );
    }

    /**
     * ER mode validates er-v1 JSON, counts entities and rejects malformed payloads.
     */
    public function test_er_mode_save_and_validation(): void {
        ['assign' => $assign, 'plugin' => $plugin, 'student' => $student] = $this->create_assign_with_dblab('er');
        $submission = $assign->get_user_submission($student->id, true);

        $this->assertTrue($plugin->save($submission, (object) [assign_submission_dblab::FIELD => $this->sample_er(2)]));
        $this->assertFalse($plugin->is_empty($submission));
        $showviewlink = false;
        $this->assertSame(
            get_string('summarycount', 'assignsubmission_dblab', 2),
            $plugin->view_summary($submission, $showviewlink)
        );

        // An er-v1 payload with zero entities is treated as empty without an error.
        $this->assertTrue($plugin->save($submission, (object) [assign_submission_dblab::FIELD => $this->sample_er(0)]));
        $this->assertTrue($plugin->is_empty($submission));

        // Malformed JSON or wrong schema is rejected with an error message.
        $this->assertFalse($plugin->save($submission, (object) [assign_submission_dblab::FIELD => 'not-json']));
        $this->assertSame(get_string('error_invalider', 'assignsubmission_dblab'), $plugin->get_error());

        $wrong = json_encode(['schema' => 'wrong', 'entities' => [['id' => 'e1']]]);
        $this->assertFalse($plugin->save($submission, (object) [assign_submission_dblab::FIELD => $wrong]));
        $this->assertSame(get_string('error_invalider', 'assignsubmission_dblab'), $plugin->get_error());
    }

    /**
     * Payloads exceeding MAX_BYTES are rejected with an error instead of saving an empty record.
     */
    public function test_oversize_payload_rejected(): void {
        ['assign' => $assign, 'plugin' => $plugin, 'student' => $student] = $this->create_assign_with_dblab();
        $submission = $assign->get_user_submission($student->id, true);

        $huge = 'SELECT ' . str_repeat('a', assign_submission_dblab::MAX_BYTES + 100) . ';';
        $result = $plugin->save($submission, (object) [assign_submission_dblab::FIELD => $huge]);

        $this->assertFalse($result);
        $maxkb = (int) round(assign_submission_dblab::MAX_BYTES / 1024);
        $this->assertSame(get_string('error_toolarge', 'assignsubmission_dblab', $maxkb), $plugin->get_error());
    }

    /**
     * Default dataset follows the filter_dblab datalang setting.
     */
    public function test_default_dataset_follows_datalang(): void {
        $this->resetAfterTest();
        set_config('datalang', 'en', 'filter_dblab');
        $this->assertSame('school', assign_submission_dblab::default_dataset());

        set_config('datalang', 'sr', 'filter_dblab');
        $this->assertSame('skola', assign_submission_dblab::default_dataset());
    }

    /**
     * Dataset options expose all 4 engine groups covering all 30 built-in EN/SR datasets.
     */
    public function test_dataset_options(): void {
        $this->resetAfterTest();
        set_config('datalang', 'en', 'filter_dblab');
        $groups = assign_submission_dblab::dataset_options();
        $this->assertCount(4, $groups);
        $total = 0;
        $firstkeys = [];
        foreach ($groups as $items) {
            $total += count($items);
            $firstkeys[] = array_key_first($items);
        }
        $this->assertSame(30, $total);
        $this->assertSame(['school', 'school_doc', 'session_cache', 'social_network'], $firstkeys);
    }

    /**
     * Copying, removing and deleting an assignment instance manage records cleanly.
     */
    public function test_copy_remove_and_delete_instance(): void {
        global $DB;
        ['assign' => $assign, 'plugin' => $plugin, 'student' => $student] = $this->create_assign_with_dblab();
        $first = $assign->get_user_submission($student->id, true, 0);
        $second = $assign->get_user_submission($student->id, true, 1);

        $plugin->save($first, (object) [assign_submission_dblab::FIELD => 'SELECT 42;']);

        $this->assertTrue($plugin->copy_submission($first, $second));
        $this->assertFalse($plugin->is_empty($second));

        $this->assertTrue($plugin->remove($first));
        $this->assertTrue($plugin->is_empty($first));
        $this->assertFalse($plugin->is_empty($second));

        $this->assertTrue($plugin->delete_instance());
        $this->assertSame(0, $DB->count_records('assignsubmission_dblab', [
            'assignment' => $assign->get_instance()->id,
        ]));
    }

    /**
     * The privacy provider declares the assignsubmission_dblab table.
     *
     * @covers \assignsubmission_dblab\privacy\provider
     */
    public function test_privacy_metadata(): void {
        $collection = new collection('assignsubmission_dblab');
        $result = provider::get_metadata($collection);
        $items = $result->get_collection();
        $this->assertCount(1, $items);
        $this->assertSame('assignsubmission_dblab', $items[0]->get_name());
    }
}
