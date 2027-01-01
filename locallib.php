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
 * DBLab submission plugin for Moodle Assignments.
 *
 * @package    assignsubmission_dblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */


/**
 * Library class for the DBLab submission plugin.
 *
 * @package    assignsubmission_dblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class assign_submission_dblab extends assign_submission_plugin {
    /** @var string Name of the form field holding the serialized submission payload. */
    const FIELD = 'assignsubmission_dblab_data';

    /** @var int Maximum serialized submission size in bytes. */
    const MAX_BYTES = 262144;

    /**
     * Get the name of the submission plugin.
     *
     * @return string
     */
    public function get_name() {
        return get_string('pluginname', 'assignsubmission_dblab');
    }

    /**
     * Fetch the submission record from assignsubmission_dblab.
     *
     * @param int $submissionid
     * @return stdClass|false
     */
    private function get_record(int $submissionid) {
        global $DB;
        return $DB->get_record('assignsubmission_dblab', ['submission' => $submissionid]);
    }

    /**
     * Validate and count items in the submitted payload.
     *
     * @param string $raw
     * @return array [string $cleanpayload, int $count]
     */
    protected function parse_payload(string $raw): array {
        $trimmed = trim($raw);
        if ($trimmed === '' || strlen($trimmed) > self::MAX_BYTES) {
            return ['', 0];
        }
        $engine = (string) ($this->get_config('engine') ?: 'sqlite');
        if ($engine === 'er') {
            $decoded = json_decode($trimmed, true);
            if (
                !is_array($decoded) || ($decoded['schema'] ?? '') !== 'er-v1'
                || !is_array($decoded['entities'] ?? null)
            ) {
                return ['', 0];
            }
            $count = count($decoded['entities']);
            return $count > 0 ? [$trimmed, $count] : ['', 0];
        }
        $lines = count(preg_split('/\r\n|\r|\n/', $trimmed));
        return [$trimmed, max(1, $lines)];
    }

    /**
     * Default dataset identifier following the site DBLab data language setting.
     *
     * @return string
     */
    public static function default_dataset(): string {
        return get_config('filter_dblab', 'datalang') === 'sr' ? 'skola' : 'school';
    }

    /**
     * Grouped dataset options for the assignment settings select, site data language first.
     *
     * @return array<string, array<string, string>>
     */
    public static function dataset_options(): array {
        $sitelang = get_config('filter_dblab', 'datalang') === 'sr' ? 'sr' : 'en';
        $groups = [
            get_string('engine_sqlite', 'assignsubmission_dblab') => [
                ['en' => 'school', 'sr' => 'skola', 'str' => 'dataset_skola'],
                ['en' => 'library', 'sr' => 'biblioteka', 'str' => 'dataset_biblioteka'],
                ['en' => 'store', 'sr' => 'prodavnica', 'str' => 'dataset_prodavnica'],
                ['en' => 'company', 'sr' => 'kompanija', 'str' => 'dataset_kompanija'],
                ['en' => 'movies', 'sr' => 'filmovi', 'str' => 'dataset_filmovi'],
                ['en' => 'hospital', 'sr' => 'bolnica', 'str' => 'dataset_bolnica'],
            ],
            get_string('engine_document', 'assignsubmission_dblab') => [
                ['en' => 'school_doc', 'sr' => 'skola_doc', 'str' => 'dataset_skola_doc'],
                ['en' => 'store_doc', 'sr' => 'prodavnica_doc', 'str' => 'dataset_prodavnica_doc'],
                ['en' => 'blog_en_doc', 'sr' => 'blog_doc', 'str' => 'dataset_blog_doc'],
            ],
            get_string('engine_kv', 'assignsubmission_dblab') => [
                ['en' => 'session_cache', 'sr' => 'kes_sesije', 'str' => 'dataset_kes_sesije'],
                ['en' => 'leaderboard', 'sr' => 'rang_lista', 'str' => 'dataset_rang_lista'],
                ['en' => 'shopping_cart', 'sr' => 'korpa', 'str' => 'dataset_korpa'],
            ],
            get_string('engine_graph', 'assignsubmission_dblab') => [
                ['en' => 'social_network', 'sr' => 'drustvena_mreza', 'str' => 'dataset_drustvena_mreza'],
                ['en' => 'movies_graph', 'sr' => 'filmovi_graf', 'str' => 'dataset_filmovi_graf'],
                ['en' => 'road_network', 'sr' => 'saobracaj', 'str' => 'dataset_saobracaj'],
            ],
        ];
        $otherlang = $sitelang === 'sr' ? 'en' : 'sr';
        $othersuffix = ' (' . get_string('datalang_' . $otherlang, 'filter_dblab') . ')';
        $out = [];
        foreach ($groups as $grouplabel => $items) {
            $first = [];
            $other = [];
            foreach ($items as $item) {
                $name = get_string($item['str'], 'filter_dblab');
                $first[$item[$sitelang]] = $name;
                $other[$item[$otherlang]] = $name . $othersuffix;
            }
            $out[$grouplabel] = $first + $other;
        }
        return $out;
    }

    /**
     * Settings for this submission plugin in the assignment form.
     *
     * @param MoodleQuickForm $mform
     * @return void
     */
    public function get_settings(MoodleQuickForm $mform) {
        $engines = [
            'sqlite' => get_string('engine_sqlite', 'assignsubmission_dblab'),
            'ra' => get_string('engine_ra', 'assignsubmission_dblab'),
            'mysql' => get_string('engine_mysql', 'assignsubmission_dblab'),
            'document' => get_string('engine_document', 'assignsubmission_dblab'),
            'kv' => get_string('engine_kv', 'assignsubmission_dblab'),
            'graph' => get_string('engine_graph', 'assignsubmission_dblab'),
            'er' => get_string('engine_er', 'assignsubmission_dblab'),
        ];
        $mform->addElement('select', 'assignsubmission_dblab_engine', get_string('engine', 'assignsubmission_dblab'), $engines);
        $mform->addHelpButton('assignsubmission_dblab_engine', 'engine', 'assignsubmission_dblab');
        $mform->setDefault('assignsubmission_dblab_engine', (string) ($this->get_config('engine') ?: 'sqlite'));
        $mform->hideIf('assignsubmission_dblab_engine', 'assignsubmission_dblab_enabled', 'notchecked');

        $mform->addElement(
            'selectgroups',
            'assignsubmission_dblab_dataset',
            get_string('dataset', 'assignsubmission_dblab'),
            self::dataset_options()
        );
        $mform->addHelpButton('assignsubmission_dblab_dataset', 'dataset', 'assignsubmission_dblab');
        $mform->setDefault('assignsubmission_dblab_dataset', (string) ($this->get_config('dataset') ?: self::default_dataset()));
        $mform->hideIf('assignsubmission_dblab_dataset', 'assignsubmission_dblab_enabled', 'notchecked');
        $mform->hideIf('assignsubmission_dblab_dataset', 'assignsubmission_dblab_engine', 'eq', 'er');

        $mform->addElement(
            'textarea',
            'assignsubmission_dblab_customschemasql',
            get_string('customschemasql', 'assignsubmission_dblab'),
            ['rows' => 3, 'cols' => 60]
        );
        $mform->setType('assignsubmission_dblab_customschemasql', PARAM_RAW);
        $mform->addHelpButton('assignsubmission_dblab_customschemasql', 'customschemasql', 'assignsubmission_dblab');
        $mform->setDefault('assignsubmission_dblab_customschemasql', (string) $this->get_config('customschemasql'));
        $mform->hideIf('assignsubmission_dblab_customschemasql', 'assignsubmission_dblab_enabled', 'notchecked');
        $mform->hideIf('assignsubmission_dblab_customschemasql', 'assignsubmission_dblab_engine', 'eq', 'er');

        $mform->addElement(
            'textarea',
            'assignsubmission_dblab_startersql',
            get_string('startersql', 'assignsubmission_dblab'),
            ['rows' => 3, 'cols' => 60]
        );
        $mform->setType('assignsubmission_dblab_startersql', PARAM_RAW);
        $mform->addHelpButton('assignsubmission_dblab_startersql', 'startersql', 'assignsubmission_dblab');
        $mform->setDefault('assignsubmission_dblab_startersql', (string) $this->get_config('startersql'));
        $mform->hideIf('assignsubmission_dblab_startersql', 'assignsubmission_dblab_enabled', 'notchecked');
    }

    /**
     * Save the settings for the DBLab submission plugin.
     *
     * @param stdClass $data
     * @return bool
     */
    public function save_settings(stdClass $data) {
        $this->set_config('engine', (string) ($data->assignsubmission_dblab_engine ?? 'sqlite'));
        $this->set_config('dataset', trim((string) ($data->assignsubmission_dblab_dataset ?? self::default_dataset())));
        $this->set_config('customschemasql', trim((string) ($data->assignsubmission_dblab_customschemasql ?? '')));
        $this->set_config('startersql', trim((string) ($data->assignsubmission_dblab_startersql ?? '')));
        return true;
    }

    /**
     * Add form elements for the student submission editor.
     *
     * @param mixed $submission
     * @param MoodleQuickForm $mform
     * @param stdClass $data
     * @return bool
     */
    public function get_form_elements($submission, MoodleQuickForm $mform, stdClass $data) {
        global $PAGE;
        $stored = '';
        if ($submission) {
            $rec = $this->get_record((int) $submission->id);
            if ($rec && !empty($rec->payload)) {
                $stored = (string) $rec->payload;
            }
        }
        $mform->addElement('hidden', self::FIELD, $stored);
        $mform->setType(self::FIELD, PARAM_RAW);
        $hostid = 'assignsubmission_dblab_editor_' . ($submission ? (int) $submission->id : 0);
        global $CFG;
        $mform->addElement(
            'static',
            'assignsubmission_dblab_host',
            get_string('submissionlabel', 'assignsubmission_dblab'),
            html_writer::div('', 'assignsubmission_dblab_container', [
                'id' => $hostid,
                'data-settings' => json_encode([
                    'engine' => (string) ($this->get_config('engine') ?: 'sqlite'),
                    'dataset' => (string) ($this->get_config('dataset') ?: self::default_dataset()),
                    'customSchemaSql' => (string) $this->get_config('customschemasql'),
                    'starterSql' => (string) $this->get_config('startersql'),
                    'sqljsBase' => $CFG->wwwroot . '/filter/dblab/thirdparty/sqljs',
                    'contextid' => (int) $this->assignment->get_context()->id,
                ]),
            ])
        );
        $PAGE->requires->js_call_amd('assignsubmission_dblab/editor', 'initEditor', [$hostid, self::FIELD]);
        return true;
    }

    /**
     * Save the student's submission.
     *
     * @param stdClass $submission
     * @param stdClass $data
     * @return bool
     */
    public function save(stdClass $submission, stdClass $data) {
        global $DB;
        $raw = (string) ($data->{self::FIELD} ?? '');
        $trimmed = trim($raw);
        if (strlen($trimmed) > self::MAX_BYTES) {
            $maxkb = (int) round(self::MAX_BYTES / 1024);
            $this->set_error(get_string('error_toolarge', 'assignsubmission_dblab', $maxkb));
            return false;
        }
        $engine = (string) ($this->get_config('engine') ?: 'sqlite');
        if ($engine === 'er' && $trimmed !== '') {
            $decoded = json_decode($trimmed, true);
            if (
                !is_array($decoded) || ($decoded['schema'] ?? '') !== 'er-v1'
                || !is_array($decoded['entities'] ?? null)
            ) {
                $this->set_error(get_string('error_invalider', 'assignsubmission_dblab'));
                return false;
            }
        }
        [$payload, $count] = $this->parse_payload($raw);
        $existing = $this->get_record((int) $submission->id);
        if ($existing) {
            $existing->payload = $payload;
            $existing->summarycount = $count;
            return $DB->update_record('assignsubmission_dblab', $existing);
        }
        $rec = (object) [
            'assignment' => (int) $this->assignment->get_instance()->id,
            'submission' => (int) $submission->id,
            'payload' => $payload,
            'summarycount' => $count,
        ];
        return $DB->insert_record('assignsubmission_dblab', $rec) > 0;
    }

    /**
     * Short summary in the grading table (links to the full interactive view).
     *
     * @param stdClass $submission
     * @param bool $showviewlink
     * @return string
     */
    public function view_summary(stdClass $submission, &$showviewlink) {
        $rec = $this->get_record((int) $submission->id);
        if (!$rec || empty($rec->payload) || (int) $rec->summarycount === 0) {
            return '';
        }
        $showviewlink = true;
        return get_string('summarycount', 'assignsubmission_dblab', (int) $rec->summarycount);
    }

    /**
     * Full interactive view for the teacher (in Grader) and the student.
     *
     * @param stdClass $submission
     * @return string
     */
    public function view(stdClass $submission) {
        global $PAGE;
        $rec = $this->get_record((int) $submission->id);
        if (!$rec || empty($rec->payload)) {
            return '';
        }
        global $CFG;
        $hostid = 'assignsubmission_dblab_view_' . (int) $submission->id;
        $PAGE->requires->js_call_amd('assignsubmission_dblab/editor', 'initViewer', [$hostid]);
        return html_writer::div('', 'assignsubmission_dblab_container', [
                'id' => $hostid,
                'data-payload' => (string) $rec->payload,
                'data-settings' => json_encode([
                    'engine' => (string) ($this->get_config('engine') ?: 'sqlite'),
                    'dataset' => (string) ($this->get_config('dataset') ?: self::default_dataset()),
                    'customSchemaSql' => (string) $this->get_config('customschemasql'),
                    'sqljsBase' => $CFG->wwwroot . '/filter/dblab/thirdparty/sqljs',
                    'contextid' => (int) $this->assignment->get_context()->id,
                ]),
            ]);
    }

    /**
     * Whether the submission is empty.
     *
     * @param stdClass $submission
     * @return bool
     */
    public function is_empty(stdClass $submission) {
        $rec = $this->get_record((int) $submission->id);
        return !$rec || empty($rec->payload) || (int) $rec->summarycount === 0;
    }

    /**
     * Copy submission data to a new attempt.
     *
     * @param stdClass $sourcesubmission
     * @param stdClass $destsubmission
     * @return bool
     */
    public function copy_submission(stdClass $sourcesubmission, stdClass $destsubmission) {
        global $DB;
        $rec = $this->get_record((int) $sourcesubmission->id);
        if ($rec) {
            unset($rec->id);
            $rec->submission = (int) $destsubmission->id;
            $DB->insert_record('assignsubmission_dblab', $rec);
        }
        return true;
    }

    /**
     * Remove a single submission record.
     *
     * @param stdClass $submission
     * @return bool
     */
    public function remove(stdClass $submission) {
        global $DB;
        $DB->delete_records('assignsubmission_dblab', ['submission' => (int) $submission->id]);
        return true;
    }

    /**
     * Delete all records when the assignment instance is deleted.
     *
     * @return bool
     */
    public function delete_instance() {
        global $DB;
        $DB->delete_records('assignsubmission_dblab', ['assignment' => (int) $this->assignment->get_instance()->id]);
        return true;
    }
}
