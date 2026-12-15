<?php

declare(strict_types=1);

use DcodeStarterKit\DcodeStarterKit\Actions\SetupHorizon;

const HORIZON_PROVIDER_STUB = <<<'PHP'
<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Laravel\Horizon\Horizon;
use Laravel\Horizon\HorizonApplicationServiceProvider;

class HorizonServiceProvider extends HorizonApplicationServiceProvider
{
    public function boot(): void
    {
        parent::boot();
    }

    /**
     * Register the Horizon gate.
     */
    protected function gate(): void
    {
        Gate::define('viewHorizon', function ($user) {
            return in_array($user->email, [
                //
            ]);
        });
    }
}

PHP;

function horizonFixture(): string
{
    $directory = sys_get_temp_dir().'/dcode-horizon-'.bin2hex(random_bytes(5));
    mkdir($directory.'/bootstrap', 0755, true);
    mkdir($directory.'/config', 0755, true);
    file_put_contents($directory.'/bootstrap/providers.php', "<?php\n\nreturn [];\n");

    return $directory;
}

function horizonInstallRunner(): Closure
{
    return function (array $arguments, string $workingDirectory): bool {
        if ($arguments === ['php', 'artisan', 'horizon:install']) {
            mkdir($workingDirectory.'/app/Providers', 0755, true);
            file_put_contents($workingDirectory.'/app/Providers/HorizonServiceProvider.php', HORIZON_PROVIDER_STUB);
            file_put_contents($workingDirectory.'/config/horizon.php', "<?php return [];\n");
        }

        return true;
    };
}

afterEach(function () {
    if (isset($this->horizonDirectory) && is_dir($this->horizonDirectory)) {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($this->horizonDirectory, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );

        foreach ($iterator as $file) {
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }

        rmdir($this->horizonDirectory);
    }
});

it('installs Horizon and gates the dashboard behind the starter kit permission', function () {
    $this->horizonDirectory = horizonFixture();

    expect((new SetupHorizon(horizonInstallRunner()))->setup($this->horizonDirectory, static function (): void {}))->toBeTrue();

    $provider = (string) file_get_contents($this->horizonDirectory.'/app/Providers/HorizonServiceProvider.php');

    expect($provider)
        ->toContain('use App\Models\User;')
        ->toContain('use App\Support\DcodeStarterKitPermissions;')
        ->toContain("Gate::define('viewHorizon', function (?User \$user = null): bool {")
        ->toContain('return $user?->can(DcodeStarterKitPermissions::HORIZON_VIEW) ?? false;')
        ->not->toContain('in_array($user->email')
        ->and(file_get_contents($this->horizonDirectory.'/bootstrap/providers.php'))->toContain('HorizonServiceProvider::class');
});

it('is safe to rerun once Horizon is configured', function () {
    $this->horizonDirectory = horizonFixture();
    $calls = 0;
    $runner = function (array $arguments, string $workingDirectory) use (&$calls): bool {
        $calls++;

        return horizonInstallRunner()($arguments, $workingDirectory);
    };
    $action = new SetupHorizon($runner);

    expect($action->setup($this->horizonDirectory, static function (): void {}))->toBeTrue()
        ->and($action->setup($this->horizonDirectory, static function (): void {}))->toBeTrue()
        ->and($calls)->toBe(1)
        ->and(substr_count((string) file_get_contents($this->horizonDirectory.'/app/Providers/HorizonServiceProvider.php'), 'use App\Models\User;'))->toBe(1)
        ->and(substr_count((string) file_get_contents($this->horizonDirectory.'/bootstrap/providers.php'), 'HorizonServiceProvider::class'))->toBe(1);
});

it('fails when the Horizon install command fails', function () {
    $this->horizonDirectory = horizonFixture();

    expect((new SetupHorizon(fn (): bool => false))->setup($this->horizonDirectory, static function (): void {}))->toBeFalse();
});

it('refuses to guess when the published gate cannot be found', function () {
    $this->horizonDirectory = horizonFixture();
    mkdir($this->horizonDirectory.'/app/Providers', 0755, true);
    file_put_contents($this->horizonDirectory.'/app/Providers/HorizonServiceProvider.php', "<?php\n\nclass HorizonServiceProvider {}\n");
    file_put_contents($this->horizonDirectory.'/config/horizon.php', "<?php return [];\n");

    expect((new SetupHorizon(fn (): bool => true))->setup($this->horizonDirectory, static function (): void {}))->toBeFalse();
});
