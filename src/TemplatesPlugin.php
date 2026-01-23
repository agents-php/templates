<?php declare(strict_types = 1);

namespace Agents\Templates;

use Agents\Templates\Composer\CommandProvider;
use Composer\Composer;
use Composer\IO\IOInterface;
use Composer\Plugin\Capability\CommandProvider as ComposerCommandProvider;
use Composer\Plugin\Capable;
use Composer\Plugin\PluginInterface;

final class TemplatesPlugin implements PluginInterface, Capable
{

	public function activate(Composer $composer, IOInterface $io): void
	{
		// Plugin activation is handled by Composer automatically
	}

	public function deactivate(Composer $composer, IOInterface $io): void
	{
		// No cleanup needed on deactivation
	}

	public function uninstall(Composer $composer, IOInterface $io): void
	{
		// No cleanup needed on uninstall
	}

	/**
	 * @return array<class-string, class-string>
	 */
	public function getCapabilities(): array
	{
		return [
			ComposerCommandProvider::class => CommandProvider::class,
		];
	}

}
