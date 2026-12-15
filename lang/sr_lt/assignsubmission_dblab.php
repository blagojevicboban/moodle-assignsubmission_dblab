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
 * Serbian (Latin) strings for assignsubmission_dblab.
 *
 * @package    assignsubmission_dblab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['customschemasql'] = 'Prilagođeni SQL šeme';
$string['customschemasql_help'] = 'Opcione DDL/seed SQL naredbe za početnu šemu baze.';
$string['dataset'] = 'Skup podataka';
$string['dataset_help'] = 'Identifikator ugrađenog skupa podataka (npr. skola, biblioteka, prodavnica, skola_doc, drustvena_mreza).';
$string['default'] = 'Uključeno podrazumevano';
$string['default_help'] = 'Ako je uključeno, ovaj tip predaje biće podrazumevano aktivan za sve nove zadatke.';
$string['enabled'] = 'DBLab baza podataka';
$string['enabled_help'] = 'Ako je uključeno, učenici mogu da pišu i pokreću upite nad bazom podataka ili prave ER dijagram kao predaju zadatka.';
$string['engine'] = 'Tip baze / režim';
$string['engine_help'] = 'Izaberite da li učenici predaju SQLite SQL, relacionu algebru, MariaDB/MySQL, NoSQL upite ili ER dijagram.';
$string['pluginname'] = 'DBLab baza podataka';
$string['privacy:metadata:assignmentid'] = 'ID zadatka.';
$string['privacy:metadata:payloadpurpose'] = 'Podaci predaje (DBLab baza podataka) koje je učenik poslao.';
$string['privacy:metadata:submissionpurpose'] = 'ID predaje koji povezuje zapis sa korisnikom.';
$string['privacy:metadata:summarycountpurpose'] = 'Broj stavki u predatom radu.';
$string['privacy:metadata:tablepurpose'] = 'Čuva rad (DBLab baza podataka) predat za svaki pokušaj zadatka.';
$string['startersql'] = 'Početni upit ili ER JSON';
$string['startersql_help'] = 'Opcioni početni upit/skripta (ili er-v1 JSON za ER režim) koji se prikazuje učenicima.';
$string['submissionlabel'] = 'DBLab baza podataka';
$string['summarycount'] = '{$a} linija / entiteta';
