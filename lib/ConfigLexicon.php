<?php

declare(strict_types=1);

/*
 * SPDX-FileCopyrightText: 2026 [ernolf] Raphael Gradenwitz <raphael.gradenwitz@googlemail.com>
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\TwoFactorOath;

use OCP\Config\Lexicon\Entry;
use OCP\Config\Lexicon\ILexicon;
use OCP\Config\Lexicon\Strictness;
use OCP\Config\ValueType;
use Override;

/**
 * Declares the app-config keys with their type and default, so the server
 * checks every read and write against them and occ can describe them.
 * Every key stays non-lazy, as stored so far: the backup-code rule and the
 * group lists are read on every login.
 */
final class ConfigLexicon implements ILexicon {
	#[Override]
	public function getStrictness(): Strictness {
		return Strictness::NOTICE;
	}

	#[Override]
	public function getAppConfigs(): array {
		return [
			new Entry(Constants::CONFIG_SECRET_LENGTH, ValueType::INT, Constants::SECRET_BYTES_DEFAULT, 'length in bytes of a newly generated secret'),
			new Entry(Constants::CONFIG_MANAGED_GROUPS, ValueType::ARRAY, [], 'ids of the groups whose members the administrator manages'),
			new Entry(Constants::CONFIG_EXCLUDED_GROUPS, ValueType::ARRAY, [], 'ids of the groups whose members are not managed, used while managed_groups is empty'),
			new Entry(Constants::CONFIG_BLOCK_BACKUP_CODES, ValueType::BOOL, false, 'keep managed users from using backup codes'),
		];
	}

	#[Override]
	public function getUserConfigs(): array {
		return [];
	}
}
