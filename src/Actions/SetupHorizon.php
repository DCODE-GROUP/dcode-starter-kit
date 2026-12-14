<?php

declare(strict_types=1);

namespace DcodeStarterKit\DcodeStarterKit\Actions;

use Closure;
use RuntimeException;
use Symfony\Component\Process\Process;

class SetupHorizon
{
    public const string STEP = 'horizon setup';

    private const string PROVIDER_PATH = 'app/Providers/HorizonServiceProvider.php';

    private const string GATE_PERMISSION = 'DcodeStarterKitPermissions::HORIZON_VIEW';

    private const string GATE_METHOD = <<<'PHP'
    protected function gate(): void
    {
        Gate::define('viewHorizon', function (?User $user = null): bool {
            return $user?->can(DcodeStarterKitPermissions::HORIZON_VIEW) ?? false;
        });
    }
PHP;

    /** @var Closure(array<int, string>, string, callable(string): void): bool */
    private Closure $processRunner;

    public function __construct(?Closure $processRunner = null)
    {
        $this->processRunner = $processRunner ?? $this->runArtisanProcess(...);
    }

    /** @param callable(string): void $output */
    public function setup(string $workingDirectory, callable $output): bool
    {
        try {
            $this->installHorizon($workingDirectory, $output);
            $this->registerProvider($workingDirectory);
            $this->configureGate($workingDirectory);

            $output("Horizon configured.\n");

            return true;
        } catch (RuntimeException $exception) {
            $output($exception->getMessage()."\n");

            return false;
        }
    }

    /** @param callable(string): void $output */
    private function installHorizon(string $workingDirectory, callable $output): void
    {
        $provider = $workingDirectory.'/'.self::PROVIDER_PATH;

        if (is_file($provider) && is_file($workingDirectory.'/config/horizon.php')) {
            return;
        }

        if (! ($this->processRunner)(['php', 'artisan', 'horizon:install'], $workingDirectory, $output)) {
            throw new RuntimeException('Unable to install Laravel Horizon.');
        }

        if (! is_file($provider)) {
            throw new RuntimeException('The Laravel Horizon install command completed without creating '.self::PROVIDER_PATH.'.');
        }
    }

    private function registerProvider(string $workingDirectory): void
    {
        $path = $workingDirectory.'/bootstrap/providers.php';

        if (! is_file($path)) {
            return;
        }

        $contents = $this->read($path, 'bootstrap/providers.php');

        if (str_contains($contents, 'HorizonServiceProvider::class')) {
            return;
        }

        $contents = preg_replace('/(return\s+\[)/', "$1\n    App\\Providers\\HorizonServiceProvider::class,", $contents, 1, $count);

        if ($count !== 1 || ! is_string($contents) || file_put_contents($path, $contents) === false) {
            throw new RuntimeException('Unable to register HorizonServiceProvider safely in bootstrap/providers.php.');
        }
    }

    private function configureGate(string $workingDirectory): void
    {
        $path = $workingDirectory.'/'.self::PROVIDER_PATH;
        $contents = $this->read($path, self::PROVIDER_PATH);

        if (str_contains($contents, self::GATE_PERMISSION)) {
            return;
        }

        $contents = preg_replace_callback(
            '/^    protected function gate\(\)(?:\s*:\s*void)?\s*\{.*?^    \}$/ms',
            static fn (): string => self::GATE_METHOD,
            $contents,
            1,
            $count,
        );

        if ($count !== 1 || ! is_string($contents)) {
            throw new RuntimeException('Unable to update the gate in '.self::PROVIDER_PATH.' safely. Review it and gate Horizon with DcodeStarterKitPermissions::HORIZON_VIEW manually.');
        }

        $contents = $this->addImports($contents, [
            'App\\Models\\User',
            'App\\Support\\DcodeStarterKitPermissions',
        ]);

        if (file_put_contents($path, $contents) === false) {
            throw new RuntimeException('Unable to update '.self::PROVIDER_PATH.'.');
        }
    }

    /** @param array<int, string> $imports */
    private function addImports(string $contents, array $imports): string
    {
        $statements = '';

        foreach ($imports as $import) {
            if (! str_contains($contents, "use {$import};")) {
                $statements .= "use {$import};\n";
            }
        }

        if ($statements === '') {
            return $contents;
        }

        if (preg_match('/^use /m', $contents) === 1) {
            return preg_replace('/^use /m', $statements.'use ', $contents, 1) ?? $contents;
        }

        return preg_replace('/^(namespace [^;]+;\n)/m', "$1\n{$statements}", $contents, 1) ?? $contents;
    }

    private function read(string $path, string $relative): string
    {
        if (! is_file($path)) {
            throw new RuntimeException("{$relative} was not found; Horizon could not be configured safely.");
        }

        $contents = file_get_contents($path);

        if (! is_string($contents)) {
            throw new RuntimeException("Unable to read {$relative}.");
        }

        return $contents;
    }

    /** @param array<int, string> $arguments @param callable(string): void $output */
    private function runArtisanProcess(array $arguments, string $workingDirectory, callable $output): bool
    {
        $process = new Process($arguments, $workingDirectory);
        $process->setTimeout(null);
        $process->run(static function (string $type, string $buffer) use ($output): void {
            $output($buffer);
        });

        return $process->isSuccessful();
    }
}
