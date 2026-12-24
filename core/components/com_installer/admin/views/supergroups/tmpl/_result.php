<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2026 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

// No direct access
defined('_HZEXEC_') or die();
?>
<p><?php
echo Lang::txt(
	'COM_INSTALLER_SUPERGROUPS_STATE_' . strtoupper($this->result['state']),
	$this->escape($this->result['branch']),
	substr($this->result['commit'], 0, 10)
);
?></p>

<?php if ($this->result['replaced']) : ?>
	<p><?php echo Lang::txt('COM_INSTALLER_SUPERGROUPS_REPLACED'); ?></p>
	<pre><?php echo $this->escape(implode("\n", $this->result['replaced'])); ?></pre>
<?php endif; ?>
