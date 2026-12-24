/**
 * @package    hubzero-cms
 * @copyright  Copyright (c) 2005-2026 The Regents of the University of California.
 * @license    http://opensource.org/licenses/MIT MIT
 */

Hubzero.submitbutton = function(task) {
	var frm = document.getElementById('item-form');

	if (!frm) {
		return;
	}

	if (task == 'cancel' || document.formvalidator.isValid(frm)) {
		Hubzero.submitform(task, frm);
	} else {
		alert(frm.getAttribute('data-invalid-msg'));
	}
};
