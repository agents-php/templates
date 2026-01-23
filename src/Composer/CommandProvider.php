<?php declare(strict_types = 1);

namespace Agents\Templates\Composer;

use Agents\Templates\Console\ListCommand;
use Agents\Templates\Console\SyncCommand;
use Composer\Command\BaseCommand;
use Composer\Plugin\Capability\CommandProvider as ComposerCommandProvider;

final class CommandProvider implements ComposerCommandProvider
{

	/**
	 * @return array<BaseCommand>
	 */
	public function getCommands(): array
	{
		return [
			new ListCommand(),
			new SyncCommand(),
		];
	}

}
