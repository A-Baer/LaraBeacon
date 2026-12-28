# Release Notes

## 3.6.1 - 2026-12-28

### Fixed
- The HSTS, Content-Security-Policy and Laravel Mix cache header checks are not applicable, with a reason, when the inspected URL answers with HTTP 401, for example because of basic authentication. Before, the missing headers of the authentication response were reported as a finding.

## 3.6.0 - 2026-11-18

### Added
- `--ai` (or `LARABEACON_CLOUD_AI_TRIAGE=true`) asks LaraBeacon Cloud for an AI review of each finding. It requires `--report` and uploads the code excerpts around findings, redacted for secrets on your machine; `.env` files are never sent. The documentation already described this option, but the command did not accept it.
- Claude Code plugin 1.2.2: the `larabeacon_cloud_upload` tool accepts `ai: true`.
- Local Cloud uploads send the checked-out Git branch when `--branch` is not given.

### Changed
- Code excerpts sent with `LARABEACON_CLOUD_INCLUDE_CODE_SNIPPETS=true` are redacted the same way.
- The terminal no longer invites projects that already use Pro or Cloud to create an account or apply for the free licence.
- After an upload with `--ai`, the terminal says when no finding points to code and there is nothing to review.

### Fixed
- Example commands in the remediation guidance contain real line breaks instead of a literal `\n`.
- The GitHub Action drops `--ai` from `args` when it skips the Cloud upload (for example in pull requests from forks), instead of failing the scan.

## 3.5.0 - 2026-11-17

### Added
- The terminal output ends with *Findings by severity*: failed checks grouped into critical, major, minor and info, most severe first, each with its documentation link, followed by checks that could not run. Each failed check also shows its severity next to *Failed*.
- *Not Applicable* checks print why they were skipped, for example that `APP_ENV` is local or the application is not configured as HTTPS-only. JSON reports list them under `not_applicable` with the reason and documentation link. Analyzers can pass a reason to `markSkipped()`.
- A scan without `--profile` in a local environment explains that production checks judge the current machine and points to `--profile=local` and `--profile=production`.

### Changed
- Documentation links point to the check pages on larabeacon.com (for example `https://larabeacon.com/checks/fillable-foreign-key`) instead of the analyzer source on GitHub.
- The frontend dependency check title states that npm and pnpm audits skip `devDependencies` (Yarn audits all dependencies).
- The README no longer describes the private website repository.

## 3.4.0 - 2026-11-09

### Added
- The GitHub Action sends runs to LaraBeacon Cloud with `report: true`, `cloud-username` and `cloud-api-token`, including the pull request head commit, the branch and the repository. Missing credentials, as in pull requests from forks, skip the upload with a warning. The CI documentation shows how to install LaraBeacon Pro with `COMPOSER_AUTH`.
- Claude Code plugin 1.2.1: the MCP server also works in OpenAI Codex (`[mcp_servers.larabeacon]` in `~/.codex/config.toml`); it detects the connected agent to name it in hints and to attribute larabeacon.com links (`utm_source=codex`).

### Changed
- The static analysis checks (invalid calls, property access, offsets, return types, foreach) run PHPStan at level 5 instead of the maximum level. Union, nullable and `mixed` type strictness that most Laravel applications do not opt into no longer turns a typical project into hundreds of major findings; undefined methods, properties and functions, wrong argument and return types and invalid offsets stay reported.
- Scans and `larabeacon:baseline` raise a PHP `memory_limit` below 1 GB to 1 GB (`LARABEACON_MEMORY_LIMIT`, `-1` for no limit), so the default 128 MB CLI limit no longer aborts the scan of a larger application. A higher limit is kept.
- Claude Code plugin 1.2.0: published from the standalone repository `Baer-Software/larabeacon-claude-plugin` for the Claude directory (`/plugin marketplace add Baer-Software/larabeacon-claude-plugin`; the `A-Baer/LaraBeacon` marketplace now points there). The MCP server starts with `php` from the `PATH` and the session hint runs as its own shell script, as the directory requires; `LARABEACON_PHP` is no longer used. The plugin adds an icon, documentation, support and privacy links and a data and network disclosure.

### Fixed
- Request input arrays are typed with string or integer keys, so passing `(array) $request->input(...)` to a parameter typed `array<string, mixed>` is no longer reported as an invalid method call.
- Attributes read from a generic `Illuminate\Database\Eloquent\Model`, such as a factory result in a seeder, are no longer reported as undefined properties.
- `TrustProxies` is no longer reported as unused when the application's `config/trustedproxy.php` reads the proxies from an environment variable that the current environment does not set. The message now refers to `bootstrap/app.php` as well as the HTTP kernel.

## 3.3.1 - 2026-10-19

### Added
- Claude Code plugin 1.1.1: `LARABEACON_PHP` selects the PHP binary for the MCP server and the session hint; the session hint explains a missing PHP in Laravel projects instead of printing a shell error.
- Claude Code plugin 1.1.0: `larabeacon_status` and the session hint report a newer Core release (Packagist, cached for a day); the new `larabeacon_update` tool runs `composer update` for Core and Pro within the `composer.json` constraints after the user agrees and lists the changed lock entries. `LARABEACON_AUTO_UPDATE=1` applies same-major updates without asking.

### Fixed
- `env()` values passed to string functions in `config/` files (for example the Laravel 12 skeleton's `rtrim(env('APP_URL', ...))` in `config/filesystems.php`) are no longer reported as invalid function calls.
- Invalid function calls are no longer reported a second time by the invalid method call check.
- Claude Code plugin 1.1.3: the session hint explains when the PHP on the `PATH` is older than 8.2.
- Claude Code plugin 1.1.2: the skills keep the tracking parameters of larabeacon.com links instead of shortening them.
- Claude Code plugin 1.1.1: LaraBeacon installed with `composer require` during a session is detected without restarting Claude Code; `larabeacon_update` starts Composer through `cmd.exe` on Windows.


## 3.3.0 - 2026-10-16

### Added
- A Claude Code plugin with a dependency-free local MCP server, `/larabeacon:scan`, `/larabeacon:setup` and `/larabeacon:cloud` skills and a Laravel-only session hint. Install with `/plugin marketplace add A-Baer/LaraBeacon`.
- `php artisan larabeacon:cloud status|reports|report` prints Cloud configuration, report history and one report with new and resolved findings as JSON, without exposing credentials.
- File exports with `--report` print `LaraBeacon Cloud report: <url>` on stdout.

### Changed
- Cloud `GET` requests send their parameters as a query string instead of a JSON body.

## 3.2.0 - 2026-10-16

### Added
- Framework and PHP support checks that fail when security support for the installed Laravel or PHP release ends within `support_warning_days` (default 180 days) or has ended. They run in default and production scans, not in CI mode or the `local`/`ci` profiles.
- A composite GitHub Action (`uses: A-Baer/LaraBeacon@v3`) that runs the CI profile, uploads SARIF to GitHub code scanning and keeps the scan's exit status.
- Laravel Boost guidelines and a `larabeacon-release-check` agent skill for AI coding agents.
- A one-line LaraBeacon Pro hint in interactive terminal scans when Pro is not installed.

### Changed
- SARIF results without a file location are attached to `composer.json`, because code scanning requires a location.
- The interactive Cloud hint points to self-service registration instead of an invitation request.

## 3.1.0 - 2026-10-12

### Added
- Local JSON, Markdown and SARIF reports with per-occurrence identities and remediation guidance.
- Local, CI and production scan profiles and a preflight description of the actual application environment.
- Finding-level JSON acceptance baselines with reasons, expiry, safe pruning and severity-based gates for new findings.
- Reviewable, non-writing fix previews for literal production debug settings and unambiguous environment-to-configuration lookups.
- Optional Cloud branch metadata, source evidence hashes and remediation guidance without source snippets or stack traces by default.

### Compatibility
- Existing unprofiled scans, `--ci`, legacy config baselines and explicit reporting exclusions remain supported.
- Core remains independently usable offline; Cloud occurrence history is released separately in the website.

## 3.0.4 - 2026-09-25

### Fixed
- Allow Laravel 13 applications to retain Guzzle 8 while preserving Guzzle 7 support for Laravel 12.

## 3.0.3 - 2026-09-25

### Added
- Support pnpm lockfiles and `packageManager` declarations in frontend vulnerability audits.

### Fixed
- Do not report arrays returned by request validation as mass-assignment vulnerabilities after they are stored in variables or indexed.
- Use Composer's native security audit exclusively so Laravel 13 projects are not held back to Symfony 7 by the legacy security-checker fallback.

## 3.0.2 - 2026-09-12

### Fixed
- Use Composer's native Packagist audit data before falling back to the legacy advisory feed.
- Allow local scans to check deployed HTTPS headers through `LARABEACON_GUEST_URL`.
- Distinguish available dependency updates from an installation that differs from `composer.lock`.
- Describe license and fillable foreign-key findings as review signals instead of confirmed violations.
- Report frontend advisory severities and clarify that build-tool findings require a reachability review.
- Treat invalid package-manager audit output as an analyzer error and prefer Yarn for Yarn-managed projects.
- Correct the mass-assignment guidance so it no longer describes the issue as SQL injection.

## 3.0.1 - 2026-09-11

### Fixed
- Ignore legitimate `env()` calls inside application configuration files.
- Recognize Laravel 12 and 13 CSRF middleware variants across middleware groups, global middleware, and routes.
- Serialize security-advisory processing to prevent concurrent scans from corrupting shared temporary files.

## 3.0.0 - 2026-08-26

### Added
- Fork Enlightn as LaraBeacon under the `BaerSoftware\\LaraBeacon` namespace.
- Add Laravel 12 and Laravel 13 compatibility with Larastan 3 and PHPStan 2.
- Prepare extension boundaries for LaraBeacon Pro and LaraBeacon Cloud.

### Fixed
- Use the PHP-Parser 5 API when generating baselines.
- Use `npm audit --omit=dev --json` and parse stdout without npm warnings.
- Recognize multiline minified Vite bundles without trusting manifests blindly.
- Resolve PHPStan dependencies through Composer in installed packages and custom vendor directories.
- Keep published analyzer paths bound to the package instead of the host application's source tree.
- Support Laravel 13 queue connection defaults and PHPStan 2 custom rule APIs.

## Enlightn release history

## [v1.22.1 (2021-05-03)](https://github.com/enlightn/enlightn/compare/v1.22.0...v1.22.1)

### Fixed
- Add accept json header for invalid credential warnings ([#64](https://github.com/enlightn/enlightn/pull/64))

## [v1.22.0 (2021-04-15)](https://github.com/enlightn/enlightn/compare/v1.21.0...v1.22.0)

### Added
- Add report metadata for web UI ([#63](https://github.com/enlightn/enlightn/pull/63))

## [v1.21.0 (2021-03-23)](https://github.com/enlightn/enlightn/compare/v1.20.0...v1.21.0)

### Added
- Add new analyzer to check for custom error pages ([#60](https://github.com/enlightn/enlightn/pull/60))

## [v1.20.0 (2021-03-19)](https://github.com/enlightn/enlightn/compare/v1.19.0...v1.20.0)

### Added
- Add analyzer to check Composer autoloader optimization ([#58](https://github.com/enlightn/enlightn/pull/58))

## [v1.19.0 (2021-03-16)](https://github.com/enlightn/enlightn/compare/v1.18.0...v1.19.0)

### Added
- Add ability to display exception stack trace of analyzers ([#57](https://github.com/enlightn/enlightn/pull/57))

## [v1.18.0 (2021-03-11)](https://github.com/enlightn/enlightn/compare/v1.17.0...v1.18.0)

### Changed
- Ignore HTTP errors for checking headers ([#56](https://github.com/enlightn/enlightn/pull/56))

## [v1.17.0 (2021-03-09)](https://github.com/enlightn/enlightn/compare/v1.16.0...v1.17.0)

### Added
- Add analyzer to detect publicly accessible env file ([#55](https://github.com/enlightn/enlightn/pull/55))

## [v1.16.0 (2021-02-28)](https://github.com/enlightn/enlightn/compare/v1.15.1...v1.16.0)

### Added
- Say hello to the Enlightn Github bot ([#53](https://github.com/enlightn/enlightn/pull/53))

## [v1.15.1 (2021-02-21)](https://github.com/enlightn/enlightn/compare/v1.15.0...v1.15.1)

### Fixed
- Fix trusted proxies bug ([#49](https://github.com/enlightn/enlightn/pull/49))

## [v1.15.0 (2021-02-16)](https://github.com/enlightn/enlightn/compare/v1.14.0...v1.15.0)

### Added
- Add WTFPL to license whitelist ([#46](https://github.com/enlightn/enlightn/pull/46))

## [v1.14.0 (2021-02-14)](https://github.com/enlightn/enlightn/compare/v1.13.0...v1.14.0)

### Added
- Add ability to define preload code ([#43](https://github.com/enlightn/enlightn/pull/43))

### Fixed
- Fix view caching analyzer condition ([#42](https://github.com/enlightn/enlightn/pull/42))

## [v1.13.0 (2021-02-10)](https://github.com/enlightn/enlightn/compare/v1.12.0...v1.13.0)

### Changed
- Relax class property check for mixed objects ([#39](https://github.com/enlightn/enlightn/pull/39))

## [v1.12.0 (2021-02-10)](https://github.com/enlightn/enlightn/compare/v1.11.0...v1.12.0)

### Added
- Allow Larastan version 0.7 ([#38](https://github.com/enlightn/enlightn/pull/38))

## [v1.11.0 (2021-02-07)](https://github.com/enlightn/enlightn/compare/v1.10.0...v1.11.0)

### Added
- Add ability to ignore errors and establish a baseline ([#36](https://github.com/enlightn/enlightn/pull/36))

## [v1.10.0 (2021-02-04)](https://github.com/enlightn/enlightn/compare/v1.9.0...v1.10.0)

### Added
- Add details to analyzer fail messages ([#32](https://github.com/enlightn/enlightn/pull/32))

## [v1.9.0 (2021-02-03)](https://github.com/enlightn/enlightn/compare/v1.8.0...v1.9.0)

### Added
- Add support for CI mode ([#29](https://github.com/enlightn/enlightn/pull/29))

## [v1.8.0 (2021-02-01)](https://github.com/enlightn/enlightn/compare/v1.7.1...v1.8.0)

### Added
- Make improvements to static analysis ([#26](https://github.com/enlightn/enlightn/pull/26))

## [v1.7.1 (2021-01-29)](https://github.com/enlightn/enlightn/compare/v1.7...v1.7.1)

### Fixed
- Fix percentage calculations ([#22](https://github.com/enlightn/enlightn/pull/22))

### Added
- Faster tests by adding paratest and remove un-needed services ([#20](https://github.com/enlightn/enlightn/pull/20))

## [v1.7 (2021-01-27)](https://github.com/enlightn/enlightn/compare/v1.6...v1.7)

### Added
- Add analyzer to detect syntax errors ([#19](https://github.com/enlightn/enlightn/pull/19))
- Support custom categories ([#18](https://github.com/enlightn/enlightn/pull/18))

## [v1.6 (2021-01-26)](https://github.com/enlightn/enlightn/compare/v1.5...v1.6)

### Fixed
- Fix crash when there is a syntax error in one of the app files ([#17](https://github.com/enlightn/enlightn/pull/17))

## [v1.5 (2021-01-26)](https://github.com/enlightn/enlightn/compare/v1.4...v1.5)

### Added
- Add CC0 and Unlicense to list of whitelisted licenses ([#15](https://github.com/enlightn/enlightn/pull/15))
- Add option to show all files in the Enlightn command ([#16](https://github.com/enlightn/enlightn/pull/16))

## [v1.4 (2021-01-22)](https://github.com/enlightn/enlightn/compare/v1.3...v1.4)

### Added
- Add ability to exclude analyzers from reporting for CI/CD ([#12](https://github.com/enlightn/enlightn/pull/12))

### Fixed
- Add function check for opcache_get_configuration so it gracefully fails ([#10](https://github.com/enlightn/enlightn/pull/10))
- Fix logo for white terminals ([#11](https://github.com/enlightn/enlightn/pull/11))

## [v1.3 (2021-01-22)](https://github.com/enlightn/enlightn/compare/v1.2...v1.3)

### Added
- Add trinary maybe logic for PHPStan ([#9](https://github.com/enlightn/enlightn/pull/9))

## [v1.2 (2021-01-21)](https://github.com/enlightn/enlightn/compare/v1.1...v1.2)

### Changed
- Improved detection of HTTPS only apps ([#8](https://github.com/enlightn/enlightn/pull/8))

## [v1.1 (2021-01-20)](https://github.com/enlightn/enlightn/compare/v1.0...v1.1)

### Added
- Failing mode for CI ([#3](https://github.com/enlightn/enlightn/pull/3))

### Changed
- Skip XSS analyzer in local ([#6](https://github.com/enlightn/enlightn/pull/6))
- Replace SensioLabs security checker with Enlightn's own security checker ([#5](https://github.com/enlightn/enlightn/pull/5))

### Fixed
- Fix analyzer percentage computation ([#7](https://github.com/enlightn/enlightn/pull/7))
