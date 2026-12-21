<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * After installing.
 *
 * @package    block_tekoayvurenda
 * @copyright  2026 Eraorahan
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * On a site with the block under its earlier name, block_tekoayvurenda, every block on a page becomes this one,
 * where it was, and whether the block was hidden on the site and who could add it come too; the old one can then be
 * uninstalled.
 *
 * @return bool
 */
function xmldb_block_tekoayvurenda_install() {
    global $DB;
    $old = 'tekoayvurenda';
    if (!$DB->record_exists('block', ['name' => $old])) {
        return true;
    }
    $moved = $DB->count_records('block_instances', ['blockname' => $old]);
    $DB->set_field('block_instances', 'blockname', 'tekoayvurenda', ['blockname' => $old]);
    $visible = $DB->get_field('block', 'visible', ['name' => $old]);
    $DB->set_field('block', 'visible', $visible, ['name' => 'tekoayvurenda']);
    // A block's capabilities are registered after its db/install.php: they are needed now.
    update_capabilities('block_tekoayvurenda');
    $permissions = \local_tekoayvurenda\local\migration::copy_permissions('block/tekoayvurenda:', 'block/tekoayvurenda:');
    \local_tekoayvurenda\local\migration::copy_files('block_tekoayvurenda', 'block_tekoayvurenda');
    mtrace("block_tekoayvurenda: $moved blocks and $permissions permissions brought over from block_tekoayvurenda");
    return true;
}
