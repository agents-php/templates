# AGENTS.md

This file provides guidance to AI agents when working with code in this repository.

## Project Overview

This is `agents/templates` - a Composer plugin that enables template distribution and syncing for PHP projects. It allows packages to distribute AI assistant configuration files (Claude, Cursor IDE rules), code scaffolding templates, and project boilerplate that can be automatically synced into any project.

**Key features:**
- Template syncing via `composer templates --template vendor/package/template`
- Automatic syncing on `composer update` via post-update hooks
- Conflict detection to prevent overwriting existing files
- Custom target directory support
- `%cwd%` placeholder for template-relative paths

## Requirements

- **PHP**: >=8.2
- **Architecture**: Composer plugin with PSR-4 autoloading

## Development

```bash
# Install dependencies
make install

# Run all quality checks (phpstan + code style)
make qa

# Run code style checks
make cs

# Fix code style issues automatically
make csf

# Run static analysis (PHPStan level 9)
make phpstan

# Run test suite
make tests

# Generate code coverage
make coverage
```

## Codestyle

- **Import classes**: Always use `use` statements at the top of the file instead of fully qualified class names (e.g., `use SplFileInfo;` instead of `\SplFileInfo`)
