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
 * DBLab assignment submission editor and runnable read-only viewer.
 *
 * @module     assignsubmission_dblab/editor
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const EMPTY_ER = {schema: 'er-v1', entities: [], relationships: [], generalizations: []};

/**
 * Read the settings that PHP left on the element: js_call_amd is only for short arguments.
 *
 * @param {HTMLElement} host
 * @returns {Object}
 */
const readSettings = (host) => JSON.parse(host.dataset.settings || '{}');

/**
 * Build a dblab-v1 configuration object.
 *
 * @param {Object} opts
 * @param {string} value
 * @param {boolean} readOnly
 * @returns {Object}
 */
const buildCfg = (opts, value, readOnly) => {
    const eng = opts.engine || 'sqlite';
    const isNosql = eng === 'document' || eng === 'kv' || eng === 'graph';
    let engine = eng;
    if (eng === 'ra') {
        engine = 'sqlite';
    } else if (isNosql) {
        engine = 'nosql';
    }
    return {
        schema: 'dblab-v1',
        engine,
        language: eng === 'ra' ? 'ra' : 'sql',
        model: isNosql ? eng : 'document',
        dataset: opts.dataset || 'skola',
        customSchemaSql: opts.customSchemaSql || '',
        starterSql: value || opts.starterSql || '',
        mode: readOnly ? 'readonly' : 'sandbox',
        ui: {
            showSchemaTree: true,
            showErDiagram: true,
            allowStepper: false,
            allowPlan: true,
            allowLanguages: false,
            allowSessions: false,
            allowBackup: false,
            allowRun: true,
            maxRows: 200,
        },
    };
};

/**
 * Parse an er-v1 JSON string or return an empty model.
 *
 * @param {string} raw
 * @returns {Object}
 */
const parseEr = (raw) => {
    if (!raw) {
        return EMPTY_ER;
    }
    try {
        const obj = JSON.parse(raw);
        return obj && obj.schema === 'er-v1' ? obj : EMPTY_ER;
    } catch (e) {
        return EMPTY_ER;
    }
};

/**
 * Mount the appropriate DBLab workspace by engine type.
 *
 * @param {HTMLElement} host
 * @param {Object} cfg
 * @param {Object} opts
 * @param {Function|null} onErChange
 */
const mountByEngine = async(host, cfg, opts, onErChange) => {
    if (cfg.engine === 'er') {
        const {mountErEditor} = await import('filter_dblab/ui/er_editor-lazy');
        await mountErEditor(host, cfg, onErChange);
    } else if (cfg.engine === 'nosql') {
        const {mountNosqlWorkspace} = await import('filter_dblab/ui/nosql_workspace-lazy');
        await mountNosqlWorkspace(host, cfg);
    } else if (cfg.engine === 'mysql') {
        const {mountServerWorkspace} = await import('filter_dblab/ui/server_workspace-lazy');
        await mountServerWorkspace(host, cfg, opts.contextid || 0);
    } else {
        const {mountWorkspace} = await import('filter_dblab/ui/workspace-lazy');
        await mountWorkspace(host, cfg, opts.sqljsBase || '');
    }
};

/**
 * Mount the interactive DBLab workspace inside the submission form.
 *
 * @param {string} hostId
 * @param {string} fieldName
 */
export const initEditor = async(hostId, fieldName) => {
    const host = document.getElementById(hostId);
    const input = document.querySelector(`input[name="${fieldName}"]`);
    if (!host || !input) {
        return;
    }
    const opts = readSettings(host);
    const cfg = buildCfg(opts, input.value, false);
    if (cfg.engine === 'er') {
        cfg.model = parseEr(input.value || opts.starterSql || '');
        await mountByEngine(host, cfg, opts, (model) => {
            input.value = JSON.stringify(model);
        });
        return;
    }
    await mountByEngine(host, cfg, opts, null);
    const editor = host.querySelector('[data-region="sql-input"]');
    if (editor) {
        const sync = () => {
            input.value = editor.value;
        };
        editor.addEventListener('input', sync);
        editor.addEventListener('change', sync);
        sync();
    }
};

/**
 * Mount the runnable read-only DBLab viewer for grading and review.
 *
 * @param {string} hostId element with data-payload and data-settings
 */
export const initViewer = async(hostId) => {
    const host = document.getElementById(hostId);
    const payload = host?.dataset.payload;
    if (!payload) {
        return;
    }
    const opts = readSettings(host);
    const cfg = buildCfg(opts, payload, true);
    if (cfg.engine === 'er') {
        cfg.model = parseEr(payload);
    }
    await mountByEngine(host, cfg, opts, null);
};
