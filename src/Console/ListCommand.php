<?php declare(strict_types = 1);

namespace Agents\Templates\Console;

use Composer\Command\BaseCommand;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;

final class ListCommand extends BaseCommand
{

	protected function configure(): void
	{
		$this->setName('agents:templates:list');
		$this->setDescription('List available AgentsPHP templates');
		$this->addOption(
			'vendor-dir',
			null,
			InputOption::VALUE_REQUIRED,
			'Vendor directory path',
			getcwd() . '/vendor'
		);
	}

	protected function execute(InputInterface $input, OutputInterface $output): int
	{
		/** @var string $vendorDir */
		$vendorDir = $input->getOption('vendor-dir');

		$output->writeln('<info>[agents/templates] Available templates:</info>');

		$templates = $this->findTemplates($vendorDir);

		if ($templates === []) {
			$output->writeln('<comment>  No templates found.</comment>');

			return self::SUCCESS;
		}

		foreach ($templates as $template) {
			$output->writeln(sprintf('  <info>•</info> %s', $template));
		}

		return self::SUCCESS;
	}

	/**
	 * @return array<string>
	 */
	private function findTemplates(string $vendorDir): array
	{
		$templates = [];

		if (!is_dir($vendorDir)) {
			return $templates;
		}

		// Scan vendor/{vendor}/{package}/templates/
		$globResult = glob($vendorDir . '/*/*/templates/*', GLOB_ONLYDIR);
		foreach ($globResult !== false ? $globResult : [] as $templateDir) {
			$parts = explode('/', $templateDir);
			$template = array_pop($parts);
			$package = array_pop($parts);
			array_pop($parts); // templates
			$vendor = array_pop($parts);

			$configFile = $templateDir . '/template.json';
			if (file_exists($configFile)) {
				$templates[] = sprintf('%s/%s/%s', $vendor, $package, $template);
			}
		}

		return $templates;
	}

}
