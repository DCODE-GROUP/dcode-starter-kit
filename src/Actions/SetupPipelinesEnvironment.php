<?php

declare(strict_types=1);

namespace DcodeStarterKit\DcodeStarterKit\Actions;

use Illuminate\Support\Str;
use RuntimeException;

class SetupPipelinesEnvironment
{
    public const string STEP = 'pipelines environment setup';

    private const string FILE = '.env.pipelines';

    private const string DEFAULT_APP_NAME = 'Laravel';

    /** @param callable(string): void $output */
    public function setup(string $workingDirectory, callable $output): bool
    {
        try {
            $target = $workingDirectory.'/'.self::FILE;

            if (is_file($target)) {
                $output(self::FILE." already exists and was left unchanged.\n");

                return true;
            }

            $name = $this->applicationName($workingDirectory);
            $slug = Str::slug($name);

            if ($slug === '') {
                throw new RuntimeException('Unable to derive an application slug for '.self::FILE.'. Set APP_NAME in .env or .env.example, then rerun.');
            }

            $this->write($target, $this->render($name, $slug));
            $output(self::FILE." created for {$name}.\n");

            return true;
        } catch (RuntimeException $exception) {
            $output($exception->getMessage()."\n");

            return false;
        }
    }

    private function render(string $name, string $slug): string
    {
        $source = dirname(__DIR__, 2).'/resources/pipelines/'.self::FILE;
        $template = is_file($source) ? file_get_contents($source) : false;

        if (! is_string($template)) {
            throw new RuntimeException('The starter '.self::FILE.' template is missing.');
        }

        return str_replace(
            ['{{APP_NAME}}', '{{APP_KEY}}', '{{APP_URL}}', '{{MAIL_FROM_ADDRESS}}'],
            [
                addcslashes($name, '"\\$'),
                'base64:'.base64_encode(random_bytes(32)),
                "https://{$slug}.test",
                "hello@{$slug}.test",
            ],
            $template,
        );
    }

    private function applicationName(string $workingDirectory): string
    {
        foreach (['.env', '.env.example'] as $file) {
            $name = $this->readEnvironmentValue($workingDirectory.'/'.$file, 'APP_NAME');

            if ($name !== null && $name !== '' && $name !== self::DEFAULT_APP_NAME) {
                return $name;
            }
        }

        return Str::headline(basename($workingDirectory));
    }

    private function readEnvironmentValue(string $path, string $key): ?string
    {
        $contents = is_file($path) ? file_get_contents($path) : false;

        if (! is_string($contents) || preg_match('/^'.preg_quote($key, '/').'=(.*)$/m', $contents, $matches) !== 1) {
            return null;
        }

        return trim(trim($matches[1]), "\"'");
    }

    private function write(string $path, string $contents): void
    {
        if (file_put_contents($path, $contents) === false) {
            throw new RuntimeException('Unable to create '.self::FILE.'.');
        }
    }
}
