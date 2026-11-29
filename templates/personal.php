<?php

/*
 * SPDX-FileCopyrightText: 2026 [ernolf] Raphael Gradenwitz <raphael.gradenwitz@googlemail.com>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

script('twofactor_oath', 'twofactor_oath-settings');
style('twofactor_oath', 'twofactor_oath-settings');
?>

<div id="twofactor-oath-settings"<?php if ($_['hideBackupCodes'] ?? false) {
	p(' data-hide-backup-codes');
} ?>></div>
