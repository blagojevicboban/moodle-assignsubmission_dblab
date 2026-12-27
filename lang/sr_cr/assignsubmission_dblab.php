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
 * Serbian (Cyrillic) strings for assignsubmission_dblab.
 *
 * @package    assignsubmission_dblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['customschemasql'] = 'Прилагођени SQL шеме';
$string['customschemasql_help'] = 'Опционе DDL/seed SQL наредбе за почетну шему базе.';
$string['dataset'] = 'Скуп података';
$string['dataset_help'] = 'Идентификатор уграђеног скупа података (нпр. skola, biblioteka, prodavnica, skola_doc, drustvena_mreza или school, library, shop).';
$string['default'] = 'Укључено подразумевано';
$string['default_help'] = 'Ако је укључено, овај тип предаје биће подразумевано активан за све нове задатке.';
$string['enabled'] = 'DBLab база података';
$string['enabled_help'] = 'Ако је укључено, ученици могу да пишу и покрећу упите над базом података или праве ER дијаграм као предају задатка.';
$string['engine'] = 'Тип базе / режим';
$string['engine_document'] = 'NoSQL — Документи (MongoDB)';
$string['engine_er'] = 'Ченов ER дијаграм';
$string['engine_graph'] = 'NoSQL — Граф (Cypher)';
$string['engine_help'] = 'Изаберите да ли ученици предају SQLite SQL, релациону алгебру, MariaDB/MySQL, NoSQL упите или ER дијаграм.';
$string['engine_kv'] = 'NoSQL — Кључ–вредност (Redis)';
$string['engine_mysql'] = 'MariaDB / MySQL';
$string['engine_ra'] = 'Релациона алгебра';
$string['engine_sqlite'] = 'SQLite (SQL)';
$string['error_invalider'] = 'Предати подаци за ER дијаграм нису исправни.';
$string['error_toolarge'] = 'Предаја премашује највећу дозвољену величину од {$a} KB.';
$string['pluginname'] = 'DBLab база података';
$string['privacy:metadata:assignmentid'] = 'ID задатка.';
$string['privacy:metadata:payloadpurpose'] = 'Подаци предаје (DBLab база података) које је ученик послао.';
$string['privacy:metadata:submissionpurpose'] = 'ID предаје који повезује запис са корисником.';
$string['privacy:metadata:summarycountpurpose'] = 'Број ставки у предатом раду.';
$string['privacy:metadata:tablepurpose'] = 'Чува рад (DBLab база података) предат за сваки покушај задатка.';
$string['startersql'] = 'Почетни упит или ER JSON';
$string['startersql_help'] = 'Опциони почетни упит/скрипта (или er-v1 JSON за ER режим) који се приказује ученицима.';
$string['submissionlabel'] = 'DBLab база података';
$string['summarycount'] = '{$a} линија / ентитета';
