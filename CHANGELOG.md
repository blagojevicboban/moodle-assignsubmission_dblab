# Changelog

## 0.2.1 (2027-01-01)

- Fixed (#1): the saved work and the settings of the exercise reach JavaScript as data attributes of the element, not as js_call_amd arguments, which Moodle limits to 1024 characters. A developer debugging notice on the submission pages is gone.

## 0.2.0 (2026-12-27)

- Localized all database engine names in assignment settings (`en`, `sr_lt`, `sr_cr`).
- Default dataset now follows `filter_dblab/datalang` (`school` on English sites, `skola` on Serbian sites).
- Clear validation errors when a submission exceeds 256 KB or contains malformed `er-v1` JSON, instead of silently saving an empty submission.
- Added PHPUnit test suite (`tests/locallib_test.php`) and enabled `phpunit` in Moodle Plugin CI.
- Added `$plugin->source` and `$plugin->tracker` in `version.php`, updated `filter_dblab` dependency to `2026122700` (1.9.0+), raised maturity to `MATURITY_BETA`, added grouped dataset picker (`selectgroups`), lazy-loaded `filter_dblab` workspaces, and aligned `description.html` with the DBLab plugin family.

## 0.1.0 (2026-12-15)

- First release: DBLab as an assignment submission type. Students write and run database queries or draw an ER diagram directly in the assignment.
- The teacher opens every submission in the Moodle grader next to the rubric and the feedback.
- Settings of the assignment: choose the engine and the dataset, and give an optional schema and starter query.
- Backup and restore, the Privacy API (export and deletion), copy of a submission, remove and delete of an assignment.
- Strings in English, Serbian Latin and Serbian Cyrillic.
- Requires filter_dblab 2026121304.
