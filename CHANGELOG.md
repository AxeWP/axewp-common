# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to a modified version of [Semantic Versioning](./README.md#updating-and-versioning).

## [0.5.1](https://github.com/AxeWP/axewp-common/compare/v0.5.0...v0.5.1) (2026-12-28)


### Bug Fixes

* **deps-dev:** bump axepress/wp-graphql-stubs ([#120](https://github.com/AxeWP/axewp-common/issues/120)) ([d4aae0a](https://github.com/AxeWP/axewp-common/commit/d4aae0a7704a20a5d8c0b19e8122a66686e25fd7))
* **deps-dev:** bump the npm-dev-minor-patch group with 4 updates ([#121](https://github.com/AxeWP/axewp-common/issues/121)) ([edeee5b](https://github.com/AxeWP/axewp-common/commit/edeee5bb641f69703a2bf5750757c8a5f8c9da35))


### Miscellaneous Chores

* **ci:** bump the github-actions-updates group with 2 updates ([#118](https://github.com/AxeWP/axewp-common/issues/118)) ([8bc0e7d](https://github.com/AxeWP/axewp-common/commit/8bc0e7dbed64f56f4703eac25f4b02af9739f3fd))

## [0.5.0](https://github.com/AxeWP/axewp-common/compare/v0.4.1...v0.5.0) (2026-12-14)


### ⚠ BREAKING CHANGES

* use new syntax ([#114](https://github.com/AxeWP/axewp-common/issues/114))
* describe WPGraphQL 2.21 config in the type shapes ([#112](https://github.com/AxeWP/axewp-common/issues/112))
* use instance methods ([#110](https://github.com/AxeWP/axewp-common/issues/110))
* harden `Config` hook prefix handling ([#109](https://github.com/AxeWP/axewp-common/issues/109))
* don't load union types eagerly by default ([#107](https://github.com/AxeWP/axewp-common/issues/107))
* drop the type name from `ConnectionType` ([#106](https://github.com/AxeWP/axewp-common/issues/106))
* don't load interface types eagerly by default ([#105](https://github.com/AxeWP/axewp-common/issues/105))
* let plugins load `AutoloaderTrait` by path before Composer ([#102](https://github.com/AxeWP/axewp-common/issues/102))

### Features

* allow resolve_type to return null ([#113](https://github.com/AxeWP/axewp-common/issues/113)) ([8513b01](https://github.com/AxeWP/axewp-common/commit/8513b01c29b63aa6a3850893600fa787a6fe285a))
* describe WPGraphQL 2.21 config in the type shapes ([#112](https://github.com/AxeWP/axewp-common/issues/112)) ([5126244](https://github.com/AxeWP/axewp-common/commit/5126244836e2250ff98d5ac6599601256a3d3e59))
* don't load interface types eagerly by default ([#105](https://github.com/AxeWP/axewp-common/issues/105)) ([7621c7e](https://github.com/AxeWP/axewp-common/commit/7621c7eacc2749c4127db9a8c9ffd9bf1ce35f4c))
* don't load union types eagerly by default ([#107](https://github.com/AxeWP/axewp-common/issues/107)) ([c06736a](https://github.com/AxeWP/axewp-common/commit/c06736a4491ef2321f7955feced67f38e25868a2))
* drop the type name from `ConnectionType` ([#106](https://github.com/AxeWP/axewp-common/issues/106)) ([e8ae666](https://github.com/AxeWP/axewp-common/commit/e8ae6664337f6296ad8d7a7fc7e9aae7ad7004f6))
* use instance methods ([#110](https://github.com/AxeWP/axewp-common/issues/110)) ([7a62e44](https://github.com/AxeWP/axewp-common/commit/7a62e44cff5c3e8ef6cbc27f2cdfb631cfb876a8))


### Bug Fixes

* **deps-dev:** bump cross-spawn from 7.0.6 to 7.1.2 ([#101](https://github.com/AxeWP/axewp-common/issues/101)) ([207df45](https://github.com/AxeWP/axewp-common/commit/207df45a88b3348aa5f8329618430e5cec36db85))
* **deps-dev:** bump the composer-dev-minor-patch group with 2 updates ([#97](https://github.com/AxeWP/axewp-common/issues/97)) ([efb21a6](https://github.com/AxeWP/axewp-common/commit/efb21a664dd474be2c5ccc041c0329b534459ddd))
* **deps-dev:** bump the npm-dev-minor-patch group with 5 updates ([#99](https://github.com/AxeWP/axewp-common/issues/99)) ([c8f3287](https://github.com/AxeWP/axewp-common/commit/c8f32877eb1505382de77b241baaa44b8b39e1fc))
* harden `Config` hook prefix handling ([#109](https://github.com/AxeWP/axewp-common/issues/109)) ([aa47a24](https://github.com/AxeWP/axewp-common/commit/aa47a24260ad4a3d025687a85928480a5a7d9d53))
* let plugins load `AutoloaderTrait` by path before Composer ([#102](https://github.com/AxeWP/axewp-common/issues/102)) ([45a29d2](https://github.com/AxeWP/axewp-common/commit/45a29d2539ccad0abe8f341cb6afb1ba7a63ca2a))
* loosen GraphQL Type restrictions ([#103](https://github.com/AxeWP/axewp-common/issues/103)) ([c03d35a](https://github.com/AxeWP/axewp-common/commit/c03d35a0a77516a8e00b4533061449b5e1625761))


### Miscellaneous Chores

* **ci:** bump googleapis/release-please-action ([#117](https://github.com/AxeWP/axewp-common/issues/117)) ([2373b51](https://github.com/AxeWP/axewp-common/commit/2373b516721bda06ec104f5d03948a85a040b23c))
* **ci:** bump the github-actions-updates group with 8 updates ([#98](https://github.com/AxeWP/axewp-common/issues/98)) ([6649dac](https://github.com/AxeWP/axewp-common/commit/6649dac622e107f91028a4e4790970dd2d23bdbb))
* prerelease cleanup ([#116](https://github.com/AxeWP/axewp-common/issues/116)) ([cecdf79](https://github.com/AxeWP/axewp-common/commit/cecdf798cd5a1f497386a80d2839e892549e48ee))


### Code Refactoring

* use new syntax ([#114](https://github.com/AxeWP/axewp-common/issues/114)) ([31eefb3](https://github.com/AxeWP/axewp-common/commit/31eefb3edb62360425270cabb2434901c284f078))

## [0.4.1](https://github.com/AxeWP/axewp-common/compare/v0.4.0...v0.4.1) (2026-11-30)


### Bug Fixes

* **deps-dev:** bump @graphql-inspector/cli ([#84](https://github.com/AxeWP/axewp-common/issues/84)) ([bbd0fb2](https://github.com/AxeWP/axewp-common/commit/bbd0fb244c772076d8eda0877c5c435995b73f0a))
* **deps-dev:** bump @wordpress/env from 11.17.0 to 12.0.0 ([#93](https://github.com/AxeWP/axewp-common/issues/93)) ([7745091](https://github.com/AxeWP/axewp-common/commit/7745091f940f5fd4b426d11371a4201bf9ba8674))
* **deps-dev:** bump @wordpress/prettier-config from 4.57.0 to 5.0.0 ([#94](https://github.com/AxeWP/axewp-common/issues/94)) ([6e8e239](https://github.com/AxeWP/axewp-common/commit/6e8e239f482a93ff03d4df86c52877b5120344c2))
* **deps-dev:** bump fast-uri from 3.1.8 to 3.1.9 ([#81](https://github.com/AxeWP/axewp-common/issues/81)) ([9b4bc35](https://github.com/AxeWP/axewp-common/commit/9b4bc35b64d6f1601619c2204776dc9734fa4e5e))
* **deps-dev:** bump fast-xml-parser from 5.11.2 to 5.12.0 ([#87](https://github.com/AxeWP/axewp-common/issues/87)) ([9f5c180](https://github.com/AxeWP/axewp-common/commit/9f5c1806f923b281beb526ffa23703233ecb4e03))
* **deps-dev:** bump fast-xml-parser from 5.12.0 to 5.12.1 ([#88](https://github.com/AxeWP/axewp-common/issues/88)) ([9963554](https://github.com/AxeWP/axewp-common/commit/9963554d886de0288f753ea88156a0a2727b7066))
* **deps-dev:** bump graphql ([#90](https://github.com/AxeWP/axewp-common/issues/90)) ([2e9c9f1](https://github.com/AxeWP/axewp-common/commit/2e9c9f12afb9f7315ab51304b38dd43e4a2cbe8b))
* **deps-dev:** bump the composer-dev-minor-patch group across 1 directory with 4 updates ([#95](https://github.com/AxeWP/axewp-common/issues/95)) ([2b1cd79](https://github.com/AxeWP/axewp-common/commit/2b1cd79abb280f5ea24cb3838b3e4881ecfa3050))
* **deps-dev:** bump the composer-dev-minor-patch group with 2 updates ([#85](https://github.com/AxeWP/axewp-common/issues/85)) ([453320a](https://github.com/AxeWP/axewp-common/commit/453320a170b08b52448849c5c5220937989ecd07))
* **deps-dev:** bump the composer-dev-minor-patch group with 2 updates ([#89](https://github.com/AxeWP/axewp-common/issues/89)) ([2a87cb9](https://github.com/AxeWP/axewp-common/commit/2a87cb98517cad612be8aa2605b5b269de2b7ab5))
* **deps-dev:** bump the composer-dev-minor-patch group with 3 updates ([#83](https://github.com/AxeWP/axewp-common/issues/83)) ([95ce601](https://github.com/AxeWP/axewp-common/commit/95ce601492c0857ee4a84997b75785cc904edaaa))
* **deps-dev:** bump the npm-dev-minor-patch group with 2 updates ([#92](https://github.com/AxeWP/axewp-common/issues/92)) ([8fd269c](https://github.com/AxeWP/axewp-common/commit/8fd269cff1ea5c2598e4ff202e7b1398d8248a1a))


### Miscellaneous Chores

* **ci:** bump amannn/action-semantic-pull-request ([#86](https://github.com/AxeWP/axewp-common/issues/86)) ([72691a5](https://github.com/AxeWP/axewp-common/commit/72691a501eb34191873b179517af67b3844d0abd))
* **ci:** bump amannn/action-semantic-pull-request ([#96](https://github.com/AxeWP/axewp-common/issues/96)) ([a9445d8](https://github.com/AxeWP/axewp-common/commit/a9445d8312e2dae1b49e2e2cedff4c818bfb5970))

## [0.4.0](https://github.com/AxeWP/axewp-common/compare/v0.3.0...v0.4.0) (2026-10-18)


### ⚠ BREAKING CHANGES

* harden encryptor key handling and tidy library internals ([#80](https://github.com/AxeWP/axewp-common/issues/80))

### Bug Fixes

* **deps-dev:** bump @axepress/plugin-infra ([#72](https://github.com/AxeWP/axewp-common/issues/72)) ([496a686](https://github.com/AxeWP/axewp-common/commit/496a686d3270fa74107b82ab41c534e5bc55cc5f))
* **deps-dev:** bump http-cache-semantics from 4.2.0 to 4.3.0 ([#78](https://github.com/AxeWP/axewp-common/issues/78)) ([90b95bb](https://github.com/AxeWP/axewp-common/commit/90b95bb32360b54179aa69807fc92c8f1cc74fb9))
* **deps-dev:** bump lefthook ([#76](https://github.com/AxeWP/axewp-common/issues/76)) ([1c20cc6](https://github.com/AxeWP/axewp-common/commit/1c20cc61129f146af5796b6109675050f4d7686a))
* **deps-dev:** bump the composer-dev-minor-patch group with 2 updates ([#75](https://github.com/AxeWP/axewp-common/issues/75)) ([83ebd6c](https://github.com/AxeWP/axewp-common/commit/83ebd6c8bd885eaefad1cd6814a09292a88b5d8e))
* **deps:** bump brace-expansion ([#74](https://github.com/AxeWP/axewp-common/issues/74)) ([eccb895](https://github.com/AxeWP/axewp-common/commit/eccb895ccda61b502ab04f6e73df5e97e7c50613))
* harden encryptor key handling and tidy library internals ([#80](https://github.com/AxeWP/axewp-common/issues/80)) ([6584827](https://github.com/AxeWP/axewp-common/commit/65848277f3fc8ee795be41f39172a2d6c55b8e67))


### Miscellaneous Chores

* **ci:** bump the github-actions-updates group with 2 updates ([#77](https://github.com/AxeWP/axewp-common/issues/77)) ([7654251](https://github.com/AxeWP/axewp-common/commit/765425190e36a2f5d59bdb3ff700f8324f8fc792))

## [0.3.0](https://github.com/AxeWP/axewp-common/compare/v0.2.0...v0.3.0) (2026-09-28)


### ⚠ BREAKING CHANGES

* refactor AbstractEncryptor for composability

### Features

* refactor AbstractEncryptor for composability ([9a6a709](https://github.com/AxeWP/axewp-common/commit/9a6a70978b1fb17be647521d123664ecbc18d857))

## [0.2.0](https://github.com/AxeWP/axewp-common/compare/v0.1.3...v0.2.0) (2026-09-27)

### ⚠ BREAKING CHANGES

- scope down methods to `protected` ([#68](https://github.com/AxeWP/axewp-common/issues/68))

### Features

- scope down methods to `protected` ([#68](https://github.com/AxeWP/axewp-common/issues/68)) ([d7663cc](https://github.com/AxeWP/axewp-common/commit/d7663ccdf40710a6eefbdade5552b4b1f01fb108))

## [0.1.3](https://github.com/AxeWP/axewp-common/compare/v0.1.2...v0.1.3) (2026-09-27)

### Bug Fixes

- ensure `resolveType` is a closure ([#66](https://github.com/AxeWP/axewp-common/issues/66)) ([d7a1864](https://github.com/AxeWP/axewp-common/commit/d7a1864ec3de6139173c83381894a719a73009bd))

## [0.1.2](https://github.com/AxeWP/axewp-common/compare/v0.1.1...v0.1.2) (2026-09-27)

### Bug Fixes

- **deps-dev:** bump adm-zip from 0.6.0 to 0.6.1 ([#60](https://github.com/AxeWP/axewp-common/issues/60)) ([e35430a](https://github.com/AxeWP/axewp-common/commit/e35430af0c21dd79129fb16f27232edff8560366))
- **deps-dev:** bump fast-uri from 3.1.5 to 3.1.7 ([#57](https://github.com/AxeWP/axewp-common/issues/57)) ([b8d1c1a](https://github.com/AxeWP/axewp-common/commit/b8d1c1ae346ad98415ff4ba6cc6a023221f8e002))
- **deps-dev:** bump lint-staged in the npm-dev-minor-patch group ([#62](https://github.com/AxeWP/axewp-common/issues/62)) ([2f50a8a](https://github.com/AxeWP/axewp-common/commit/2f50a8a6a84d5c2666f48e46cf8c5864c17b20a6))
- **deps-dev:** bump php-stubs/wordpress-stubs ([#58](https://github.com/AxeWP/axewp-common/issues/58)) ([52359ee](https://github.com/AxeWP/axewp-common/commit/52359eeff5f8ead1f1c8317ae07b2527e515c247))
- **deps-dev:** bump the composer-dev-minor-patch group with 2 updates ([#61](https://github.com/AxeWP/axewp-common/issues/61)) ([41ec42d](https://github.com/AxeWP/axewp-common/commit/41ec42da4e2c789e9bfa8d6413928070ee0b4db6))
- **deps-dev:** bump the composer-dev-minor-patch group with 3 updates ([#63](https://github.com/AxeWP/axewp-common/issues/63)) ([410f12d](https://github.com/AxeWP/axewp-common/commit/410f12da6268ef9637af559ca178146d281d803b))
- **deps-dev:** bump the composer-dev-minor-patch group with 4 updates ([#56](https://github.com/AxeWP/axewp-common/issues/56)) ([3e08b25](https://github.com/AxeWP/axewp-common/commit/3e08b25f69f06a5c96a818a5eb7d6d01fb7df657))
- **deps-dev:** bump the npm-dev-minor-patch group with 2 updates ([#55](https://github.com/AxeWP/axewp-common/issues/55)) ([2eba46d](https://github.com/AxeWP/axewp-common/commit/2eba46db20ec395ba634371b207fa8e869d6dc4b))
- **deps-dev:** bump the npm-dev-minor-patch group with 4 updates ([#59](https://github.com/AxeWP/axewp-common/issues/59)) ([10ea0e0](https://github.com/AxeWP/axewp-common/commit/10ea0e0305879b48d26e48f5aab3a5169493723b))
- **deps-dev:** bump the npm-dev-minor-patch group with 4 updates ([#64](https://github.com/AxeWP/axewp-common/issues/64)) ([1adf875](https://github.com/AxeWP/axewp-common/commit/1adf875ed80f7e3745b11f490dcba0ce5d370ee1))
- **deps-dev:** bump wp-phpunit/wp-phpunit ([#54](https://github.com/AxeWP/axewp-common/issues/54)) ([6c125bb](https://github.com/AxeWP/axewp-common/commit/6c125bb052b478205bc551b82a24516c189a24a1))

### Miscellaneous Chores

- **ci:** bump dorny/paths-filter in the github-actions-updates group ([#52](https://github.com/AxeWP/axewp-common/issues/52)) ([ad57e32](https://github.com/AxeWP/axewp-common/commit/ad57e32a436e778804a40a4fd71cf887f179e865))
- update deps and lint ([#65](https://github.com/AxeWP/axewp-common/issues/65)) ([b4521ee](https://github.com/AxeWP/axewp-common/commit/b4521eeffc78025c946c2c7ab715a62f7c3c5729))

## [0.1.1](https://github.com/AxeWP/axewp-common/compare/v0.1.0...v0.1.1) (2026-08-10)

### Bug Fixes

- **deps-dev:** bump fast-uri from 3.1.3 to 3.1.5 ([#47](https://github.com/AxeWP/axewp-common/issues/47)) ([127faf5](https://github.com/AxeWP/axewp-common/commit/127faf5b0870c30b1f6a51952ac8d51a3831fdf7))
- **deps-dev:** bump fast-xml-parser from 5.10.0 to 5.10.1 ([#46](https://github.com/AxeWP/axewp-common/issues/46)) ([b32e9c3](https://github.com/AxeWP/axewp-common/commit/b32e9c37fd59fa57d9cfca95c3f83a5ad53e76a0))
- **deps-dev:** bump lint-staged in the npm-dev-minor-patch group ([#45](https://github.com/AxeWP/axewp-common/issues/45)) ([f66e518](https://github.com/AxeWP/axewp-common/commit/f66e5185523d1849f85435f0f1c1b4620c873b46))
- **deps-dev:** bump the composer-dev-minor-patch group with 3 updates ([#44](https://github.com/AxeWP/axewp-common/issues/44)) ([485b43e](https://github.com/AxeWP/axewp-common/commit/485b43ed4e898b7cd4e257701ce25333ffaf7366))
- **deps-dev:** bump wp-coding-standards/wpcs from 3.4.0 to 3.4.1 ([#49](https://github.com/AxeWP/axewp-common/issues/49)) ([41fdddd](https://github.com/AxeWP/axewp-common/commit/41fdddd8f8b12857330af00ba577846f27cc139b))

### Miscellaneous Chores

- update deps ([#51](https://github.com/AxeWP/axewp-common/issues/51)) ([dba23f9](https://github.com/AxeWP/axewp-common/commit/dba23f9999298387ed69210ff75319db827c52a3))

## [0.1.0](https://github.com/AxeWP/axewp-common/compare/v0.0.1...v0.1.0) (2026-07-21)

### ⚠ BREAKING CHANGES

- backport updates ([#40](https://github.com/AxeWP/axewp-common/issues/40))

### Features

- backport updates ([#40](https://github.com/AxeWP/axewp-common/issues/40)) ([f8d1e6f](https://github.com/AxeWP/axewp-common/commit/f8d1e6f3e037c339afeaf964879582ad5c60586d))
- initial (public) commit ([8212b19](https://github.com/AxeWP/axewp-common/commit/8212b19f84cf63dd4dcb8d4578ba9b227dd9c96d))

### Bug Fixes

- **deps-dev:** bump fast-xml-builder from 1.1.5 to 1.2.0 ([#12](https://github.com/AxeWP/axewp-common/issues/12)) ([18a40d2](https://github.com/AxeWP/axewp-common/commit/18a40d20dd78e5f192e3ca220d70ff96038843d6))
- **deps-dev:** bump fast-xml-parser from 5.5.11 to 5.7.1 ([#6](https://github.com/AxeWP/axewp-common/issues/6)) ([0460c26](https://github.com/AxeWP/axewp-common/commit/0460c261188e997ec78bd8e6fe9f74313486da22))
- **deps-dev:** bump lefthook in the npm-dev-minor-patch group ([#39](https://github.com/AxeWP/axewp-common/issues/39)) ([0cbe004](https://github.com/AxeWP/axewp-common/commit/0cbe004b85fbf8f6e08e721eec1f1e89a316a109))
- **deps-dev:** bump lint-staged from 16.4.0 to 17.0.5 ([#28](https://github.com/AxeWP/axewp-common/issues/28)) ([87780c8](https://github.com/AxeWP/axewp-common/commit/87780c8d878db237a1ba9cef00647f4de4bcc136))
- **deps-dev:** bump lint-staged in the npm-dev-minor-patch group ([#31](https://github.com/AxeWP/axewp-common/issues/31)) ([de838ff](https://github.com/AxeWP/axewp-common/commit/de838fff3a4778d7f38728a45a1531504efb16a9))
- **deps-dev:** bump phpstan/phpstan ([#11](https://github.com/AxeWP/axewp-common/issues/11)) ([ada1539](https://github.com/AxeWP/axewp-common/commit/ada15391b9666b2f64a7da286271b18001c7c54c))
- **deps-dev:** bump phpstan/phpstan ([#13](https://github.com/AxeWP/axewp-common/issues/13)) ([1220ad7](https://github.com/AxeWP/axewp-common/commit/1220ad7534eaa468fddef0d0baad3ad4363a04d3))
- **deps-dev:** bump phpstan/phpstan ([#18](https://github.com/AxeWP/axewp-common/issues/18)) ([191d0f4](https://github.com/AxeWP/axewp-common/commit/191d0f4f95bfed13af16834c486dec5e18b6282e))
- **deps-dev:** bump phpstan/phpstan ([#21](https://github.com/AxeWP/axewp-common/issues/21)) ([488a9cf](https://github.com/AxeWP/axewp-common/commit/488a9cf88f06dae02ebfc22d8541d9e3af946066))
- **deps-dev:** bump phpstan/phpstan ([#26](https://github.com/AxeWP/axewp-common/issues/26)) ([155bc53](https://github.com/AxeWP/axewp-common/commit/155bc53b781d072f25bdf8ded83980eca93e4609))
- **deps-dev:** bump phpstan/phpstan ([#4](https://github.com/AxeWP/axewp-common/issues/4)) ([6e6cd05](https://github.com/AxeWP/axewp-common/commit/6e6cd050b85fc24430f70444cfd8e5ce5f92aece))
- **deps-dev:** bump phpstan/phpstan ([#7](https://github.com/AxeWP/axewp-common/issues/7)) ([aa279e7](https://github.com/AxeWP/axewp-common/commit/aa279e7733b5bab6dba972401d48241e1fe81654))
- **deps-dev:** bump phpstan/phpstan-phpunit ([#33](https://github.com/AxeWP/axewp-common/issues/33)) ([b49681c](https://github.com/AxeWP/axewp-common/commit/b49681cca50fd72d4ed5ccb87087a503bfb9e118))
- **deps-dev:** bump phpstan/phpstan-phpunit ([#36](https://github.com/AxeWP/axewp-common/issues/36)) ([fc7a6b6](https://github.com/AxeWP/axewp-common/commit/fc7a6b6a262c383896675b6a30f953d2a2d023e8))
- **deps-dev:** bump simple-git from 3.35.2 to 3.36.0 ([#15](https://github.com/AxeWP/axewp-common/issues/15)) ([4db656b](https://github.com/AxeWP/axewp-common/commit/4db656b4d0221467699cfef1e8b54d254ccc838a))
- **deps-dev:** bump the npm-dev-minor-patch group across 1 directory with 3 updates ([#24](https://github.com/AxeWP/axewp-common/issues/24)) ([916cd00](https://github.com/AxeWP/axewp-common/commit/916cd00c221213e8e60b23ec28786f2d79b27c25))
- **deps-dev:** bump the npm-dev-minor-patch group across 1 directory with 3 updates ([#32](https://github.com/AxeWP/axewp-common/issues/32)) ([786a180](https://github.com/AxeWP/axewp-common/commit/786a180a9d9c714f3c62e2d6476e22821103d4e4))
- **deps-dev:** bump the npm-dev-minor-patch group with 2 updates ([#14](https://github.com/AxeWP/axewp-common/issues/14)) ([f49119b](https://github.com/AxeWP/axewp-common/commit/f49119b552ccd3799c3d579b046559d377329b8b))
- **deps-dev:** bump the npm-dev-minor-patch group with 2 updates ([#19](https://github.com/AxeWP/axewp-common/issues/19)) ([ecb5c92](https://github.com/AxeWP/axewp-common/commit/ecb5c92c1af59a23a29e941d9a5b40296c3c8591))
- **deps-dev:** bump the npm-dev-minor-patch group with 2 updates ([#27](https://github.com/AxeWP/axewp-common/issues/27)) ([9fe890f](https://github.com/AxeWP/axewp-common/commit/9fe890ffd5db03eced3d53085f71b17863e05088))
- **deps-dev:** bump the npm-dev-minor-patch group with 3 updates ([#9](https://github.com/AxeWP/axewp-common/issues/9)) ([82ebe74](https://github.com/AxeWP/axewp-common/commit/82ebe7478977b96fb309b98750f395ca8d5c5dee))
- **deps-dev:** bump tmp from 0.2.5 to 0.2.7 ([#20](https://github.com/AxeWP/axewp-common/issues/20)) ([a010786](https://github.com/AxeWP/axewp-common/commit/a0107868dcf58b4d8f18c29e6a685846d342000e))
- **deps-dev:** bump wp-phpunit/wp-phpunit ([#37](https://github.com/AxeWP/axewp-common/issues/37)) ([73716a8](https://github.com/AxeWP/axewp-common/commit/73716a86c3da818003e4a79f093f652e6e30645e))
- **deps-dev:** bump wp-phpunit/wp-phpunit from 6.9.4 to 7.0.0 ([#29](https://github.com/AxeWP/axewp-common/issues/29)) ([7dd1154](https://github.com/AxeWP/axewp-common/commit/7dd1154ed0793bbb7256d658ec8f4c6e640218f4))
- **deps:** bump qs and @wp-playground/cli ([#35](https://github.com/AxeWP/axewp-common/issues/35)) ([1427a27](https://github.com/AxeWP/axewp-common/commit/1427a2732c61f09ca918ee4e1adeadc68a0d264d))

### Miscellaneous Chores

- **ci:** bump actions/checkout in the github-actions-updates group ([#30](https://github.com/AxeWP/axewp-common/issues/30)) ([1b588b4](https://github.com/AxeWP/axewp-common/commit/1b588b437a9c995cb9b17948bd74a0f9324ff226))
- **ci:** bump actions/setup-node in the github-actions-updates group ([#5](https://github.com/AxeWP/axewp-common/issues/5)) ([29f3967](https://github.com/AxeWP/axewp-common/commit/29f396722c1a16678284f30d6f2fa5241b648652))
- **ci:** bump dorny/paths-filter in the github-actions-updates group ([#34](https://github.com/AxeWP/axewp-common/issues/34)) ([06f1f3a](https://github.com/AxeWP/axewp-common/commit/06f1f3ae8daed9e900d69e059dd9ae49dec3f742))
- **ci:** bump googleapis/release-please-action ([0c274e4](https://github.com/AxeWP/axewp-common/commit/0c274e47f093e0455963710b3d81a7f9bbe869ad))
- **ci:** bump googleapis/release-please-action ([#8](https://github.com/AxeWP/axewp-common/issues/8)) ([26baba4](https://github.com/AxeWP/axewp-common/commit/26baba4369da32716cfe11d6b05829be4d549330))
- **ci:** bump googleapis/release-please-action from 4.4.0 to 4.4.1 in the github-actions-updates group ([36b0f7e](https://github.com/AxeWP/axewp-common/commit/36b0f7e1c4f7536f120cc24c441722e9f9fed3bc))
- **ci:** bump shivammathur/setup-php ([#25](https://github.com/AxeWP/axewp-common/issues/25)) ([f972d10](https://github.com/AxeWP/axewp-common/commit/f972d102473042d0e5db3e6270388788ff3b93ed))
- **ci:** bump the github-actions-updates group across 1 directory with 2 updates ([#22](https://github.com/AxeWP/axewp-common/issues/22)) ([ff9331e](https://github.com/AxeWP/axewp-common/commit/ff9331efc4b0a96316bd0656465ba00d5d9bc713))
- **ci:** bump the github-actions-updates group with 2 updates ([#38](https://github.com/AxeWP/axewp-common/issues/38)) ([069579d](https://github.com/AxeWP/axewp-common/commit/069579d31ce619b6b09803824bbdea143d63de78))

## [Unreleased] - TBD
