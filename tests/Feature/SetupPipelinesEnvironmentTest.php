<?php

declare(strict_types=1);

use DcodeStarterKit\DcodeStarterKit\Actions\SetupPipelinesEnvironment;

function pipelinesFixture(string $name = 'brexa-job-hub'): string
{
    $directory = sys_get_temp_dir().'/dcode-pipelines-'.bin2hex(random_bytes(5)).'/'.$name;
    mkdir($directory, 0755, true);

    return $directory;
}

afterEach(function (): void {
    if (isset($this->pipelinesDirectory) && is_dir($this->pipelinesDirectory)) {
        $root = dirname($this->pipelinesDirectory);
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );

        foreach ($iterator as $file) {
            $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
        }

        rmdir($root);
    }
});

it('derives the app name, url, and mail address from APP_NAME in .env', function (): void {
    $this->pipelinesDirectory = pipelinesFixture('something-else');
    file_put_contents($this->pipelinesDirectory.'/.env', "APP_NAME=\"Brexa Job Hub\"\n");

    expect(app(SetupPipelinesEnvironment::class)->setup($this->pipelinesDirectory, static function (): void {}))->toBeTrue();

    $env = (string) file_get_contents($this->pipelinesDirectory.'/.env.pipelines');

    expect($env)
        ->toContain('APP_NAME="Brexa Job Hub"')
        ->toContain('APP_ENV=testing')
        ->toContain('APP_URL=https://brexa-job-hub.test')
        ->toContain('MAIL_FROM_ADDRESS="hello@brexa-job-hub.test"')
        ->toContain('MAIL_FROM_NAME="${APP_NAME}"')
        ->toContain('VITE_APP_NAME="${APP_NAME}"')
        ->toContain('MAIL_MAILER=array')
        ->not->toContain('{{')
        ->and(preg_match('/^APP_KEY=base64:[A-Za-z0-9+\/]{43}=$/m', $env))->toBe(1);
});

it('falls back to the directory name when APP_NAME is the Laravel default', function (): void {
    $this->pipelinesDirectory = pipelinesFixture('brexa-job-hub');
    file_put_contents($this->pipelinesDirectory.'/.env.example', "APP_NAME=Laravel\n");

    expect(app(SetupPipelinesEnvironment::class)->setup($this->pipelinesDirectory, static function (): void {}))->toBeTrue()
        ->and(file_get_contents($this->pipelinesDirectory.'/.env.pipelines'))
        ->toContain('APP_NAME="Brexa Job Hub"')
        ->toContain('APP_URL=https://brexa-job-hub.test');
});

it('never overwrites an existing .env.pipelines', function (): void {
    $this->pipelinesDirectory = pipelinesFixture();
    file_put_contents($this->pipelinesDirectory.'/.env.pipelines', 'custom');

    expect(app(SetupPipelinesEnvironment::class)->setup($this->pipelinesDirectory, static function (): void {}))->toBeTrue()
        ->and(file_get_contents($this->pipelinesDirectory.'/.env.pipelines'))->toBe('custom');
});
