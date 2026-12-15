<?php

declare(strict_types=1);

it('ships the inertia middleware as host application code', function () {
    $path = __DIR__.'/../../resources/frontend/app/Http/Middleware/HandleDcodeInertiaRequests.php';
    $contents = file_get_contents($path);
    $navigation = file_get_contents(__DIR__.'/../../resources/frontend/app/Services/NavigationService.php');

    expect($contents)->toBeString()
        ->and($contents)->toContain('namespace App\\Http\\Middleware;')
        ->and($contents)->toContain('protected $rootView')
        ->and($contents)->toContain("'app'")
        ->and($contents)->toContain("'environment' => app()->environment()")
        ->and($contents)->toContain("trans('auth.login_link')")
        ->and($contents)->toContain("'breadcrumbs' => fn () => \$this->navigation->breadcrumbs(\$request)")
        ->and($contents)->toContain('NavigationService')
        ->and(is_file(__DIR__.'/../../resources/frontend/app/Services/NavigationService.php'))->toBeTrue()
        ->and($navigation)->toContain("'permissions'")
        ->and($navigation)->toContain('function breadcrumbs')
        ->and($navigation)->toContain('cachedMenu')
        ->and($navigation)->toContain('filterMenuByPermissions');
});

it('ships split host controllers for the frontend foundation', function () {
    $root = __DIR__.'/../../resources/frontend/app/Http/Controllers';

    expect(is_file($root.'/DashboardController.php'))->toBeTrue()
        ->and(is_file($root.'/Auth/AuthenticatedSessionController.php'))->toBeTrue()
        ->and(is_file($root.'/Auth/NewPasswordController.php'))->toBeTrue()
        ->and(is_file($root.'/Auth/PasswordResetLinkController.php'))->toBeTrue()
        ->and(is_file($root.'/Settings/ProfileController.php'))->toBeTrue()
        ->and(is_file($root.'/Settings/PasswordController.php'))->toBeTrue()
        ->and(is_file($root.'/DcodeFrontendController.php'))->toBeFalse();
});

it('ships a profile page and controller that let users choose their timezone', function () {
    $root = __DIR__.'/../../resources/frontend';
    $controller = (string) file_get_contents($root.'/app/Http/Controllers/Settings/ProfileController.php');
    $page = (string) file_get_contents($root.'/resources/js/pages/Account/Profile.vue');
    $messages = require __DIR__.'/../../lang/en/messages.php';

    expect($controller)
        ->toContain("'timezone' => ['nullable', 'string', Rule::in(DisplayTime::zones())]")
        ->toContain("'default_timezone' => (string) config('settings.display_timezone')")
        ->and($page)
        ->toContain('DsgInputSelect')
        ->toContain('form.timezone')
        ->toContain("translate('account.timezone.label')")
        ->and($messages['account']['timezone'])->toHaveKeys(['label', 'hint', 'default', 'use_browser']);
});
