<?php declare(strict_types = 1);

namespace Agents\Templates\Service;

use Agents\Templates\Exception\LogicalException;

class TemplateManager
{

	private string $vendorDir;

	public function __construct(?string $vendorDir = null)
	{
		$this->vendorDir = $vendorDir ?? (string) getcwd() . '/vendor';
	}

	public function validateTemplate(string $templateName): bool
	{
		$templatePath = $this->getTemplatePath($templateName);

		return $templatePath !== null && is_dir($templatePath);
	}

	public function getTemplate(string $templateName): Template
	{
		$templatePath = $this->getTemplatePath($templateName);

		if ($templatePath === null || !is_dir($templatePath)) {
			throw new LogicalException(sprintf('Template "%s" not found. Use format: vendor/library/template', $templateName));
		}

		$configFile = $templatePath . '/template.json';

		if (!file_exists($configFile)) {
			throw new LogicalException(sprintf('Config file "template.json" not found for template "%s"', $templateName));
		}

		/** @var array{description?: string, files: array<array{input: string, output: string}>} $config */
		$config = json_decode((string) file_get_contents($configFile), true) ?? [];

		return new Template(
			$templateName,
			$config['description'] ?? sprintf('Template: %s', $templateName),
			$templatePath,
			$config['files']
		);
	}

	/**
	 * @return array<string>
	 */
	public function getConflicts(string $templateName, string $targetDir): array
	{
		$template = $this->getTemplate($templateName);
		$conflicts = [];

		foreach ($template->getFiles() as $file) {
			// Replace %cwd% with the template path to check if source exists
			$inputPath = str_replace('%cwd%', '', $file['input']);
			$sourceFile = $template->getPath() . '/' . $inputPath;

			// Only check for conflicts if the source file exists
			if (!file_exists($sourceFile)) {
				continue;
			}

			$targetFile = $targetDir . '/' . $file['output'];
			if (file_exists($targetFile)) {
				$conflicts[] = $file['output'];
			}
		}

		return $conflicts;
	}

	/**
	 * @return array<string>
	 */
	public function syncTemplate(string $templateName, string $targetDir): array
	{
		$template = $this->getTemplate($templateName);
		$syncedFiles = [];

		foreach ($template->getFiles() as $file) {
			// Replace %cwd%
			$sourceFile = str_replace('%cwd%', $template->getPath(), $file['input']);
			$targetFile = $targetDir . '/' . $file['output'];

			if (!file_exists($sourceFile)) {
				throw new LogicalException(sprintf('Source file "%s" not found for template "%s"', $sourceFile, $templateName));
			}

			$targetFileDir = dirname($targetFile);
			if (!is_dir($targetFileDir)) {
				mkdir($targetFileDir, 0755, true);
			}

			if (copy($sourceFile, $targetFile)) {
				$syncedFiles[] = $file['output'];
			}
		}

		return $syncedFiles;
	}

	/**
	 * Parse template name in format: vendor/library/template
	 * Returns path: {vendorDir}/{vendor}/{library}/templates/{template}
	 */
	private function getTemplatePath(string $templateName): ?string
	{
		$parts = explode('/', $templateName);

		if (count($parts) !== 3) {
			return null;
		}

		[$vendor, $library, $template] = $parts;

		return $this->vendorDir . '/' . $vendor . '/' . $library . '/templates/' . $template;
	}

}
