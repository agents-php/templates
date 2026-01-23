<?php declare(strict_types = 1);

namespace Agents\Templates\Service;

class Template
{

	/**
	 * @param array<array{input: string, output: string}> $files
	 */
	public function __construct(
		private string $name,
		private string $description,
		private string $path,
		private array $files = []
	)
	{
	}

	public function getName(): string
	{
		return $this->name;
	}

	public function getDescription(): string
	{
		return $this->description;
	}

	public function getPath(): string
	{
		return $this->path;
	}

	/**
	 * @return array<array{input: string, output: string}>
	 */
	public function getFiles(): array
	{
		return $this->files;
	}

	/**
	 * @return array{name: string, description: string, path: string, files: array<array{input: string, output: string}>}
	 */
	public function toArray(): array
	{
		return [
			'name' => $this->name,
			'description' => $this->description,
			'path' => $this->path,
			'files' => $this->files,
		];
	}

}
