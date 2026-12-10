<!--
  SPDX-FileCopyrightText: 2026 [ernolf] Raphael Gradenwitz <raphael.gradenwitz@googlemail.com>
  SPDX-License-Identifier: AGPL-3.0-or-later
-->

# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.7.1] - 2026-12-10

### Fixed

- Exclude vendor-bin/ from the string extraction (#250)

[0.7.1]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.7.1

## [0.7.0] - 2026-11-30

### Added

- Support Nextcloud 36 on PHP 8.3 to 8.6 (#245)

[0.7.0]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.7.0

## [0.6.2] - 2026-11-30

### Added

- Declare the app-config keys in a config lexicon (#237)

### Changed

- Ship composer/autoload.php so the server loads the class map (#217)

### Fixed

- Answer a missing or invalid state with 400 (#231)
- Draw the app icon without fill attributes (#241)

[0.6.2]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.6.2

## [0.6.1] - 2026-10-25

### Added

- Target Nextcloud 34 to 36 and PHP 8.2 (#138)
- Show the All-in-One occ invocation on AIO instances (#143)
- Let administrators forbid backup codes for managed users (#151)

### Fixed

- Inject the PSR container instead of IServerContainer (#124)
- Show toasts through @nextcloud/dialogs (#133)
- Let the secret length select fill its field (#141)
- Stop claiming users moved to OATH in the twofactor_totp banner (#142)
- Never manage administrators (#144)
- Show the app icon on the login challenge page (#146)
- Pin the screenshot URLs to the release tag (#153)

### Added translations (transifex)

- Danish (da)
- Russian (ru)
- Indonesian (id)

[0.6.1]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.6.1

## [0.6.0] - 2026-10-25

Tagged but not released. Its changes ship with 0.6.1.

[0.6.0]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.6.0

## [0.4.3] - 2026-09-22

### Fixed

- Import the @nextcloud/vue components directly (#100)
- Restore the Doctrine docblock suppressions for the pinned OCP (#102)

[0.4.3]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.4.3

## [0.4.2] - 2026-09-11

### Added translations (transifex)

- Slovak (Slovakia) (sk_SK)

### Fixed

- Delete the OATH secret when a user is deleted (#96)

[0.4.2]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.4.2

## [0.4.1] - 2026-08-20

### Added translations (transifex)

- Turkish (tr) 100%

[0.4.1]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.4.1

## [0.4.0] - 2026-07-27

### Added translations (transifex)

- French (fr) 100%

### Fixed

- Strip scheme and port from provisioning label host

[0.4.0]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.4.0

## [0.3.2] - 2026-07-22

### Added translations (transifex)

- Swedish (sv) 100%

[0.3.2]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.3.2

## [0.3.1] - 2026-07-21

### Added translations (transifex)

- English (United Kingdom) (en_GB) 100%
- German (de) 100%
- German (Germany) (de_DE) 100%
- Portuguese (Brasil) (pt_PT) 100%
- Chinese (Hong Kong) (zh_HK) 100%
- Greek (el) 100%
- Irish (ga) 100%

[0.3.1]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.3.1

## [0.3.0] - 2026-07-17

### Added

- Derive a readable provisioning label for opaque user IDs
- Let users edit the authenticator account label

### Changed

- Build system switched from webpack to Vite; building from source now requires Node 24 and npm 11

[0.3.0]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.3.0

## [0.2.1] - 2026-07-13

### Fixed

- Prevent the app from being limited to groups

### Added

- German and Brazilian Portuguese translations

[0.2.1]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.2.1

## [0.2.0] - 2026-07-06

### Fixed

- Include pending tokens in the CSV secret export
- Adapt source strings from translation review

[0.2.0]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.2.0

## [0.1.0] - 2026-06-25

### Added

- Initial release: an advanced OATH second-factor provider for Nextcloud.
- TOTP ([RFC 6238](https://www.rfc-editor.org/info/rfc6238/)), HOTP ([RFC 4226](https://www.rfc-editor.org/info/rfc4226/)) and OCRA ([RFC 6287](https://www.rfc-editor.org/info/rfc6287/)) tokens, with a self-contained OCRA implementation verified against the RFC 6287 test vectors.
- Per-token configuration: hash algorithm (SHA-1/224/256/384/512), digit count, period or counter, OCRA suite, and an optional predetermined secret.
- Secret length chosen by byte-strength presets; pasted custom Base32 secrets validated for a clean byte boundary.
- Secrets encrypted at rest with the Nextcloud instance key (`ICrypto`).
- Strict RFC compliance UI guard for interoperable defaults.
- QR code with a centered issuer icon (FreeOTP style) and a hardened reveal of an existing secret and QR (forced password confirmation, 60-second auto-hide).
- Admin management: bulk provisioning, CSV paste import and CSV export, admin-locked tokens, managed and excluded groups, disable selected tokens, invert and shift-range selection, and live status banners.
- Import of existing tokens from the bundled `twofactor_totp` app.
- HOTP resynchronisation with two consecutive codes, at the login prompt and in personal settings.
- Login setup and personal settings UI, plus a login challenge for TOTP, HOTP and OCRA.
- Admin deactivation via `occ twofactorauth:disable <uid> oath` (`IDeactivatableByAdmin`).
- Documentation (README, design, security, compatibility, admin guide, development) with screenshots, and internationalisation scaffolding (Transifex config, `l10n/`).

[0.1.0]: https://github.com/ernolf/twofactor_oath/releases/tag/v0.1.0
