<?php declare(strict_types = 1);

namespace Agents\Templates\Console;

use Agents\Templates\Service\TemplateManager;
use Composer\Command\BaseCommand;
use Symfony\Component\Console\Helper\QuestionHelper;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Question\ConfirmationQuestion;

final class SyncCommand extends BaseCommand
{

	private TemplateManager $templateManager;

	public function __construct()
	{
		parent::__construct();

		$this->templateManager = new TemplateManager();
	}

	protected function configure(): void
	{
		$this->setName('agents:templates:sync');
		$this->setAliases(['agents:templates']);
		$this->setDescription('Sync AgentsPHP templates to your project');
		$this
			->addOption(
				'template',
				't',
				InputOption::VALUE_REQUIRED,
				'Template name to sync (e.g., vendor/path/to/template)'
			)
			->addOption(
				'override',
				'o',
				InputOption::VALUE_NONE,
				'Override existing files without confirmation'
			)
			->addOption(
				'target',
				null,
				InputOption::VALUE_REQUIRED,
				'Target directory for syncing files',
				getcwd()
			);
	}

	protected function execute(InputInterface $input, OutputInterface $output): int
	{
		/** @var string|null $templateName */
		$templateName = $input->getOption('template');
		$override = $input->getOption('override');
		/** @var string $targetDir */
		$targetDir = $input->getOption('target');

		if ($templateName === null || $templateName === '') {
			$output->writeln('<error>[agents/templates] Template name is required. Use format: vendor/path/to/template</error>');

			return self::FAILURE;
		}

		$output->writeln(sprintf('<info>[agents/templates] Syncing template "%s" to %s...</info>', $templateName, $targetDir));

		if (!$this->templateManager->validateTemplate($templateName)) {
			$output->writeln(sprintf('<error>[agents/templates] Template "%s" not found! Use format: vendor/path/to/template</error>', $templateName));

			return self::FAILURE;
		}

		$conflicts = $this->templateManager->getConflicts($templateName, $targetDir);

		if ($conflicts !== [] && $override !== true) {
			$output->writeln('<comment>[agents/templates] The following files already exist:</comment>');
			foreach ($conflicts as $file) {
				$output->writeln(sprintf('  - %s', $file));
			}

			$helper = new QuestionHelper();
			$question = new ConfirmationQuestion(
				'<question>Do you want to override these files? (yes/no) [no]:</question> ',
				false
			);

			if ($helper->ask($input, $output, $question) !== true) {
				$output->writeln('<comment>[agents/templates] Sync cancelled.</comment>');

				return self::SUCCESS;
			}
		}

		try {
			$syncedFiles = $this->templateManager->syncTemplate($templateName, $targetDir);

			$output->writeln('<info>[agents/templates] Template synced successfully!</info>');
			$output->writeln(sprintf('<comment>[agents/templates] Synced %d files:</comment>', count($syncedFiles)));

			foreach ($syncedFiles as $file) {
				$output->writeln(sprintf('  <info>✓</info> %s', $file));
			}

			return self::SUCCESS;
		} catch (\Throwable $e) {
			$output->writeln(sprintf('<error>[agents/templates] Error syncing template: %s</error>', $e->getMessage()));

			return self::FAILURE;
		}
	}

}
