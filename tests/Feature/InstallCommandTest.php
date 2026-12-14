<?php

declare(strict_types=1);

use DcodeStarterKit\DcodeStarterKit\Actions\InstallDcodeStarterKitDependencies;
use DcodeStarterKit\DcodeStarterKit\Actions\InstallDcodeStarterKitFrontend;
use DcodeStarterKit\DcodeStarterKit\Actions\PublishActivityLogMigrations;
use DcodeStarterKit\DcodeStarterKit\Actions\PublishAttachmentMigrations;
use DcodeStarterKit\DcodeStarterKit\Actions\RunDcodeStarterKitDatabaseSetup;
use DcodeStarterKit\DcodeStarterKit\Actions\RunPint;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupActivityLog;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupApplicationDefaults;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupArchitectureTests;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupAttachments;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupAuditLogging;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupAws;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupBugsnag;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupComposerHooks;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupDefaultUsersMigration;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupFortifySanctum;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupGithub;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupHealth;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupHorizon;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupLoginLink;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupMacroServiceProvider;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupPhpstanConfig;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupPipelinesEnvironment;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupSlack;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupSpatiePermission;
use DcodeStarterKit\DcodeStarterKit\Actions\SetupUserManagement;

beforeEach(function () {
    $composerHooks = Mockery::mock(SetupComposerHooks::class);
    $composerHooks->allows('setup')->andReturn(true);
    app()->instance(SetupComposerHooks::class, $composerHooks);

    $architectureTests = Mockery::mock(SetupArchitectureTests::class);
    $architectureTests->allows('setup')->andReturn(true);
    app()->instance(SetupArchitectureTests::class, $architectureTests);

    $phpstanConfig = Mockery::mock(SetupPhpstanConfig::class);
    $phpstanConfig->allows('setup')->andReturn(true);
    app()->instance(SetupPhpstanConfig::class, $phpstanConfig);

    $permissionSetup = Mockery::mock(SetupSpatiePermission::class);
    $permissionSetup->allows('setup')->andReturn(true);
    app()->instance(SetupSpatiePermission::class, $permissionSetup);

    $frontend = Mockery::mock(InstallDcodeStarterKitFrontend::class);
    $frontend->allows('install')->andReturn(true);
    app()->instance(InstallDcodeStarterKitFrontend::class, $frontend);

    $macroServiceProvider = Mockery::mock(SetupMacroServiceProvider::class);
    $macroServiceProvider->allows('setup')->andReturn(true);
    app()->instance(SetupMacroServiceProvider::class, $macroServiceProvider);

    $usersMigration = Mockery::mock(SetupDefaultUsersMigration::class);
    $usersMigration->allows('setup')->andReturn(true);
    app()->instance(SetupDefaultUsersMigration::class, $usersMigration);

    $fortifySanctum = Mockery::mock(SetupFortifySanctum::class);
    $fortifySanctum->allows('setup')->andReturn(true);
    app()->instance(SetupFortifySanctum::class, $fortifySanctum);

    $activityLog = Mockery::mock(SetupActivityLog::class);
    $activityLog->allows('setup')->andReturn(true);
    app()->instance(SetupActivityLog::class, $activityLog);

    $auditLogging = Mockery::mock(SetupAuditLogging::class);
    $auditLogging->allows('setup')->andReturn(true);
    app()->instance(SetupAuditLogging::class, $auditLogging);

    $applicationDefaults = Mockery::mock(SetupApplicationDefaults::class);
    $applicationDefaults->allows('setup')->andReturn(true);
    app()->instance(SetupApplicationDefaults::class, $applicationDefaults);

    $aws = Mockery::mock(SetupAws::class);
    $aws->allows('setup')->andReturn(true);
    app()->instance(SetupAws::class, $aws);

    $bugsnag = Mockery::mock(SetupBugsnag::class);
    $bugsnag->allows('setup')->andReturn(true);
    app()->instance(SetupBugsnag::class, $bugsnag);

    $attachmentMigrations = Mockery::mock(PublishAttachmentMigrations::class);
    $attachmentMigrations->allows('publish')->andReturn(true);
    app()->instance(PublishAttachmentMigrations::class, $attachmentMigrations);

    $attachments = Mockery::mock(SetupAttachments::class);
    $attachments->allows('setup')->andReturn(true);
    app()->instance(SetupAttachments::class, $attachments);

    $userManagement = Mockery::mock(SetupUserManagement::class);
    $userManagement->allows('setup')->andReturn(true);
    app()->instance(SetupUserManagement::class, $userManagement);

    $loginLink = Mockery::mock(SetupLoginLink::class);
    $loginLink->allows('setup')->andReturn(true);
    app()->instance(SetupLoginLink::class, $loginLink);

    $horizon = Mockery::mock(SetupHorizon::class);
    $horizon->allows('setup')->andReturn(true);
    app()->instance(SetupHorizon::class, $horizon);

    $health = Mockery::mock(SetupHealth::class);
    $health->allows('setup')->andReturn(true);
    app()->instance(SetupHealth::class, $health);

    $pipelinesEnvironment = Mockery::mock(SetupPipelinesEnvironment::class);
    $pipelinesEnvironment->allows('setup')->andReturn(true);
    app()->instance(SetupPipelinesEnvironment::class, $pipelinesEnvironment);

    $github = Mockery::mock(SetupGithub::class);
    $github->allows('setup')->andReturn(true);
    app()->instance(SetupGithub::class, $github);

    $slack = Mockery::mock(SetupSlack::class);
    $slack->allows('setup')->andReturn(true);
    app()->instance(SetupSlack::class, $slack);

    $databaseSetup = Mockery::mock(RunDcodeStarterKitDatabaseSetup::class);
    $databaseSetup->allows('run')->andReturn(true);
    app()->instance(RunDcodeStarterKitDatabaseSetup::class, $databaseSetup);

    $pint = Mockery::mock(RunPint::class);
    $pint->allows('run')->andReturn(true);
    app()->instance(RunPint::class, $pint);

    $activityLogMigrations = Mockery::mock(PublishActivityLogMigrations::class);
    $activityLogMigrations->allows('publish')->andReturn(true);
    app()->instance(PublishActivityLogMigrations::class, $activityLogMigrations);
});

it('installs runtime and development dependencies with Composer from the application root', function () {
    $calls = [];
    $runner = function (array $arguments, string $workingDirectory, callable $output) use (&$calls): bool {
        $calls[] = [$arguments, $workingDirectory];

        return true;
    };

    app()->instance(InstallDcodeStarterKitDependencies::class, new InstallDcodeStarterKitDependencies($runner));

    $this->artisan('dcode:install')
        ->expectsOutputToContain('Dcode Starter Kit dependencies installed successfully.')
        ->assertSuccessful();

    expect($calls)->toHaveCount(2)
        ->and($calls[0])->toBe([
            [
                'composer',
                'require',
                'aws/aws-sdk-php',
                'aws/aws-sdk-php-laravel',
                'bugsnag/bugsnag-laravel',
                'dcodegroup/activity-log',
                'dcodegroup/laravel-dsg-table',
                'dcodegroup/laravel-attachments-backend',
                'dcodegroup/laravel-cloudfront-url-signer',
                'laravel/fortify',
                'laravel/horizon',
                'laravel/sanctum',
                'laravel/slack-notification-channel',
                'league/flysystem-aws-s3-v3',
                'spatie/cpu-load-health-check',
                'spatie/laravel-health',
                'spatie/laravel-log-dumper',
                'spatie/laravel-login-link',
                'spatie/laravel-model-status',
                'spatie/laravel-permission',
                'spatie/laravel-query-builder',
                'tightenco/ziggy',
                'inertiajs/inertia-laravel',
            ],
            base_path(),
        ])
        ->and($calls[1])->toBe([
            [
                'composer',
                'require',
                '--dev',
                'dcode-group/composer-git-hooks',
                'larastan/larastan',
                'laravel/pail',
                'pestphp/pest',
                'pestphp/pest-plugin-laravel',
                'pestphp/pest-plugin-type-coverage',
            ],
            base_path(),
        ]);
});

it('does not install development dependencies when runtime installation fails', function () {
    $calls = [];
    $runner = function (array $arguments, string $workingDirectory, callable $output) use (&$calls): bool {
        $calls[] = $arguments;

        return false;
    };

    app()->instance(InstallDcodeStarterKitDependencies::class, new InstallDcodeStarterKitDependencies($runner));

    $this->artisan('dcode:install')
        ->expectsOutputToContain('installation failed during runtime dependency installation')
        ->assertFailed();

    expect($calls)->toHaveCount(1);
});

it('reports development installation failure after runtime installation succeeds', function () {
    $calls = 0;
    $runner = function () use (&$calls): bool {
        $calls++;

        return $calls === 1;
    };

    app()->instance(InstallDcodeStarterKitDependencies::class, new InstallDcodeStarterKitDependencies($runner));

    $this->artisan('dcode:install')
        ->expectsOutputToContain('installation failed during development dependency installation')
        ->expectsOutputToContain('Runtime dependencies were installed successfully')
        ->doesntExpectOutputToContain('installed successfully.')
        ->assertFailed();

    expect($calls)->toBe(2);
});

it('reports success only after both dependency groups install', function () {
    $runner = function (array $arguments, string $workingDirectory, callable $output): bool {
        $output("Installing {$arguments[2]}\n");

        return true;
    };

    app()->instance(InstallDcodeStarterKitDependencies::class, new InstallDcodeStarterKitDependencies($runner));

    $this->artisan('dcode:install')
        ->expectsOutputToContain('Installing aws/aws-sdk-php')
        ->expectsOutputToContain('Dcode Starter Kit dependencies installed successfully.')
        ->assertSuccessful();
});
