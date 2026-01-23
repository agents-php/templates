<?php declare(strict_types = 1);

namespace Agents\Templates\Console;

use Composer\Command\BaseCommand;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;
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

		// Scan for template.json files at any depth under vendor packages
		$iterator = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator($vendorDir, FilesystemIterator::SKIP_DOTS),
			RecursiveIteratorIterator::LEAVES_ONLY
		);

		foreach ($iterator as $file) {
			/** @var SplFileInfo $file */
			if ($file->getFilename() !== 'template.json') {
				continue;
			}

			$templateDir = dirname($file->getPathname());
			$relativePath = substr($templateDir, strlen($vendorDir) + 1);

			// Ensure we have at least vendor/package structure
			if (substr_count($relativePath, '/') >= 1) {
				$templates[] = $relativePath;
			}
		}

		sort($templates);

		return $templates;
	}

}
