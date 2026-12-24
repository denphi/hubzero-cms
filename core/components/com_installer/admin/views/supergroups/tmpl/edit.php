<?php
/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2026 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

// No direct access
defined('_HZEXEC_') or die();

$isNew = $this->row->isNew();
$canDo = Components\Installer\Admin\Helpers\Installer::getActions();

Toolbar::title(Lang::txt('COM_INSTALLER_SUPERGROUPS_HEADER') . ': ' . Lang::txt($isNew ? 'JACTION_CREATE' : 'JACTION_EDIT'), 'supergroups');
if ($canDo->get($isNew ? 'core.create' : 'core.edit'))
{
	Toolbar::apply();
	Toolbar::save();
	Toolbar::spacer();
}
Toolbar::cancel();
Toolbar::spacer();
Toolbar::help('supergroups');

Html::behavior('formvalidation');
Html::behavior('keepalive');

$this->js('supergroups');

$group = $isNew ? null : $this->row->supergroup();
?>

<form action="<?php echo Route::url('index.php?option=' . $this->option . '&controller=' . $this->controller); ?>" method="post" name="adminForm" id="item-form" class="editform form-validate" data-invalid-msg="<?php echo $this->escape(Lang::txt('JGLOBAL_VALIDATION_FORM_FAILED')); ?>">
	<fieldset class="adminform">
		<legend><span><?php echo Lang::txt('JDETAILS'); ?></span></legend>

		<div class="input-wrap" data-hint="<?php echo $this->escape(Lang::txt('COM_INSTALLER_SUPERGROUPS_FIELD_GROUP_HINT')); ?>">
			<label for="field-gidNumber"><?php echo Lang::txt('COM_INSTALLER_SUPERGROUPS_FIELD_GROUP'); ?>: <span class="required"><?php echo Lang::txt('JOPTION_REQUIRED'); ?></span></label><br />
			<?php if ($isNew) : ?>
				<select name="fields[gidNumber]" id="field-gidNumber" class="required">
					<option value=""><?php echo Lang::txt('COM_INSTALLER_SUPERGROUPS_FIELD_GROUP_SELECT'); ?></option>
					<?php foreach ($this->groups as $option) : ?>
						<option value="<?php echo (int) $option->gidNumber; ?>"<?php if ($option->gidNumber == $this->row->get('gidNumber')) { echo ' selected="selected"'; } ?>><?php echo $this->escape($option->description . ' (' . $option->cn . ')'); ?></option>
					<?php endforeach; ?>
				</select>
				<span class="hint"><?php echo Lang::txt('COM_INSTALLER_SUPERGROUPS_FIELD_GROUP_HINT'); ?></span>
			<?php else : ?>
				<input type="text" id="field-gidNumber" disabled="disabled" value="<?php echo $this->escape($group ? $group->get('description') . ' (' . $group->get('cn') . ')' : Lang::txt('COM_INSTALLER_SUPERGROUPS_GROUP_GONE', $this->row->get('gidNumber'))); ?>" />
				<span class="hint"><?php echo $this->escape($this->row->path()); ?></span>
			<?php endif; ?>
		</div>

		<div class="input-wrap" data-hint="<?php echo $this->escape(Lang::txt('COM_INSTALLER_SUPERGROUPS_FIELD_URL_HINT')); ?>">
			<label for="field-url"><?php echo Lang::txt('COM_INSTALLER_SUPERGROUPS_FIELD_URL'); ?>: <span class="required"><?php echo Lang::txt('JOPTION_REQUIRED'); ?></span></label><br />
			<input type="text" name="fields[url]" id="field-url" class="required" maxlength="255" placeholder="https://gitlab.example.org/hub/sg_mygroup.git" value="<?php echo $this->escape($this->row->get('url')); ?>" />
			<span class="hint"><?php echo Lang::txt('COM_INSTALLER_SUPERGROUPS_FIELD_URL_HINT'); ?></span>
		</div>

		<div class="input-wrap" data-hint="<?php echo $this->escape(Lang::txt('COM_INSTALLER_SUPERGROUPS_FIELD_BRANCH_HINT')); ?>">
			<label for="field-git_branch"><?php echo Lang::txt('COM_INSTALLER_SUPERGROUPS_FIELD_BRANCH'); ?>:</label><br />
			<input type="text" name="fields[git_branch]" id="field-git_branch" maxlength="255" value="<?php echo $this->escape($this->row->get('git_branch')); ?>" />
			<span class="hint"><?php echo Lang::txt('COM_INSTALLER_SUPERGROUPS_FIELD_BRANCH_HINT'); ?></span>
		</div>

		<div class="input-wrap" data-hint="<?php echo $this->escape(Lang::txt('COM_INSTALLER_SUPERGROUPS_FIELD_TOKEN_HINT')); ?>">
			<label for="field-apikey"><?php echo Lang::txt('COM_INSTALLER_SUPERGROUPS_FIELD_TOKEN'); ?>:</label><br />
			<input type="password" name="fields[apikey]" id="field-apikey" maxlength="255" autocomplete="new-password" value="" />
			<span class="hint"><?php echo Lang::txt('COM_INSTALLER_SUPERGROUPS_FIELD_TOKEN_HINT'); ?></span>
		</div>

		<?php if (!$isNew && $this->row->get('apikey')) : ?>
			<div class="input-wrap">
				<input type="checkbox" name="fields[clear_apikey]" id="field-clear_apikey" value="1"<?php if ($this->clearToken) { echo ' checked="checked"'; } ?> />
				<label for="field-clear_apikey"><?php echo Lang::txt('COM_INSTALLER_SUPERGROUPS_FIELD_TOKEN_CLEAR'); ?></label>
			</div>
		<?php endif; ?>
	</fieldset>

	<input type="hidden" name="fields[id]" value="<?php echo (int) $this->row->get('id'); ?>" />
	<input type="hidden" name="option" value="<?php echo $this->option; ?>" />
	<input type="hidden" name="controller" value="<?php echo $this->controller; ?>" />
	<input type="hidden" name="task" value="save" />

	<?php echo Html::input('token'); ?>
</form>
