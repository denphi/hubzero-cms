<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2026 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

use Hubzero\Content\Migration\Base;

// No direct access
defined('_HZEXEC_') or die();

/**
 * Migration script for adding the table of super group repositories
 **/
class Migration20261223000000ComInstaller extends Base
{
	/**
	 * Up
	 **/
	public function up()
	{
		if (!$this->db->tableExists('#__installer_supergroups'))
		{
			$query = "CREATE TABLE `#__installer_supergroups` (
				`id` int(11) unsigned NOT NULL AUTO_INCREMENT,
				`gidNumber` int(11) unsigned NOT NULL,
				`url` varchar(255) NOT NULL DEFAULT '',
				`apikey` varchar(255) DEFAULT NULL,
				`git_branch` varchar(255) DEFAULT NULL,
				`installed_version` varchar(64) DEFAULT NULL,
				`created` datetime DEFAULT NULL,
				`created_by` int(11) unsigned NOT NULL DEFAULT '0',
				`modified` datetime DEFAULT NULL,
				`modified_by` int(11) unsigned NOT NULL DEFAULT '0',
				PRIMARY KEY (`id`),
				UNIQUE KEY `uidx_gidNumber` (`gidNumber`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8;";

			$this->db->setQuery($query);
			$this->db->query();
		}
	}

	/**
	 * Down
	 **/
	public function down()
	{
		if ($this->db->tableExists('#__installer_supergroups'))
		{
			$this->db->setQuery("DROP TABLE IF EXISTS `#__installer_supergroups`;");
			$this->db->query();
		}
	}
}
