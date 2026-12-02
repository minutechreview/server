<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace Tests\Core\Service;

use OC\Core\Service\CronService;
use PHPUnit\Framework\Attributes\DataProvider;
use Test\TestCase;

class CronServiceTest extends TestCase {
	private CronService $cronService;

	#[\Override]
	protected function setUp(): void {
		parent::setUp();

		$this->cronService = (new \ReflectionClass(CronService::class))->newInstanceWithoutConstructor();
	}

	public static function dataMaintenanceWindowStartOne(): array {
		return [
			'before window' => [1, 0, true],
			'first hour in window' => [1, 1, false],
			'last hour in window' => [1, 4, false],
			'after window' => [1, 5, true],
		];
	}

	#[DataProvider('dataMaintenanceWindowStartOne')]
	public function testMaintenanceWindowBoundariesForStartOne(
		int $startHour,
		int $currentHour,
		bool $expectedOnlyTimeSensitive,
	): void {
		$this->assertSame(
			$expectedOnlyTimeSensitive,
			self::invokePrivate($this->cronService, 'isOnlyTimeSensitiveForHour', [$startHour, $currentHour]),
		);
	}

	public static function dataMaintenanceWindowWrapAroundStartTwentyTwo(): array {
		return [
			'before window' => [22, 21, true],
			'first hour in window' => [22, 22, false],
			'before midnight in window' => [22, 23, false],
			'midnight in window' => [22, 0, false],
			'last hour in window' => [22, 1, false],
			'after window' => [22, 2, true],
		];
	}

	#[DataProvider('dataMaintenanceWindowWrapAroundStartTwentyTwo')]
	public function testMaintenanceWindowWrapAroundBoundariesForStartTwentyTwo(
		int $startHour,
		int $currentHour,
		bool $expectedOnlyTimeSensitive,
	): void {
		$this->assertSame(
			$expectedOnlyTimeSensitive,
			self::invokePrivate($this->cronService, 'isOnlyTimeSensitiveForHour', [$startHour, $currentHour]),
		);
	}
}
