---
name: dcode-starter-kit-development
description: >
  Configure and apply the Dcode Starter Kit package in Laravel applications.
license: MIT
metadata:
  author: DCode Group Pty Ltd
---

# Dcode Starter Kit

Use this skill when a Laravel application needs to integrate the Dcode Starter Kit package.

## Primary Goal

- apply the `dcodegroup/dcode-starter-kit` package's public API in the smallest correct way

## Workflow

### 1. Inspect the Laravel app context

- confirm the app is a Laravel project
- inspect the target code paths where the package should be applied

### 2. Install the package and its application dependencies

- install the package as a development dependency:

  ```bash
  composer require --dev dcodegroup/dcode-starter-kit
  ```

- run `php artisan dcode:install` from the consuming application's root
- for non-interactive setup, pass `--tenancy=true` or `--tenancy=false` to select the permission teams setting without prompting
- ensure private Composer repositories and credentials are configured before running the command
- review the application's `composer.json` after installation; all listed runtime and development dependencies belong to the application and can be managed independently
- rerun `php artisan dcode:install` after correcting a failed Composer step

The command installs Composer dependencies including Laravel Fortify and Sanctum, publishes and normalizes the `dcodegroup/activity-log` migration to `0001_01_01_000003_create_activity_logs_tables.php`, publishes the activity-log config, integrates the host `User` model with `HasActivityUser` and `ActivityLoggable`, configures permission teams, creates the host `phpstan.neon.dist` configuration, installs `phpunit.xml.dist`, the starter `tests/Architecture` checks, and a `tests/Unit/TranslationsTest.php` check for missing English translations, configures Composer hooks, creates and registers the host application's `App\Providers\MacroServiceProvider` with the `Blueprint::lastModifiedFields()` macro, updates the fresh application's default users migration, and installs the generic Vue/Inertia frontend foundation. It also creates and registers the host Fortify provider/actions, login request, Fortify configuration, Sanctum personal-token migration, Fortify two-factor migration, profile-photo handling, and email-verification routes, then adds `HasApiTokens`, `TwoFactorAuthenticatable`, and `Dcodegroup\ActivityLog\Support\Traits\LastModifiedBy` to the host `User` model. The host `Role` model also receives the Activity Log package's `LastModifiedBy` trait, with a role-table migration for its audit columns. The users migration update leaves password-reset tokens and sessions definitions untouched. The generated browser routes remain host-owned and use standard Fortify-compatible names (`login`, `logout`, `password.*`, `admin.dashboard`, `verification.*`, and account settings names); a rerun upgrades the package's older `dcode.*` route names. The frontend expects pnpm and a `package.json`, configures the pnpm metadata, refuses to overwrite its own generated files, and runs `pnpm install` followed by `pnpm run build`. As the final installation steps it runs `php artisan migrate --force`, `php artisan db:seed --force`, and `vendor/bin/pint` across the host application. It does not create product-specific API routes or configure application tenancy.

The frontend controllers, navigation service, and Inertia middleware are generated in the consuming application's `app/` directories. The backend navigation service filters the primary menu from the user's permissions and shares link URLs, active states, submenu entries, and profile actions as Inertia props; the Vue sidebar only renders that data. The installer creates host-owned authentication routes in `routes/auth.php`, requires them from `routes/web.php`, and injects the dashboard/account routes into `routes/web.php`, including the dashboard-backed `/` route; the package does not load them as package routes.

The installer also configures the reusable Laravel Attachments backend. It publishes `config/attachments.php` and `config/media-library.php`, configures the attachment media model and path generator, publishes the three attachment migrations, registers authenticated attachment routes, creates a host attachment service provider and generic media policy, and adds `HasMediaUser` to `App\Models\User`. The attachment backend requires PHP `imagick`. Review the generated `app/Policies/MediaPolicy.php` and storage settings before production use; the package does not provide product-specific attachment UI, storage credentials, or tenancy behavior.

The installer also installs `dcodegroup/laravel-dsg-table` and creates permission-based users and roles management in the host application. The generated index screens use `DsgTable` against authenticated host-owned table endpoints for server-side pagination, sorting, searching, and row actions. The user and role create/edit screens follow the reusable detail layout pattern, placing primary details in the main panel and status, roles, or permissions in the right-hand panel. User forms also provide public-disk profile photo upload, replacement, and removal. Saves redirect to the relevant index with DSG success toasts; validation and server failures remain on the form with an error toast. It replaces the fresh Laravel `DatabaseSeeder` with one that calls `PermissionsAndRolesTableSeeder` and `UsersTableSeeder`, which create the `admin-portal-users-*` and `admin-portal-roles-permissions-*` permissions, an `Admin` role with all of them, and the verified bootstrap user `forge@dcodegroup.com` with password `Dcode123!!`. Customized `DatabaseSeeder` files are not overwritten. The installer runs the seeder automatically as its final step; change or remove that bootstrap credential outside local development. The generated screens are intentionally generic and do not include Embedded Health user types, facilities, pharmacist data, or tenancy behavior.

The frontend uses Laravel's conventional `resources/css/app.css`, `resources/js/app.ts`, `vite.config.ts`, and `tsconfig.json` files. It replaces an uncustomised Laravel default Vite configuration and merges the required TypeScript aliases into an existing `tsconfig.json`; customised files stop the install with a conflict message. A prior package-generated `dcode-*` frontend install is migrated to the conventional names when its files still match generated content.

The generated host application also owns `lang/en/messages.php` and `resources/views/app.blade.php`. Installed controllers, middleware, and the Fortify provider reference the unnamespaced `messages.*` translations and `app` root view.

The generated Inertia middleware shares `environment` and `breadcrumbs` props, and the application layout renders breadcrumbs with `DsgBreadcrumb`. The installer also creates a host `AuditLog` model, `AdminAuditLog` middleware, `auditing.php` configuration, audit migration, and daily `garbage-collect:audit-logs` scheduling for authenticated `/admin/*` requests.

The Activity Log integration also adds a serialized `full_name` attribute to the host `User` model and the `getActivityLogUserName()`, `getActivityLogEmail()`, and `getActivityLogUser()` methods used by activity-log records.

The installer publishes `App\Support\DisplayTime` for writing times in the reader's zone (requested zone, then the signed-in user's `timezone`, then `config('settings.display_timezone')`, then `app.timezone`), adds a nullable `timezone` column to the users table and the user factory, and seeds the bootstrap user with `Australia/Melbourne`. Set the default with `APP_DISPLAY_TIMEZONE`. The generated profile page and `ProfileController` let users choose their own timezone; the admin user form and the Fortify profile action accept it too.

The installer adds `laravel/horizon`, runs `horizon:install`, and rewrites the published `HorizonServiceProvider` gate so `viewHorizon` requires the `admin-portal-horizon-view` permission (`DcodeStarterKitPermissions::HORIZON_VIEW`). The seeder grants it to the `Admin` role. Horizon needs a Redis queue connection.

The installer creates `.env.pipelines` for CI with a generated `APP_KEY`; `APP_NAME` comes from `.env`/`.env.example` (or the directory name), and `APP_URL` and `MAIL_FROM_ADDRESS` are derived from its slug. The test workflow copies it to `.env` and runs the whole Pest suite in parallel shards (`PIPELINE_SHARD_COUNT` repository variable) against MariaDB and Redis service containers, using the `DOCKERHUB_USERNAME` and `DOCKERHUB_TOKEN` secrets passed in by `pull-request.yml` and `tests.yml`. An existing file is never overwritten.

The installer configures Spatie Laravel Health in the host application, publishes its config and result migration, registers `HealthServiceProvider` with database, cache, Redis, and disk-space checks, and adds the public `health` JSON endpoint. Review that endpoint and the published notification settings before production use.

The installer configures Bugsnag in the host application by publishing `config/bugsnag.php`, registering `BugsnagServiceProvider`, adding the `bugsnag` channel to the default daily log stack, and installing the OOM bootstrapper. Set `BUGSNAG_API_KEY` and any deployment-specific options in the host environment; never copy credentials into the application source.

The installer updates the host `AppServiceProvider` with `Model::preventLazyLoading()`, a production-safe lazy-loading violation handler, Vite prefetching, and anonymous cross-origin script attributes. Production reports lazy-loading violations without aborting the request; non-production environments throw them. Existing application boot logic is preserved.

It also creates `config/inertia.php` with the standard page-path testing settings, creates `config/settings.php` with `default_pagination` set to 10, and registers the `api` rate limiter at 60 requests per minute, keyed by authenticated user ID or client IP.

The installer adds the AWS SDK, Laravel AWS provider, S3 Flysystem adapter, and CloudFront URL signer. It creates host AWS and CloudFront config files, adds S3 and MinIO-compatible filesystem disks, and registers the AWS provider. Configure credentials, endpoints, and private keys in the consuming application environment and deployment storage.

The installer adds `laravel/slack-notification-channel`, Slack notification settings in `config/services.php`, and an opt-in Slack logging channel. It does not enable Slack in the default log stack or health notifications automatically.

The installer configures Spatie's local login-link integration in the host application's `config/login-link.php` and provides the `auth.login_link` translation (`Login as ADMIN`) in `lang/en/auth.php`. The generated login page uses the package Vue component to show the link only when the Inertia `environment` prop is `local`, targeting the seeded `forge@dcodegroup.com` account. The configuration restricts the feature to local environments and standard local hosts; review it before changing environments.

The installer also copies host-owned GitHub CI workflows, Dependabot configuration, and contribution issue/pull-request templates into `.github`. The CI uses self-hosted PHP 8.5 runners without a compatibility matrix. Existing customised GitHub files are not overwritten; merge the generated workflow or template manually and rerun the installer.

## Rules, References, and Templates

Read before executing:

- no additional resource files for this skill

## Examples

- Add the package to a new Laravel application with `composer require --dev dcodegroup/dcode-starter-kit`, then run `php artisan dcode:install`.

## Anti-patterns

- do not run the installer before the consuming application's Composer repositories and credentials are configured
- do not assume the generated PHPStan configuration or Git hooks should overwrite customised host files; resolve reported conflicts first
- do not assume the frontend can replace an existing authentication or frontend scaffold; resolve reported conflicts first
- do not assume the generated attachment policy matches the application's authorization model; review it before production use
- do not retain the seeded bootstrap password outside local development
- do not copy private Dcode registry credentials into the application
