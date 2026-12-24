<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2026 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

// No direct access
defined('_HZEXEC_') or die();
?>
<?php if ($this->failed) : ?>
	<table class="adminlist failed">
		<thead>
			<tr>
				<th scope="col"><?php echo Lang::txt($this->heading); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($this->failed as $item) : ?>
				<tr>
					<td class="merge-fail">
						<strong><?php echo $this->escape($item['title']); ?></strong>
						<pre><?php echo $this->escape(implode("\n", $item['errors'])); ?></pre>
						<?php
						if ($item['result'])
						{
							// The code is in, and what failed came after that
							$this->view('_result')->set('result', $item['result'])->display();
						}
						?>
					</td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
<?php endif; ?>
