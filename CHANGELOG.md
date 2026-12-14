# Changelog

## [6.46.3](https://github.com/pressbooks/pressbooks/compare/6.46.2...6.46.3) (2026-12-14)


### Bug Fixes

* harden XML parsing when importing DOCX and ODT files ([#4634](https://github.com/pressbooks/pressbooks/issues/4634)) ([c9cada0](https://github.com/pressbooks/pressbooks/commit/c9cada091ac9bd890f5e43fb40a9a2b713e58637))

## [6.46.2](https://github.com/pressbooks/pressbooks/compare/6.46.1...6.46.2) (2026-11-25)


### Bug Fixes

* let PressbooksBot through robots.txt ([#4630](https://github.com/pressbooks/pressbooks/issues/4630)) ([ce20208](https://github.com/pressbooks/pressbooks/commit/ce20208bd77e11264c00650fed84cecfe4197573))

## [6.46.1](https://github.com/pressbooks/pressbooks/compare/6.46.0...6.46.1) (2026-11-18)


### Chores

* bump WP to 7.1.5 ([#4627](https://github.com/pressbooks/pressbooks/issues/4627)) ([a171bdd](https://github.com/pressbooks/pressbooks/commit/a171bddae8d68c485abdd179e2fdd55b2c3eddb9))
* **deps:** upgrade illuminate packages to ^13.0 ([#4626](https://github.com/pressbooks/pressbooks/issues/4626)) ([7d31a4d](https://github.com/pressbooks/pressbooks/commit/7d31a4d3d939cf14e24879287d8c1d6e14c42be6))
* **i18n:** update POT file for translations ([#4621](https://github.com/pressbooks/pressbooks/issues/4621)) ([76b2971](https://github.com/pressbooks/pressbooks/commit/76b297195b549703c967979ebc67d199ae219fdf))
* **l10n:** update languages ([#4622](https://github.com/pressbooks/pressbooks/issues/4622)) ([436a583](https://github.com/pressbooks/pressbooks/commit/436a583db6455dd8763d49a0a544ea9b5f808bad))
* update POT file for translations ([76b2971](https://github.com/pressbooks/pressbooks/commit/76b297195b549703c967979ebc67d199ae219fdf))

## [6.46.0](https://github.com/pressbooks/pressbooks/compare/6.45.9...6.46.0) (2026-11-10)


### Features

* apply fr_CA wp core language translation for users strings ([#4616](https://github.com/pressbooks/pressbooks/issues/4616)) ([6d0d258](https://github.com/pressbooks/pressbooks/commit/6d0d258f3597e279efeca31cb4e1853946337bb6))
* apply fr_ca wp core language translation strings ([6d0d258](https://github.com/pressbooks/pressbooks/commit/6d0d258f3597e279efeca31cb4e1853946337bb6))


### Bug Fixes

* say "book" in role dropdown and translate Collaborator role ([#4617](https://github.com/pressbooks/pressbooks/issues/4617)) ([2d2e02a](https://github.com/pressbooks/pressbooks/commit/2d2e02aaa4b29d1d6cf21140a62dd5044f3c94ef)), closes [#4599](https://github.com/pressbooks/pressbooks/issues/4599)
* update bundled H5P core to 1.28 to match the H5P plugin ([#4598](https://github.com/pressbooks/pressbooks/issues/4598)) ([f10be08](https://github.com/pressbooks/pressbooks/commit/f10be08793d0db3a2d7c08e2737b3a9667463929))


### Chores

* **i18n:** update POT file for translations ([#4607](https://github.com/pressbooks/pressbooks/issues/4607)) ([361ee49](https://github.com/pressbooks/pressbooks/commit/361ee496dd5170c41dfb3dbf3aaa8518ae72ac62))
* **i18n:** update POT file for translations ([#4619](https://github.com/pressbooks/pressbooks/issues/4619)) ([e10e314](https://github.com/pressbooks/pressbooks/commit/e10e31479e408a22a603223ae20112952b08328d))
* **l10n:** update languages ([#4565](https://github.com/pressbooks/pressbooks/issues/4565)) ([803a225](https://github.com/pressbooks/pressbooks/commit/803a22535d5ff01a7c6ff819232324569f1fa1ea))
* **l10n:** update languages ([#4620](https://github.com/pressbooks/pressbooks/issues/4620)) ([e87989f](https://github.com/pressbooks/pressbooks/commit/e87989fcd688a784454b5456f9993a4e23bbe2a3))
* update POT file for translations ([e10e314](https://github.com/pressbooks/pressbooks/commit/e10e31479e408a22a603223ae20112952b08328d))

## [6.45.9](https://github.com/pressbooks/pressbooks/compare/6.45.8...6.45.9) (2026-10-29)


### Bug Fixes

* block network managers from network plugin management ([#4608](https://github.com/pressbooks/pressbooks/issues/4608)) ([60bed1e](https://github.com/pressbooks/pressbooks/commit/60bed1e8c491400ea1d0da6d9023606bf61a73cb))

## [6.45.8](https://github.com/pressbooks/pressbooks/compare/6.45.7...6.45.8) (2026-10-28)


### Chores

* bump WP to 7.1.4 ([#4605](https://github.com/pressbooks/pressbooks/issues/4605)) ([a4a0724](https://github.com/pressbooks/pressbooks/commit/a4a072433e8e7e7ef8c6fb437bf7ad8714a13230))
* **i18n:** update POT file for translations ([#4500](https://github.com/pressbooks/pressbooks/issues/4500)) ([370bca9](https://github.com/pressbooks/pressbooks/commit/370bca955547da76718e63d626e037a21fecb680))

## [6.45.7](https://github.com/pressbooks/pressbooks/compare/6.45.6...6.45.7) (2026-10-07)


### Chores

* bump WP to 7.1.3 ([#4596](https://github.com/pressbooks/pressbooks/issues/4596)) ([5c2e77d](https://github.com/pressbooks/pressbooks/commit/5c2e77d2214024d6740d00536413b97fb84f07dd))

## [6.45.6](https://github.com/pressbooks/pressbooks/compare/6.45.5...6.45.6) (2026-10-07)


### Bug Fixes

* escape double quotes in chapter title attributes ([#4592](https://github.com/pressbooks/pressbooks/issues/4592)) ([7cd9fed](https://github.com/pressbooks/pressbooks/commit/7cd9fed00d660356822ac0cac56070e54a345e6d))
* prevent H5P.MathDisplay from loading MathJax twice (temporary mitigation) ([#4595](https://github.com/pressbooks/pressbooks/issues/4595)) ([9316a55](https://github.com/pressbooks/pressbooks/commit/9316a557e13c34edb48a0ff910c5e16ff6838c49))
* restore restricted-access indicator in network managers list ([#4591](https://github.com/pressbooks/pressbooks/issues/4591)) ([63b97b9](https://github.com/pressbooks/pressbooks/commit/63b97b90f6e8b9b7bbbd1d4eea5bcb88336c251d))
* wrap strings for translation ([#4464](https://github.com/pressbooks/pressbooks/issues/4464)) ([8eed66e](https://github.com/pressbooks/pressbooks/commit/8eed66ee08919dd895dad72bb5171b2d7e5e4155))


### Chores

* automate WordPress version bumps ([#4584](https://github.com/pressbooks/pressbooks/issues/4584)) ([8338efa](https://github.com/pressbooks/pressbooks/commit/8338efa966fedabd84c5e75f24ab269c0226782b))
* remove dead Iris color picker patches ([#4594](https://github.com/pressbooks/pressbooks/issues/4594)) ([4ee37c8](https://github.com/pressbooks/pressbooks/commit/4ee37c843859b87cace7543ddc0e8ab6c5ae7335))

## [6.45.5](https://github.com/pressbooks/pressbooks/compare/6.45.4...6.45.5) (2026-09-29)


### Bug Fixes

* clarify Custom Styles editor instructions ([#4588](https://github.com/pressbooks/pressbooks/issues/4588)) ([495083b](https://github.com/pressbooks/pressbooks/commit/495083bb5af88f62518e27d76486b35bd26a189e))
* escape keyboard trap on Custom Styles CodeMirror editors ([#4586](https://github.com/pressbooks/pressbooks/issues/4586)) ([0c89aec](https://github.com/pressbooks/pressbooks/commit/0c89aec24edf9f7fea31b4b44b7fac1bd4da5bc2))
* preserve $ sign in Word footnotes and skip paragraph-mark formatting ([#4585](https://github.com/pressbooks/pressbooks/issues/4585)) ([5b35f79](https://github.com/pressbooks/pressbooks/commit/5b35f794b5a6e831fb82148e812e710dbb642b59))

## [6.45.4](https://github.com/pressbooks/pressbooks/compare/6.45.3...6.45.4) (2026-09-23)


### Chores

* bump WP 7.1.2 ([#4582](https://github.com/pressbooks/pressbooks/issues/4582)) ([1df76b1](https://github.com/pressbooks/pressbooks/commit/1df76b1e27c8e2d3810c98f5ffd6e4034b7e48ed))

## [6.45.3](https://github.com/pressbooks/pressbooks/compare/6.45.2...6.45.3) (2026-09-22)


### Bug Fixes

* add lang attributes to EPUB toc.xhtml ([#4570](https://github.com/pressbooks/pressbooks/issues/4570)) ([89ee45a](https://github.com/pressbooks/pressbooks/commit/89ee45a14e1595f38833a2ff2b6da9fc13f63092)), closes [#4444](https://github.com/pressbooks/pressbooks/issues/4444)
* gtag and h5p.video script conflict ([#4576](https://github.com/pressbooks/pressbooks/issues/4576)) ([74a72a0](https://github.com/pressbooks/pressbooks/commit/74a72a00274e2c78425c12b05c9934b088ba47c3))
* remove fudge factor ([#4575](https://github.com/pressbooks/pressbooks/issues/4575)) ([fe0b24b](https://github.com/pressbooks/pressbooks/commit/fe0b24b7acfa257c60ed7f24b02b2269c8cb39db))
* restrict Network Settings page for network managers ([#4573](https://github.com/pressbooks/pressbooks/issues/4573)) ([a5581a9](https://github.com/pressbooks/pressbooks/commit/a5581a9d2c4be1ec1f1fbe0cd06492cae7736112))


### Chores

* adding  to the debug output for images with problems ([#4555](https://github.com/pressbooks/pressbooks/issues/4555)) ([a259c2f](https://github.com/pressbooks/pressbooks/commit/a259c2f07380b2631883a48aa843225b772d5620))
* bump WP 7.0.6 ([#4581](https://github.com/pressbooks/pressbooks/issues/4581)) ([f63557b](https://github.com/pressbooks/pressbooks/commit/f63557bba49ee4db7877e0c99acac5fe7e37eb68))
* change Saint Mary's, change LSU New Orleans, add Cégep Garneau ([#4580](https://github.com/pressbooks/pressbooks/issues/4580)) ([93db740](https://github.com/pressbooks/pressbooks/commit/93db740ecc4bcdeaab53266e19be45505f121380))

## [6.45.2](https://github.com/pressbooks/pressbooks/compare/6.45.1...6.45.2) (2026-08-19)


### Bug Fixes

* epub validation error display ([#4556](https://github.com/pressbooks/pressbooks/issues/4556)) ([5b38975](https://github.com/pressbooks/pressbooks/commit/5b38975f7bab7b719f2949ea174dee87d8cdf08c))
* race condition showing 'No chapters were selected' on import ([#4559](https://github.com/pressbooks/pressbooks/issues/4559)) ([b5ce9b6](https://github.com/pressbooks/pressbooks/commit/b5ce9b690666a55e7a8dbde0c202c3043952652b))


### Chores

* disallow everything for development and staging environments ([#4557](https://github.com/pressbooks/pressbooks/issues/4557)) ([afed86a](https://github.com/pressbooks/pressbooks/commit/afed86a4a1119b9d111b1ae068df7656db1b3aa6))

## [6.45.1](https://github.com/pressbooks/pressbooks/compare/6.45.0...6.45.1) (2026-08-12)


### Bug Fixes

* image and attachment id consistency during cloning ([#4551](https://github.com/pressbooks/pressbooks/issues/4551)) ([e0f5129](https://github.com/pressbooks/pressbooks/commit/e0f5129c2b015d4e5a470b06363669c2a371e6db))


### Chores

* bump wp version to 7.0.4 ([#4554](https://github.com/pressbooks/pressbooks/issues/4554)) ([b761263](https://github.com/pressbooks/pressbooks/commit/b76126366c5c42357581b38501d363c1416b11d3))

## [6.45.0](https://github.com/pressbooks/pressbooks/compare/6.44.1...6.45.0) (2026-08-11)


### Features

* WP 7.x support ([#4541](https://github.com/pressbooks/pressbooks/issues/4541)) ([4344826](https://github.com/pressbooks/pressbooks/commit/4344826cad5dd701b0c6e6a47bff5006f5494fc0))


### Bug Fixes

* stored XSS in built-in shortcodes ([#4550](https://github.com/pressbooks/pressbooks/issues/4550)) ([e83cd8b](https://github.com/pressbooks/pressbooks/commit/e83cd8bfa9e0191addf710539d49c4d8fced1cf9))


### Chores

* bump coding-standards ([#4549](https://github.com/pressbooks/pressbooks/issues/4549)) ([d78b232](https://github.com/pressbooks/pressbooks/commit/d78b2327a207eecd53b767c00f20bc9feaf2b34e))
* updating the WordPress version to address security issues ([#4547](https://github.com/pressbooks/pressbooks/issues/4547)) ([41e0763](https://github.com/pressbooks/pressbooks/commit/41e0763ac729d1bd735ed861489fa31d741f4556))

## [6.44.1](https://github.com/pressbooks/pressbooks/compare/6.44.0...6.44.1) (2026-08-06)


### Bug Fixes

* orphan http_import url handler and cleanup ([#4544](https://github.com/pressbooks/pressbooks/issues/4544)) ([5f3b1c8](https://github.com/pressbooks/pressbooks/commit/5f3b1c81e3dd5c0dd83ec35f3b620d1d9b86f16a))


### Chores

* **l10n:** update languages ([#4543](https://github.com/pressbooks/pressbooks/issues/4543)) ([24d60ca](https://github.com/pressbooks/pressbooks/commit/24d60ca777bfffbd1f5ea1c0d52c0a9a7a0a022e))

## [6.44.0](https://github.com/pressbooks/pressbooks/compare/6.43.0...6.44.0) (2026-08-05)


### Features

* bot crawling endpoints ([#4531](https://github.com/pressbooks/pressbooks/issues/4531)) ([ac4ffbf](https://github.com/pressbooks/pressbooks/commit/ac4ffbfae3d189622470e7f25ec202dc5d60a2a5))
* google docs import ([#4432](https://github.com/pressbooks/pressbooks/issues/4432)) ([9b64465](https://github.com/pressbooks/pressbooks/commit/9b6446509c8ceb939b2b5e9e17cab173e28d504e))


### Bug Fixes

* use correct sitemap url ([#4540](https://github.com/pressbooks/pressbooks/issues/4540)) ([616ef3e](https://github.com/pressbooks/pressbooks/commit/616ef3e1e0d3bd546ac6d0410138a7ea700ee374))
* z-index google docs picker dialog ([#4538](https://github.com/pressbooks/pressbooks/issues/4538)) ([123fd96](https://github.com/pressbooks/pressbooks/commit/123fd966843ef6be8fd7119fa8b2af071eb4358a))


### Chores

* **l10n:** update languages ([#4514](https://github.com/pressbooks/pressbooks/issues/4514)) ([66b9646](https://github.com/pressbooks/pressbooks/commit/66b96468eb8bd33feef743e86d403f24cc39968d))

## [6.43.0](https://github.com/pressbooks/pressbooks/compare/6.42.3...6.43.0) (2026-07-22)


### Features

* add crawler filter and pressbooks_tracking schema changes ([#4527](https://github.com/pressbooks/pressbooks/issues/4527)) ([e48ff8a](https://github.com/pressbooks/pressbooks/commit/e48ff8ab161cbc9cdfdb5307f48ac0b6eed85fe8))
* canonical network title ([#4528](https://github.com/pressbooks/pressbooks/issues/4528)) ([4decfb8](https://github.com/pressbooks/pressbooks/commit/4decfb8f7e8c72a89e9bb1a306058537400e84c9))
* cloning hooks and removing candela citations handler ([#4522](https://github.com/pressbooks/pressbooks/issues/4522)) ([194c093](https://github.com/pressbooks/pressbooks/commit/194c093a920d5b2e57bac0871b14495b85952452))


### Bug Fixes

* updating the README.md to reflect the recommended WordPress version ([#4529](https://github.com/pressbooks/pressbooks/issues/4529)) ([3785dda](https://github.com/pressbooks/pressbooks/commit/3785dda1ad00b81d9dcc69a890ac3ee64b02dca9))


### Chores

* bump dependencies ([#4525](https://github.com/pressbooks/pressbooks/issues/4525)) ([9ddf4d5](https://github.com/pressbooks/pressbooks/commit/9ddf4d515defb93c5a1580b27e099f40dee2cbc1))
* php 8.4 compat  ([#4412](https://github.com/pressbooks/pressbooks/issues/4412)) ([c29d5b4](https://github.com/pressbooks/pressbooks/commit/c29d5b483c8d9a1b33f282b83365587b939e5701))

## [6.42.3](https://github.com/pressbooks/pressbooks/compare/6.42.2...6.42.3) (2026-07-15)


### Bug Fixes

* correct activation page login URL ([#4519](https://github.com/pressbooks/pressbooks/issues/4519)) ([8261cbd](https://github.com/pressbooks/pressbooks/commit/8261cbd845af40c8fa010b26528c853b9709aa0d))
* global duet datepicker for proper enqueue ([#4513](https://github.com/pressbooks/pressbooks/issues/4513)) ([f2d9533](https://github.com/pressbooks/pressbooks/commit/f2d953327940b36e95c4a728873a312b6e64e9ec))


### Chores

* consolidate network managers helper ([#4517](https://github.com/pressbooks/pressbooks/issues/4517)) ([0a86d4e](https://github.com/pressbooks/pressbooks/commit/0a86d4ef17a8014f1a010449c2317a3c9fe374b7))
* update label for GA setting ([#4521](https://github.com/pressbooks/pressbooks/issues/4521)) ([b467cf6](https://github.com/pressbooks/pressbooks/commit/b467cf694a9e4980d4ee12a4bb86bf9dba952b5f))

## [6.42.2](https://github.com/pressbooks/pressbooks/compare/6.42.1...6.42.2) (2026-07-07)


### Bug Fixes

* fall back to editors for copyright when book has no authors ([#4508](https://github.com/pressbooks/pressbooks/issues/4508)) ([88d74c9](https://github.com/pressbooks/pressbooks/commit/88d74c9edb24dde26f1732b1ecdd76f30ebbd495))
* keep reset URL in password reset email when no IP line is present ([#4507](https://github.com/pressbooks/pressbooks/issues/4507)) ([6c54070](https://github.com/pressbooks/pressbooks/commit/6c54070932d743ed1809439a4fc054f7eea870db)), closes [#4469](https://github.com/pressbooks/pressbooks/issues/4469)


### Chores

* add institution HfH in Switzerland ([#4511](https://github.com/pressbooks/pressbooks/issues/4511)) ([9cefd7c](https://github.com/pressbooks/pressbooks/commit/9cefd7c33609d901e1d1f8b9e72f209450f91c7f))
* add institution HfH Interkantonale Hochschule für Heilpädagogik in Switzerland ([9cefd7c](https://github.com/pressbooks/pressbooks/commit/9cefd7c33609d901e1d1f8b9e72f209450f91c7f))
* **l10n:** update languages ([#4494](https://github.com/pressbooks/pressbooks/issues/4494)) ([b2181b6](https://github.com/pressbooks/pressbooks/commit/b2181b60cdbb576de99ca2586b631576cb9ad7a8))
* removing SaxonHE requirements and tests ([#4501](https://github.com/pressbooks/pressbooks/issues/4501)) ([b0b4969](https://github.com/pressbooks/pressbooks/commit/b0b4969deb149844758ddb1960816ef189f97fb1))

## [6.42.1](https://github.com/pressbooks/pressbooks/compare/6.42.0...6.42.1) (2026-06-11)


### Bug Fixes

* debounce algolia search ([#4490](https://github.com/pressbooks/pressbooks/issues/4490)) ([a90ab33](https://github.com/pressbooks/pressbooks/commit/a90ab3363dfbc1586a3fccfaaea5038ef8df1c1f))
* hook correctness & escape site name for XHTML exports ([#4485](https://github.com/pressbooks/pressbooks/issues/4485)) ([e3309d3](https://github.com/pressbooks/pressbooks/commit/e3309d3ab8ead831177cece3ebfe4d9ada7596eb))


### Chores

* **i18n:** update POT file for translations ([#4388](https://github.com/pressbooks/pressbooks/issues/4388)) ([042bc13](https://github.com/pressbooks/pressbooks/commit/042bc131f89f81b06d874fd37236cfc0c03300b3))
* **l10n:** update languages ([#4393](https://github.com/pressbooks/pressbooks/issues/4393)) ([cfc6d11](https://github.com/pressbooks/pressbooks/commit/cfc6d11a3084945e0974e44703fb9b32903d0662))

## [6.42.0](https://github.com/pressbooks/pressbooks/compare/6.41.0...6.42.0) (2026-06-04)


### Features

* add second PDF preview option ([#4344](https://github.com/pressbooks/pressbooks/issues/4344)) ([#4394](https://github.com/pressbooks/pressbooks/issues/4394)) ([bd06639](https://github.com/pressbooks/pressbooks/commit/bd066398e562949d3e9d0797c77a10686221414a))
* announce progress bar progress (resolves [#3718](https://github.com/pressbooks/pressbooks/issues/3718)) ([#4460](https://github.com/pressbooks/pressbooks/issues/4460)) ([4ef0ff4](https://github.com/pressbooks/pressbooks/commit/4ef0ff44e90e41a1968948cfd121cbd5c515c2eb))
* use provided alt text for contributor pictures ([#4459](https://github.com/pressbooks/pressbooks/issues/4459)) ([783bac7](https://github.com/pressbooks/pressbooks/commit/783bac722ac929de3b7738e7036ed95cfd5a0357))


### Bug Fixes

* include src/js assets for distribution ([#4480](https://github.com/pressbooks/pressbooks/issues/4480)) ([845d07e](https://github.com/pressbooks/pressbooks/commit/845d07ed2f25eb13d1cde8e89f38ef807d9e9792))
* resolve display issue with admin bar View link ([#4456](https://github.com/pressbooks/pressbooks/issues/4456)) ([0fc8465](https://github.com/pressbooks/pressbooks/commit/0fc8465e71ee10ed65d8737b81faf09fbc2bf8ce))


### Chores

* change institution 'University of Adelaide' to 'Adelaide University' ([45aa7f2](https://github.com/pressbooks/pressbooks/commit/45aa7f295a57d4fc0f2c14f839fa0c1c3a0a2b56))
* change institution name Adelaide ([#4471](https://github.com/pressbooks/pressbooks/issues/4471)) ([45aa7f2](https://github.com/pressbooks/pressbooks/commit/45aa7f295a57d4fc0f2c14f839fa0c1c3a0a2b56))

## [6.41.0](https://github.com/pressbooks/pressbooks/compare/6.40.0...6.41.0) (2026-05-12)


### Features

* prince 16 support ([#4428](https://github.com/pressbooks/pressbooks/issues/4428)) ([51c412d](https://github.com/pressbooks/pressbooks/commit/51c412dab377dbe4c03957730c36e74448bcc5a2))


### Bug Fixes

* consider parts post content for word counting ([#4453](https://github.com/pressbooks/pressbooks/issues/4453)) ([d3f6964](https://github.com/pressbooks/pressbooks/commit/d3f69641310ea14919438558237a6d71b370c561))

## [6.40.0](https://github.com/pressbooks/pressbooks/compare/6.39.3...6.40.0) (2026-05-05)


### Features

* add hooks when network managers are added or removed ([#4347](https://github.com/pressbooks/pressbooks/issues/4347)) ([d3fd14e](https://github.com/pressbooks/pressbooks/commit/d3fd14e7e9220ac2bb5ca6e2c755b429c5874272))


### Bug Fixes

* cover generator js enqueue ([#4441](https://github.com/pressbooks/pressbooks/issues/4441)) ([4ad2287](https://github.com/pressbooks/pressbooks/commit/4ad22872e9042b342d65af381fd31ec3ebe02f3e))

## [6.39.3](https://github.com/pressbooks/pressbooks/compare/6.39.2...6.39.3) (2026-04-28)


### Chores

* remove ip message from reset password email ([#4435](https://github.com/pressbooks/pressbooks/issues/4435)) ([d2726c1](https://github.com/pressbooks/pressbooks/commit/d2726c149a164c13bd05212ec5ec2a86fd317e1f))

## [6.39.2](https://github.com/pressbooks/pressbooks/compare/6.39.1...6.39.2) (2026-04-15)


### Bug Fixes

* allow book's users to see archived private books ([#4425](https://github.com/pressbooks/pressbooks/issues/4425)) ([d54c577](https://github.com/pressbooks/pressbooks/commit/d54c577062a83b939e87214e857102cabf8d411c))
* mathjax \div regression ([#4423](https://github.com/pressbooks/pressbooks/issues/4423)) ([75b04c1](https://github.com/pressbooks/pressbooks/commit/75b04c15e5a0835c9a64c92f4d6d27a937df71dc))

## [6.39.1](https://github.com/pressbooks/pressbooks/compare/6.39.0...6.39.1) (2026-04-09)


### Chores

* improve single delimiter settings page instructions ([#4419](https://github.com/pressbooks/pressbooks/issues/4419)) ([f7636b4](https://github.com/pressbooks/pressbooks/commit/f7636b41393891a6116b82341d3e7bc09606008b))

## [6.39.0](https://github.com/pressbooks/pressbooks/compare/6.38.0...6.39.0) (2026-04-07)


### Features

* allow single dollar delimiters ([#4415](https://github.com/pressbooks/pressbooks/issues/4415)) ([d094046](https://github.com/pressbooks/pressbooks/commit/d09404681f471b419ca43804f8b36a11c6242cc9))


### Bug Fixes

* language attributes display on PDF ([#4414](https://github.com/pressbooks/pressbooks/issues/4414)) ([f38b75e](https://github.com/pressbooks/pressbooks/commit/f38b75e552c5c66bfd7870f96e4cda8dbeaa7890))
* restore native WordPress jquery functionality for submenu items ([#4187](https://github.com/pressbooks/pressbooks/issues/4187)) ([#4396](https://github.com/pressbooks/pressbooks/issues/4396)) ([aeab279](https://github.com/pressbooks/pressbooks/commit/aeab2790247a2af3bbf06f08e9c676f215493213))
* stats analytics submenu highlight ([#4408](https://github.com/pressbooks/pressbooks/issues/4408)) ([c123c13](https://github.com/pressbooks/pressbooks/commit/c123c13b04df0a93b9b3259fd0446841c974b68b))
* store export pins as options instead of transients ([#4411](https://github.com/pressbooks/pressbooks/issues/4411)) ([ffb0dd8](https://github.com/pressbooks/pressbooks/commit/ffb0dd89516837da5fbcab9accb69f72b61f1d1d))


### Chores

* remove user activation keys menu (plugin deprecation) ([#4413](https://github.com/pressbooks/pressbooks/issues/4413)) ([0610615](https://github.com/pressbooks/pressbooks/commit/06106150efd6639b2d551dd80d55fd31c25fb60a))

## [6.38.0](https://github.com/pressbooks/pressbooks/compare/6.37.2...6.38.0) (2026-03-25)


### Features

* Allow network managers to upload custom fonts ([#3986](https://github.com/pressbooks/pressbooks/issues/3986)) ([edb27b3](https://github.com/pressbooks/pressbooks/commit/edb27b35ee2d523f9202ee3b4d75040d7daae7ee))


### Bug Fixes

* display custom fonts for network managers ([#4402](https://github.com/pressbooks/pressbooks/issues/4402)) ([dec8d31](https://github.com/pressbooks/pressbooks/commit/dec8d31357da1632bd7795d235886e4c08f69804))

## [6.37.2](https://github.com/pressbooks/pressbooks/compare/6.37.1...6.37.2) (2026-03-18)


### Bug Fixes

* missing jquery dependency in import ([#4391](https://github.com/pressbooks/pressbooks/issues/4391)) ([acb9f3b](https://github.com/pressbooks/pressbooks/commit/acb9f3b2d5eb9139eacf4dc0f535652f1c397978))

## [6.37.1](https://github.com/pressbooks/pressbooks/compare/6.37.0...6.37.1) (2026-03-18)


### Bug Fixes

* export pins store ([abf3071](https://github.com/pressbooks/pressbooks/commit/abf3071343f908b2e35156ca3f5d405b7602be8a))
* reorderable enqueue for chapters ([#4387](https://github.com/pressbooks/pressbooks/issues/4387)) ([2f8ca9d](https://github.com/pressbooks/pressbooks/commit/2f8ca9d7343da0bb805117d3fb53de8578e1aaf1))
* replace h3 for h2 for footnotes title ([#4384](https://github.com/pressbooks/pressbooks/issues/4384)) ([6f44e48](https://github.com/pressbooks/pressbooks/commit/6f44e4855c5b90084578808e1c09f9ad7296bdba))
* restore pin toggle functionality ([#4383](https://github.com/pressbooks/pressbooks/issues/4383)) ([abf3071](https://github.com/pressbooks/pressbooks/commit/abf3071343f908b2e35156ca3f5d405b7602be8a))


### Chores

* improved release artifact to include required files ([#4389](https://github.com/pressbooks/pressbooks/issues/4389)) ([805e50f](https://github.com/pressbooks/pressbooks/commit/805e50f5c81c77ef965bdcef6efc4bb65d73e683))
* **l10n:** update languages ([#4379](https://github.com/pressbooks/pressbooks/issues/4379)) ([8e22e36](https://github.com/pressbooks/pressbooks/commit/8e22e369d82af15a266b5ca0f3ff2f5da0953012))

## [6.37.0](https://github.com/pressbooks/pressbooks/compare/6.36.3...6.37.0) (2026-03-11)


### Features

* add responsive styles for tables and banners ([#4358](https://github.com/pressbooks/pressbooks/issues/4358)) ([1921c21](https://github.com/pressbooks/pressbooks/commit/1921c2135f8d0483c90742ec2a7f5dbfc45d58d8))
* new pressbooks build tools ([#4199](https://github.com/pressbooks/pressbooks/issues/4199)) ([3a70abf](https://github.com/pressbooks/pressbooks/commit/3a70abf11ea4d1bead79c6574ef653afb22ca713))


### Bug Fixes

* language mapping ([#4375](https://github.com/pressbooks/pressbooks/issues/4375)) ([e3506b6](https://github.com/pressbooks/pressbooks/commit/e3506b6de0b55c25f87ad5124b116ed86e0825a7))
* make PHP compatibility error handler filterable ([#4008](https://github.com/pressbooks/pressbooks/issues/4008)) ([7c6656e](https://github.com/pressbooks/pressbooks/commit/7c6656e05f3fbc0eaeb8cb740fe0bc09c163b72f))


### Chores

* **i18n:** update POT file for translations ([#4374](https://github.com/pressbooks/pressbooks/issues/4374)) ([31dda55](https://github.com/pressbooks/pressbooks/commit/31dda55b67f2e880829352306e58fcf41aff3606))
* **l10n:** migrate from Transifex to Crowdin ([#4367](https://github.com/pressbooks/pressbooks/issues/4367)) ([24b9dda](https://github.com/pressbooks/pressbooks/commit/24b9ddad5eeff22c2bb7a6c481e112377f29f9bb))
* update POT file for translations ([31dda55](https://github.com/pressbooks/pressbooks/commit/31dda55b67f2e880829352306e58fcf41aff3606))

## [6.36.3](https://github.com/pressbooks/pressbooks/compare/6.36.2...6.36.3) (2026-02-26)


### Bug Fixes

* enable book deletion email for requesting super admins ([#4357](https://github.com/pressbooks/pressbooks/issues/4357)) ([575f83b](https://github.com/pressbooks/pressbooks/commit/575f83beacc2778afae965fef7c0c413641279e1))

## [6.36.2](https://github.com/pressbooks/pressbooks/compare/6.36.1...6.36.2) (2026-02-25)


### Bug Fixes

* correctly handle th and td elements in thead upon save ([#4333](https://github.com/pressbooks/pressbooks/issues/4333)) ([ef1a65f](https://github.com/pressbooks/pressbooks/commit/ef1a65f8fb0df7430aa1f43e85b995362e053198))
* restrict user access to posts ([#4345](https://github.com/pressbooks/pressbooks/issues/4345)) ([164f7c8](https://github.com/pressbooks/pressbooks/commit/164f7c82b46bd6e8a6c5fb4cf666250a108a0a8a))
* td content improvement ([#4355](https://github.com/pressbooks/pressbooks/issues/4355)) ([51b59cf](https://github.com/pressbooks/pressbooks/commit/51b59cf4f3f05ee46cd9b7b0a971a4dfdda2de78))
* wp 6.9 support ([#4356](https://github.com/pressbooks/pressbooks/issues/4356)) ([27913fe](https://github.com/pressbooks/pressbooks/commit/27913fe7bcb38b393b15c465aa9bf06438aa3e50))


### Chores

* bump minimum PHP to 8.3 ([#4338](https://github.com/pressbooks/pressbooks/issues/4338)) ([0f6c371](https://github.com/pressbooks/pressbooks/commit/0f6c37129c0a9b9cb96224b69106d7b8d9ff705e))
* Update Louisiana Institutions and add East Los Angeles College to list of institutions ([#4348](https://github.com/pressbooks/pressbooks/issues/4348)) ([7352eee](https://github.com/pressbooks/pressbooks/commit/7352eeed070f816ce9ce90293f3e78fc90a085a5))

## [6.36.1](https://github.com/pressbooks/pressbooks/compare/6.36.0...6.36.1) (2026-01-22)


### Chores

* revert "fix: convert all td elements to th in thead elements before save" ([#4330](https://github.com/pressbooks/pressbooks/issues/4330)) ([b65c538](https://github.com/pressbooks/pressbooks/commit/b65c5387fcd79114b4dcca9bef3fd167e06985cd))

## [6.36.0](https://github.com/pressbooks/pressbooks/compare/6.35.0...6.36.0) (2026-01-20)


### Features

* add filter to adjust book menu order ([#4322](https://github.com/pressbooks/pressbooks/issues/4322)) ([9072abd](https://github.com/pressbooks/pressbooks/commit/9072abd62df73b66de2634f2781a4da14280c00b))


### Bug Fixes

* add support for search & replace in content toolkit menu ([#4325](https://github.com/pressbooks/pressbooks/issues/4325)) ([28c4308](https://github.com/pressbooks/pressbooks/commit/28c430857f2bdcf6d7cc563720989203639ec072))
* convert all td elements to th in thead elements before save ([#4304](https://github.com/pressbooks/pressbooks/issues/4304)) ([985d1d6](https://github.com/pressbooks/pressbooks/commit/985d1d6a48342ef8bd48c5ceac55a95924f4e508))
* improve handling of archived books ([#4326](https://github.com/pressbooks/pressbooks/issues/4326)) ([d56abd8](https://github.com/pressbooks/pressbooks/commit/d56abd8b6adc0610629172557c5e1628ea0e351b))


### Chores

* **i18n:** update translations and revert transifex setup ([#4327](https://github.com/pressbooks/pressbooks/issues/4327)) ([512696c](https://github.com/pressbooks/pressbooks/commit/512696c061197ad21e71412961578860c46b399d))

## [6.35.0](https://github.com/pressbooks/pressbooks/compare/6.34.4...6.35.0) (2025-12-17)


### Features

* allow subscript and superscript in glossary terms ([#4305](https://github.com/pressbooks/pressbooks/issues/4305)) ([191c65b](https://github.com/pressbooks/pressbooks/commit/191c65b35ebca8e49aefae4bda7c547efedf74fa))
* custom banner for archived books ([#4284](https://github.com/pressbooks/pressbooks/issues/4284)) ([d295805](https://github.com/pressbooks/pressbooks/commit/d29580565309e5332f59afd0593070f2bb1b7d5d))


### Bug Fixes

* wp request deprecation ([#4311](https://github.com/pressbooks/pressbooks/issues/4311)) ([3904cee](https://github.com/pressbooks/pressbooks/commit/3904cee00fa7f8e6229355a0e8b1fbd832e13b31))

## [6.34.4](https://github.com/pressbooks/pressbooks/compare/6.34.3...6.34.4) (2025-12-02)


### Bug Fixes

* adjust dropdown z-index ([#4281](https://github.com/pressbooks/pressbooks/issues/4281)) ([70097a4](https://github.com/pressbooks/pressbooks/commit/70097a49687f2144700dd2a0f067f69fcd16ada8))
* cache recent updates request ([#4282](https://github.com/pressbooks/pressbooks/issues/4282)) ([d871b65](https://github.com/pressbooks/pressbooks/commit/d871b65de4ab2ac390b3297bb83cb4afe21ba187))
* fetch updates only when needed ([#4295](https://github.com/pressbooks/pressbooks/issues/4295)) ([9d56f77](https://github.com/pressbooks/pressbooks/commit/9d56f77c9710ae15ec3f452e532657a07fdbf531))
* remove .po generation workflow and tx files ([#4290](https://github.com/pressbooks/pressbooks/issues/4290)) ([a077e78](https://github.com/pressbooks/pressbooks/commit/a077e782ea412cdc08df45ef83a44e1d97e6e2e1))
* remove transifex references ([#4296](https://github.com/pressbooks/pressbooks/issues/4296)) ([10112b9](https://github.com/pressbooks/pressbooks/commit/10112b9fb9472b99b8167d15b4eb4b40b33cb140))


### Chores

* bump actions/checkout from 4 to 6 ([#4287](https://github.com/pressbooks/pressbooks/issues/4287)) ([72908cc](https://github.com/pressbooks/pressbooks/commit/72908cc3f0afa8ad51f93926428e08838d55daf9))
* bump node-forge from 1.3.1 to 1.3.2 ([#4293](https://github.com/pressbooks/pressbooks/issues/4293)) ([88a2e9e](https://github.com/pressbooks/pressbooks/commit/88a2e9e9b32566aadf8143b6cbde642ec599a86e))
* bump the composer-dependencies group across 1 directory with 3 updates ([#4294](https://github.com/pressbooks/pressbooks/issues/4294)) ([dcefb06](https://github.com/pressbooks/pressbooks/commit/dcefb0631b367c61c0f4a8dd576f0e603ecea04b))

## [6.34.3](https://github.com/pressbooks/pressbooks/compare/6.34.2...6.34.3) (2025-11-19)


### Bug Fixes

* disable wptexturize on mathjax pages ([#4273](https://github.com/pressbooks/pressbooks/issues/4273)) ([3428afa](https://github.com/pressbooks/pressbooks/commit/3428afa0d5f677392f9342074d201c3b8163d373))
* hide 'add new book information' button (resolves [#3964](https://github.com/pressbooks/pressbooks/issues/3964)) ([#4253](https://github.com/pressbooks/pressbooks/issues/4253)) ([d6ab164](https://github.com/pressbooks/pressbooks/commit/d6ab16447fab6b17b0ae65044fef13a1a85f863a))
* improve redirect logic after login (resolves [#1794](https://github.com/pressbooks/pressbooks/issues/1794)) ([#4251](https://github.com/pressbooks/pressbooks/issues/4251)) ([0e1fe25](https://github.com/pressbooks/pressbooks/commit/0e1fe259921245319f75274331e557eea4a22800))
* make publish box unsticky ([#4275](https://github.com/pressbooks/pressbooks/issues/4275)) ([2125e84](https://github.com/pressbooks/pressbooks/commit/2125e84cb850ef41f63b714fbaf8812adb9b6f14))


### Chores

* bump aws/aws-sdk-php from 3.359.2 to 3.359.3 in the composer-dependencies group ([#4270](https://github.com/pressbooks/pressbooks/issues/4270)) ([2f1b3cf](https://github.com/pressbooks/pressbooks/commit/2f1b3cf1faad71bc377026f4a94a0f7b3a55d7b4))
* bump aws/aws-sdk-php in the composer-dependencies group ([2f1b3cf](https://github.com/pressbooks/pressbooks/commit/2f1b3cf1faad71bc377026f4a94a0f7b3a55d7b4))
* bump the npm-dependencies group with 2 updates ([#4274](https://github.com/pressbooks/pressbooks/issues/4274)) ([56aa151](https://github.com/pressbooks/pressbooks/commit/56aa1512bd7712e9972b195acc9d72e1eb3353cd))
* **l10n:** Updates for project Pressbooks ([#4269](https://github.com/pressbooks/pressbooks/issues/4269)) ([2b97899](https://github.com/pressbooks/pressbooks/commit/2b97899ff27926c9ad074e0b3da372f014b9845e))

## [6.34.2](https://github.com/pressbooks/pressbooks/compare/6.34.1...6.34.2) (2025-10-30)


### Bug Fixes

* HTML decoding error when cloning Custom CSS within a network (resolves [#4209](https://github.com/pressbooks/pressbooks/issues/4209)) ([#4250](https://github.com/pressbooks/pressbooks/issues/4250)) ([9dc7e9f](https://github.com/pressbooks/pressbooks/commit/9dc7e9f8b5c18a952d9a1d841317efb348d1e6c4))
* improve file export time precision ([13660eb](https://github.com/pressbooks/pressbooks/commit/13660ebeefb24d768a0b90050ebf8d242bfd1c84))
* improve file export time precision (resolves [#1869](https://github.com/pressbooks/pressbooks/issues/1869)) ([#4252](https://github.com/pressbooks/pressbooks/issues/4252)) ([13660eb](https://github.com/pressbooks/pressbooks/commit/13660ebeefb24d768a0b90050ebf8d242bfd1c84))
* remove privacy option on signup ([#4256](https://github.com/pressbooks/pressbooks/issues/4256)) ([c2d7c75](https://github.com/pressbooks/pressbooks/commit/c2d7c759617bd7110889a7d86fe6668821f27402))


### Chores

* bump aws/aws-sdk-php from 3.356.41 to 3.356.42 in the composer-dependencies group ([#4254](https://github.com/pressbooks/pressbooks/issues/4254)) ([35f8216](https://github.com/pressbooks/pressbooks/commit/35f821605efc974003aab422a22a554d48309d28))
* bump aws/aws-sdk-php in the composer-dependencies group ([35f8216](https://github.com/pressbooks/pressbooks/commit/35f821605efc974003aab422a22a554d48309d28))
* bump the npm-dependencies group with 2 updates ([#4260](https://github.com/pressbooks/pressbooks/issues/4260)) ([b7d66ae](https://github.com/pressbooks/pressbooks/commit/b7d66ae679828913c46043e0612a77c193cf6db5))
* **l10n:** Updates for project Pressbooks ([#4266](https://github.com/pressbooks/pressbooks/issues/4266)) ([4c4dec2](https://github.com/pressbooks/pressbooks/commit/4c4dec2a423a96834ab6b8ad16e9a6db674d904e))
* Update PHP version and Ubuntu runner in tests.yml ([#4267](https://github.com/pressbooks/pressbooks/issues/4267)) ([ed56351](https://github.com/pressbooks/pressbooks/commit/ed5635160bcae1ef3b0013e69351c0a8ec386c03))

## [6.34.1](https://github.com/pressbooks/pressbooks/compare/6.34.0...6.34.1) (2025-10-20)


### Bug Fixes

* ensure that ampersands remain encoded in XHTML (resolves [#4223](https://github.com/pressbooks/pressbooks/issues/4223)) ([#4247](https://github.com/pressbooks/pressbooks/issues/4247)) ([c019bbf](https://github.com/pressbooks/pressbooks/commit/c019bbf62ae8c2cc1fab40b41547ab3cc2785f9a))
* ensure that ampersands retain entity encoding in XHTML (resolves [#4223](https://github.com/pressbooks/pressbooks/issues/4223)) ([c019bbf](https://github.com/pressbooks/pressbooks/commit/c019bbf62ae8c2cc1fab40b41547ab3cc2785f9a))
* resolve issue where span tag is output in book chapters (resolves [#4224](https://github.com/pressbooks/pressbooks/issues/4224)) ([#4245](https://github.com/pressbooks/pressbooks/issues/4245)) ([f8f6d7b](https://github.com/pressbooks/pressbooks/commit/f8f6d7bc3baeb7cedd5b6ad5a0e4e14ac12a9827))


### Chores

* bump the composer-dependencies group across 1 directory with 2 updates ([#4222](https://github.com/pressbooks/pressbooks/issues/4222)) ([a3d97f0](https://github.com/pressbooks/pressbooks/commit/a3d97f03a2edd7738340b2847e30bddb86444f79))
* **deps:** use published snordian/h5p-extractor package (fix [#4189](https://github.com/pressbooks/pressbooks/issues/4189)) ([#4246](https://github.com/pressbooks/pressbooks/issues/4246)) ([497c04d](https://github.com/pressbooks/pressbooks/commit/497c04d5d33595d18abe646b6168611ced07583e))

## [6.34.0](https://github.com/pressbooks/pressbooks/compare/6.33.0...6.34.0) (2025-10-09)


### Features

* add Contributors as an allowed front matter type ([#4231](https://github.com/pressbooks/pressbooks/issues/4231)) ([d15c110](https://github.com/pressbooks/pressbooks/commit/d15c11002ae290a4cd8afa71983be4617a69798e))
* add publication date collector ([#4237](https://github.com/pressbooks/pressbooks/issues/4237)) ([6ea1e8b](https://github.com/pressbooks/pressbooks/commit/6ea1e8b82d6a87448c5bea9078fc85aea8f477cf))


### Chores

* update code of conduct ([#4242](https://github.com/pressbooks/pressbooks/issues/4242)) ([6c3d4b9](https://github.com/pressbooks/pressbooks/commit/6c3d4b98c9a499355695ade88801a6f79bf43fff))
* update contributor guidelines ([#4240](https://github.com/pressbooks/pressbooks/issues/4240)) ([8a1af10](https://github.com/pressbooks/pressbooks/commit/8a1af10f3ecf39a051e4ff774901a38aa755b254))
* update readme and WP compatibility ([#4168](https://github.com/pressbooks/pressbooks/issues/4168)) ([2a16ae4](https://github.com/pressbooks/pressbooks/commit/2a16ae4e4e9e0a9bddd4d578307c31c2a63fc93c))

## [6.33.0](https://github.com/pressbooks/pressbooks/compare/6.32.0...6.33.0) (2025-10-06)


### Features

* expose latest files field in api ([#4234](https://github.com/pressbooks/pressbooks/issues/4234)) ([a4e0747](https://github.com/pressbooks/pressbooks/commit/a4e0747d03ec46946ac77749e3386628ea10cd17))


### Bug Fixes

* a11y issues for PB logo and clone a book page ([#4221](https://github.com/pressbooks/pressbooks/issues/4221)) ([e8530d1](https://github.com/pressbooks/pressbooks/commit/e8530d120fa1039ae7fd0147304ae0853e5db22c))
* add aria-labels to code editor buttons which lack them ([#4233](https://github.com/pressbooks/pressbooks/issues/4233)) ([b75a383](https://github.com/pressbooks/pressbooks/commit/b75a383e806216f87b51b19e883793e7cc384310))
* change default pdf_hyphens value ([#4227](https://github.com/pressbooks/pressbooks/issues/4227)) ([189c300](https://github.com/pressbooks/pressbooks/commit/189c3005d08cd2f9078c6229e681a6f82437549c))


### Chores

* remove O'Reilly as book sales option ([#4232](https://github.com/pressbooks/pressbooks/issues/4232)) ([7fc36a4](https://github.com/pressbooks/pressbooks/commit/7fc36a4bdd2b2d93a7beaf12787144bfc8ab8ea4))

## [6.32.0](https://github.com/pressbooks/pressbooks/compare/6.31.6...6.32.0) (2025-09-24)


### Features

* add new icon bridge ([#4216](https://github.com/pressbooks/pressbooks/issues/4216)) ([c5b5848](https://github.com/pressbooks/pressbooks/commit/c5b58486bc1d6c96888cec0cbcc3ae48ce493dce))

## [6.31.6](https://github.com/pressbooks/pressbooks/compare/6.31.5...6.31.6) (2025-09-24)


### Bug Fixes

* top bar visualization under specific breakpoints ([#4211](https://github.com/pressbooks/pressbooks/issues/4211)) ([2a91828](https://github.com/pressbooks/pressbooks/commit/2a9182846718033e2e3afe5e99db0ed672bbacf4))


### Chores

* add tinymce to dependabot ignore list ([#4213](https://github.com/pressbooks/pressbooks/issues/4213)) ([4dc84ee](https://github.com/pressbooks/pressbooks/commit/4dc84ee48c9a681acbf0857fd6f5230d633f903d))

## [6.31.5](https://github.com/pressbooks/pressbooks/compare/6.31.4...6.31.5) (2025-09-23)


### Bug Fixes

* preserve attachments metadata during cloning ([#4194](https://github.com/pressbooks/pressbooks/issues/4194)) ([a18c0ea](https://github.com/pressbooks/pressbooks/commit/a18c0ea68a7a05045a7a64ee901da002edaa4977))


### Chores

* bump alpinejs from 3.14.9 to 3.15.0 in the npm-dependencies group ([#4195](https://github.com/pressbooks/pressbooks/issues/4195)) ([fc65d54](https://github.com/pressbooks/pressbooks/commit/fc65d54c271d4f82f55afd215d6fb1ee154ee679))
* bump aws/aws-sdk-php from 3.356.12 to 3.356.17 in the composer-dependencies group ([#4204](https://github.com/pressbooks/pressbooks/issues/4204)) ([6a4d035](https://github.com/pressbooks/pressbooks/commit/6a4d0358d6c9c6829b935d8e2d06606261a7b9e6))
* bump aws/aws-sdk-php in the composer-dependencies group ([6a4d035](https://github.com/pressbooks/pressbooks/commit/6a4d0358d6c9c6829b935d8e2d06606261a7b9e6))
* bump the composer-dependencies group across 1 directory with 3 updates ([#4196](https://github.com/pressbooks/pressbooks/issues/4196)) ([d76e6f4](https://github.com/pressbooks/pressbooks/commit/d76e6f4de9554d6d6feeb0894d0efb0aee23f177))
* **deps:** bump @pressbooks/select to 1.0.2 ([#4203](https://github.com/pressbooks/pressbooks/issues/4203)) ([7070c6c](https://github.com/pressbooks/pressbooks/commit/7070c6c0d4ede01edaf676b1c64f323ffb8158dc))
* **deps:** replace @pressbooks/multiselect with @pressbooks/select ([#4188](https://github.com/pressbooks/pressbooks/issues/4188)) ([c758d0a](https://github.com/pressbooks/pressbooks/commit/c758d0a112f44fc12815f33dcb44f27b7a140490))

## [6.31.4](https://github.com/pressbooks/pressbooks/compare/6.31.3...6.31.4) (2025-08-25)


### Chores

* bump the composer-dependencies group across 1 directory with 2 updates ([#4183](https://github.com/pressbooks/pressbooks/issues/4183)) ([9933cc2](https://github.com/pressbooks/pressbooks/commit/9933cc219dddaaf1793882c0de98385b771bbe78))
* bump yoast/phpunit-polyfills ([d7f595b](https://github.com/pressbooks/pressbooks/commit/d7f595b821b0b1997c12c7c94b1d2fa2e1d57774))
* bump yoast/phpunit-polyfills from 1.1.4 to 1.1.5 in the composer-dev-dependencies group ([#4170](https://github.com/pressbooks/pressbooks/issues/4170)) ([d7f595b](https://github.com/pressbooks/pressbooks/commit/d7f595b821b0b1997c12c7c94b1d2fa2e1d57774))
* **l10n:** Updates for project Pressbooks ([#4180](https://github.com/pressbooks/pressbooks/issues/4180)) ([07511ea](https://github.com/pressbooks/pressbooks/commit/07511ea6beb10b0366f1aa7dee097df592545b13))
* remove duplicate Croatian translation files ([#4181](https://github.com/pressbooks/pressbooks/issues/4181)) ([64d2008](https://github.com/pressbooks/pressbooks/commit/64d2008dd91dd8cb8d72e96090da53a2c1b2939a))

## [6.31.3](https://github.com/pressbooks/pressbooks/compare/6.31.2...6.31.3) (2025-08-07)


### Bug Fixes

* allow spans with lang attributes in section titles ([#4101](https://github.com/pressbooks/pressbooks/issues/4101)) ([4b3e5a2](https://github.com/pressbooks/pressbooks/commit/4b3e5a27a71355b83a9e96e9c09f69f3c30eec0c))
* remove book creator as a contributor from the new book ([#4116](https://github.com/pressbooks/pressbooks/issues/4116)) ([679b410](https://github.com/pressbooks/pressbooks/commit/679b4101079092c1c2201022dfc19dd18d10ff1b))
* remove unused get_translated_languages method ([#4151](https://github.com/pressbooks/pressbooks/issues/4151)) ([0a15758](https://github.com/pressbooks/pressbooks/commit/0a15758af1e71d36c5f320ac3d09a9ba16dffbf9))


### Chores

* bump the composer-dependencies group across 1 directory with 3 updates ([#4161](https://github.com/pressbooks/pressbooks/issues/4161)) ([ed99796](https://github.com/pressbooks/pressbooks/commit/ed99796427505c654813d15ce749d1bb39bf3937))
* bump the npm_and_yarn group with 2 updates ([#4128](https://github.com/pressbooks/pressbooks/issues/4128)) ([f6b9b80](https://github.com/pressbooks/pressbooks/commit/f6b9b8066d725147a796956630aa2b5945268248))
* bump the npm-dependencies group with 2 updates ([#4141](https://github.com/pressbooks/pressbooks/issues/4141)) ([a45bddd](https://github.com/pressbooks/pressbooks/commit/a45bddd69354c73c522c1a66cc819a85de6b3c46))

## [6.31.2](https://github.com/pressbooks/pressbooks/compare/6.31.1...6.31.2) (2025-07-30)


### Bug Fixes

* default header_links primary color fallback ([#4154](https://github.com/pressbooks/pressbooks/issues/4154)) ([4a19405](https://github.com/pressbooks/pressbooks/commit/4a19405cf31036bcdbec79caf2ca2e465374bc3b))
* improve input sanitization and output escaping ([#4140](https://github.com/pressbooks/pressbooks/issues/4140)) ([91dc9a2](https://github.com/pressbooks/pressbooks/commit/91dc9a25d8ecba7f66287d18426d891943bfef29))


### Chores

* **i18n:** update languages for project pressbooks ([#4156](https://github.com/pressbooks/pressbooks/issues/4156)) ([bd33d81](https://github.com/pressbooks/pressbooks/commit/bd33d811765ffe8764da67a820c849b0a4a1c957))

## [6.31.1](https://github.com/pressbooks/pressbooks/compare/6.31.0...6.31.1) (2025-07-29)


### Bug Fixes

* moving the input variable definitions to the top of the script ([#4149](https://github.com/pressbooks/pressbooks/issues/4149)) ([3615002](https://github.com/pressbooks/pressbooks/commit/36150022dde3a08697b7baccb66f04b0e28a3b0a))
* moving the input variable definitions to the top of the script as they're used in the config section ([3615002](https://github.com/pressbooks/pressbooks/commit/36150022dde3a08697b7baccb66f04b0e28a3b0a))


### Chores

* **i18n:** update languages for project pressbooks ([#4148](https://github.com/pressbooks/pressbooks/issues/4148)) ([aa15d3e](https://github.com/pressbooks/pressbooks/commit/aa15d3ea702557f405dd41fc34af534af01e624c))

## [6.31.0](https://github.com/pressbooks/pressbooks/compare/6.30.1...6.31.0) (2025-07-28)


### Features

* Adding background processing polling scripts ([#4144](https://github.com/pressbooks/pressbooks/issues/4144)) ([de61235](https://github.com/pressbooks/pressbooks/commit/de61235f4e46305858dc8916833115fb2ad204c2))
* header link color in customizer ([#4130](https://github.com/pressbooks/pressbooks/issues/4130)) ([f5b6aa1](https://github.com/pressbooks/pressbooks/commit/f5b6aa101aeb11cb40601024238cc96dd39ae0eb))


### Bug Fixes

* add coloris class and tablepress hooks during bg exports ([#4136](https://github.com/pressbooks/pressbooks/issues/4136)) ([436afed](https://github.com/pressbooks/pressbooks/commit/436afed93f1bc16462f44bf66b49bfdfbfbce2c7))
* additional home language box ([#4143](https://github.com/pressbooks/pressbooks/issues/4143)) ([aecf191](https://github.com/pressbooks/pressbooks/commit/aecf1919bd7be012716ecefbf2b1564aa721c46a))
* escape filenames for blob mime debug action ([#4139](https://github.com/pressbooks/pressbooks/issues/4139)) ([4232e37](https://github.com/pressbooks/pressbooks/commit/4232e373880a1e880506ff581b53e817de16577d))
* revert additional home language box ([e9e5760](https://github.com/pressbooks/pressbooks/commit/e9e5760f8a731286a238d64788958a0a79d506c4))
* sanitize URL buy options ([#4129](https://github.com/pressbooks/pressbooks/issues/4129)) ([5c22509](https://github.com/pressbooks/pressbooks/commit/5c22509ec20f0afb2f9bc590fff3cc7e6c133d03))
* tablepress not rendering on exports ([#4134](https://github.com/pressbooks/pressbooks/issues/4134)) ([fbf59aa](https://github.com/pressbooks/pressbooks/commit/fbf59aa0f63bbe9e11fbec262007af7ab7dcd668))


### Chores

* **i18n:** update languages for project pressbooks ([#4132](https://github.com/pressbooks/pressbooks/issues/4132)) ([9cb57aa](https://github.com/pressbooks/pressbooks/commit/9cb57aa00258c76dd863b40907445926c5ca668f))
* **i18n:** update languages for project pressbooks ([#4137](https://github.com/pressbooks/pressbooks/issues/4137)) ([93c16f2](https://github.com/pressbooks/pressbooks/commit/93c16f2a2bd09f52213d3451a2461a57c0ae06fa))
* **i18n:** update languages for project pressbooks ([#4145](https://github.com/pressbooks/pressbooks/issues/4145)) ([65f14ed](https://github.com/pressbooks/pressbooks/commit/65f14ed5622d70c9e5df261b51127181c587ab20))
* **l10n:** Updates for project Pressbooks ([#4138](https://github.com/pressbooks/pressbooks/issues/4138)) ([2849cb2](https://github.com/pressbooks/pressbooks/commit/2849cb2fdad21e04fa62e947c823d0f8719069d3))

## [6.30.1](https://github.com/pressbooks/pressbooks/compare/6.30.0...6.30.1) (2025-07-17)


### Bug Fixes

* append release please sections ([d4f3d01](https://github.com/pressbooks/pressbooks/commit/d4f3d0134f74b30deeb57c900961244012ef828e))
* release notes dashboard display ([#4118](https://github.com/pressbooks/pressbooks/issues/4118)) ([d4f3d01](https://github.com/pressbooks/pressbooks/commit/d4f3d0134f74b30deeb57c900961244012ef828e))
* theme options hooks on background export routine ([#4123](https://github.com/pressbooks/pressbooks/issues/4123)) ([ac1746e](https://github.com/pressbooks/pressbooks/commit/ac1746e622137938cabcfac21aeaf36598d3bff4))

## [6.30.0](https://github.com/pressbooks/pressbooks/compare/6.29.0...6.30.0) (2025-07-16)


### Features

* add Atkinson Hyperlegible Next to Shapeshifter font choices ([#4091](https://github.com/pressbooks/pressbooks/issues/4091)) ([30d13e8](https://github.com/pressbooks/pressbooks/commit/30d13e8e7fd3da9592279f32bbd820b4d0cdd58f))
* collect book admin metadata ([#4017](https://github.com/pressbooks/pressbooks/issues/4017)) ([b96462a](https://github.com/pressbooks/pressbooks/commit/b96462abed54b21cdfedf05bfacec586642fea70))
* get translated languages method ([#4106](https://github.com/pressbooks/pressbooks/issues/4106)) ([c917bc2](https://github.com/pressbooks/pressbooks/commit/c917bc2d817d3e0b209abc43ecc7cef15d00a2d2))
* H5P Printing (collab with BCcampus) and background processing for exports ([b9ea7a7](https://github.com/pressbooks/pressbooks/commit/b9ea7a768c384fcfbdd5f12748dd17a347d1eaa4))


### Bug Fixes

* ajaxUrl typo ([#4111](https://github.com/pressbooks/pressbooks/issues/4111)) ([1f666d8](https://github.com/pressbooks/pressbooks/commit/1f666d8327df62d77fef199f4936b022538cded6))
* book creation from network admin form ([#4108](https://github.com/pressbooks/pressbooks/issues/4108)) ([e985e7a](https://github.com/pressbooks/pressbooks/commit/e985e7a62f5cf2848bdaab15fa15f2a6458e2196))
* pot workflow ([#4107](https://github.com/pressbooks/pressbooks/issues/4107)) ([9ff34eb](https://github.com/pressbooks/pressbooks/commit/9ff34ebebe04c6e6b803778f382f7648ea835d73))


### Chores

* add requested institution ([#4115](https://github.com/pressbooks/pressbooks/issues/4115)) ([f9d477c](https://github.com/pressbooks/pressbooks/commit/f9d477ca20078bf23d2d78b3726e9920e2ab1668))
* bump pbkdf2 from 3.1.2 to 3.1.3 in the npm_and_yarn group ([#4098](https://github.com/pressbooks/pressbooks/issues/4098)) ([bded716](https://github.com/pressbooks/pressbooks/commit/bded716742cfa6545cda2f1135248fd88812a9c1))
* bump pbkdf2 from 3.1.2 to 3.1.3 in the npm_and_yarn group ([#4110](https://github.com/pressbooks/pressbooks/issues/4110)) ([132fca4](https://github.com/pressbooks/pressbooks/commit/132fca4eb4126956f6b78c7ac3125d3dd25d0753))
* bump the composer-dependencies group across 1 directory with 3 updates ([#4094](https://github.com/pressbooks/pressbooks/issues/4094)) ([9f1d9d5](https://github.com/pressbooks/pressbooks/commit/9f1d9d51773373ece4df3c8a81bd58d2a8ef92e6))
* bump the npm-dependencies group with 2 updates ([#4095](https://github.com/pressbooks/pressbooks/issues/4095)) ([61b25d7](https://github.com/pressbooks/pressbooks/commit/61b25d7506db839f9c1745444879b1e69a37f11b))
* **i18n:** update languages for project pressbooks ([#4113](https://github.com/pressbooks/pressbooks/issues/4113)) ([02297a0](https://github.com/pressbooks/pressbooks/commit/02297a0bd52ecf4a203363d2d27d77877bf746b1))
* **l10n:** Updates for project Pressbooks ([#4105](https://github.com/pressbooks/pressbooks/issues/4105)) ([2a07aac](https://github.com/pressbooks/pressbooks/commit/2a07aac5c8267ed76713a8c36e93fa0e34e8518a))
* **l10n:** Updates for project Pressbooks ([#4114](https://github.com/pressbooks/pressbooks/issues/4114)) ([55d2837](https://github.com/pressbooks/pressbooks/commit/55d28377752936edca5cac3cae4f19d96e8a92d8))

## [6.29.0](https://github.com/pressbooks/pressbooks/compare/6.28.0...6.29.0) (2025-06-26)


### Features

* personalize Getting Started playlist URL based on network type ([#4093](https://github.com/pressbooks/pressbooks/issues/4093)) ([06d329c](https://github.com/pressbooks/pressbooks/commit/06d329c5b2a7cd3013bc0b4e1eebaf3dd9433895))


### Bug Fixes

* mathml base64 formulas ([#4088](https://github.com/pressbooks/pressbooks/issues/4088)) ([a8025ab](https://github.com/pressbooks/pressbooks/commit/a8025ab65686877ceea425680004a5b565376f10))
* update default website target for release notes ([#4092](https://github.com/pressbooks/pressbooks/issues/4092)) ([09167a9](https://github.com/pressbooks/pressbooks/commit/09167a983ddc0959fb9e952f0e5bde432a3f39e8))
* use default HTMLawed config/specs ([#4100](https://github.com/pressbooks/pressbooks/issues/4100)) ([9868d43](https://github.com/pressbooks/pressbooks/commit/9868d4353af6c918c9dce2200f07350e60a3629a))

## [6.28.0](https://github.com/pressbooks/pressbooks/compare/6.27.1...6.28.0) (2025-06-11)


### Features

* add support for Urdu, Modern Hebrew, and Amharic ([#4079](https://github.com/pressbooks/pressbooks/issues/4079)) ([29b019c](https://github.com/pressbooks/pressbooks/commit/29b019ce89e348c9e29b020c017c3e2ee131c47c))
* allow allowfullscreen attribute on iframes (resolves [#2223](https://github.com/pressbooks/pressbooks/issues/2223)) ([#4070](https://github.com/pressbooks/pressbooks/issues/4070)) ([6eb8600](https://github.com/pressbooks/pressbooks/commit/6eb8600fe4e27be033952fdf7725b948402f9c01))
* robots privacy setting ([#4064](https://github.com/pressbooks/pressbooks/issues/4064)) ([c68bbfc](https://github.com/pressbooks/pressbooks/commit/c68bbfcf4f3e7e42a0d08134e2bf528021532b96))


### Bug Fixes

* add support for DocRaptor pipeline env variable to cover generator ([94674e3](https://github.com/pressbooks/pressbooks/commit/94674e3d270dd54d85b0aa8e13302115342a842f))
* add support for DocRaptor pipeline env variable to cover generator ([#4082](https://github.com/pressbooks/pressbooks/issues/4082)) ([4636c3f](https://github.com/pressbooks/pressbooks/commit/4636c3f7baca50e1d37298da62ad008afef41810))
* allow DocRaptor pipeline to be set with env variable ([#4081](https://github.com/pressbooks/pressbooks/issues/4081)) ([a10618b](https://github.com/pressbooks/pressbooks/commit/a10618bb7acf556eb5674311d672c40e61bbb9e3))
* clone pb_show_title post metadata ([#4074](https://github.com/pressbooks/pressbooks/issues/4074)) ([1f4d9c3](https://github.com/pressbooks/pressbooks/commit/1f4d9c3185aef10e6ddd5151f9c1f472a654f21c))
* conditionally register robots settings ([#4073](https://github.com/pressbooks/pressbooks/issues/4073)) ([53e5942](https://github.com/pressbooks/pressbooks/commit/53e59429a7666e828368aa619fddfda2cfa4321d))
* display authors or contributors in exports ([#4067](https://github.com/pressbooks/pressbooks/issues/4067)) ([338dcf7](https://github.com/pressbooks/pressbooks/commit/338dcf7c4833c26abfbdcea15e9865a09f144f2b))
* pass correct type to `setPipeline` method ([#4085](https://github.com/pressbooks/pressbooks/issues/4085)) ([73ffb37](https://github.com/pressbooks/pressbooks/commit/73ffb37b2082bfdbebab2aa98230691cb04de2db))
* use DocRaptor constant instead of `env` ([#4083](https://github.com/pressbooks/pressbooks/issues/4083)) ([3ffe991](https://github.com/pressbooks/pressbooks/commit/3ffe991d12ff3a3d0da5a3505ab3346b4285e578))


### Chores

* add Mt. San Antonio College ([#4076](https://github.com/pressbooks/pressbooks/issues/4076)) ([7735aa3](https://github.com/pressbooks/pressbooks/commit/7735aa398df6b988eb5582ce420d1dc205a2d15e))
* bump aws/aws-sdk-php from 3.343.18 to 3.343.22 in the composer-dependencies group ([#4071](https://github.com/pressbooks/pressbooks/issues/4071)) ([949a8d6](https://github.com/pressbooks/pressbooks/commit/949a8d6e8880f4bb5289f3fdf932933d053bb9ab))
* bump aws/aws-sdk-php in the composer-dependencies group ([949a8d6](https://github.com/pressbooks/pressbooks/commit/949a8d6e8880f4bb5289f3fdf932933d053bb9ab))
* bump the npm-dependencies group with 2 updates ([#4078](https://github.com/pressbooks/pressbooks/issues/4078)) ([ca9272a](https://github.com/pressbooks/pressbooks/commit/ca9272ab6a4745fc13f7d8aa58f390e95818b4cc))
* update wp tests-pipeline ([#4080](https://github.com/pressbooks/pressbooks/issues/4080)) ([f676e7a](https://github.com/pressbooks/pressbooks/commit/f676e7abf0daae86d1737aac398659d9ddcd6ad0))

## [6.27.1](https://github.com/pressbooks/pressbooks/compare/6.27.0...6.27.1) (2025-05-29)


### Bug Fixes

* adjust dashboard layout ([#4068](https://github.com/pressbooks/pressbooks/issues/4068)) ([6464f40](https://github.com/pressbooks/pressbooks/commit/6464f40b691ea5b7498616dd2263b3e5b5c1b91a))


### Chores

* bump aws/aws-sdk-php from 3.343.9 to 3.343.13 in the composer-dependencies group ([#4050](https://github.com/pressbooks/pressbooks/issues/4050)) ([d65be41](https://github.com/pressbooks/pressbooks/commit/d65be4173ad6b46576299d8060cf48a8a7af4832))
* bump aws/aws-sdk-php in the composer-dependencies group ([d65be41](https://github.com/pressbooks/pressbooks/commit/d65be4173ad6b46576299d8060cf48a8a7af4832))
* revert unneccessary changes to table sorting ([#4056](https://github.com/pressbooks/pressbooks/issues/4056)) ([c111d7c](https://github.com/pressbooks/pressbooks/commit/c111d7c918a6eff795c9e5b566ed13e34810a329))

## [6.27.0](https://github.com/pressbooks/pressbooks/compare/6.26.1...6.27.0) (2025-05-28)


### Features

* display recent updates in the dashboard ([#4047](https://github.com/pressbooks/pressbooks/issues/4047)) ([2e4a683](https://github.com/pressbooks/pressbooks/commit/2e4a683adbf9c46d5aac9ff7910fea8928ed846a))
* switch to Coloris colour picker ([#4049](https://github.com/pressbooks/pressbooks/issues/4049)) ([6d72d9c](https://github.com/pressbooks/pressbooks/commit/6d72d9c44ef1aa63daaa3cd52f64040f864cb3ad))


### Bug Fixes

* restore scroll capabilities for my books list ([#4062](https://github.com/pressbooks/pressbooks/issues/4062)) ([f6a3925](https://github.com/pressbooks/pressbooks/commit/f6a3925dcca94653cbac0a960e2dffb8053d8e9e))


### Chores

* bump @pressbooks/multiselect from 2.4.0 to 2.4.1 in the npm-dependencies group (resolves pressbooks/private[#1617](https://github.com/pressbooks/pressbooks/issues/1617)) ([#4057](https://github.com/pressbooks/pressbooks/issues/4057)) ([9bdedb4](https://github.com/pressbooks/pressbooks/commit/9bdedb41a9ed23a1e7419c7696ef6e894603730c))
* bump @pressbooks/multiselect from 2.4.0 to 2.4.2 in the npm-dependencies group ([#4060](https://github.com/pressbooks/pressbooks/issues/4060)) ([f76cd27](https://github.com/pressbooks/pressbooks/commit/f76cd2720845bded1231ff05e42e3873bde31641))

## [6.26.1](https://github.com/pressbooks/pressbooks/compare/6.26.0...6.26.1) (2025-05-20)


### Bug Fixes

* prevent horizontal overflow in admin bar ([#4048](https://github.com/pressbooks/pressbooks/issues/4048)) ([a53bf3d](https://github.com/pressbooks/pressbooks/commit/a53bf3d401ac73288a93b764ea893032d10625c4))

## [6.26.0](https://github.com/pressbooks/pressbooks/compare/6.25.1...6.26.0) (2025-05-13)


### Features

* support edited volumes ([#2657](https://github.com/pressbooks/pressbooks/issues/2657)) ([7a94a48](https://github.com/pressbooks/pressbooks/commit/7a94a48ba1e1c1f8c1cd14d8f06ab251a5afc6e4))

### Bug Fixes

* add book media permissions for contributors ([#4039](https://github.com/pressbooks/pressbooks/issues/4039)) ([3ef96a5](https://github.com/pressbooks/pressbooks/commit/3ef96a5c59b2ca4a0b8a1850db3d6826df882c1d))
* add missing aria-describedby on duet-date picker inputs ([#4016](https://github.com/pressbooks/pressbooks/issues/4016)) ([176d42e](https://github.com/pressbooks/pressbooks/commit/176d42ea8a33d63d3cf80962ff5b44bc892909db))
* change heading level for media attributions ([#4043](https://github.com/pressbooks/pressbooks/issues/4043)) ([cd045e8](https://github.com/pressbooks/pressbooks/commit/cd045e8cb18260101cae36b89be39cdbb9145caa))
* change Touro College to Touro University ([#4023](https://github.com/pressbooks/pressbooks/issues/4023)) ([819c3f5](https://github.com/pressbooks/pressbooks/commit/819c3f58939915fced0505f0bf5676269e4ea1df))
* convert pressbooks table class to trait ([#4003](https://github.com/pressbooks/pressbooks/issues/4003)) ([a2f25d6](https://github.com/pressbooks/pressbooks/commit/a2f25d6e878e7b5ef27783b5c091a3aecfdacf16))
* do not apply new pb table headers to wp tables ([#4026](https://github.com/pressbooks/pressbooks/issues/4026)) ([6a7e20a](https://github.com/pressbooks/pressbooks/commit/6a7e20ac6374d5430e0c74da00e946e57088ecc2))
* edit capabilities for authors ([#4035](https://github.com/pressbooks/pressbooks/issues/4035)) ([b3ffc9e](https://github.com/pressbooks/pressbooks/commit/b3ffc9eb9b2504e7e2061a88e5d035c7d3a01b05))
* garbled charset in 2-level ToC ([#4032](https://github.com/pressbooks/pressbooks/issues/4032)) ([8010c63](https://github.com/pressbooks/pressbooks/commit/8010c6313e221a0ba7898fb533d937171d727cf6))
* global date picker with a11y improvement ([#4025](https://github.com/pressbooks/pressbooks/issues/4025)) ([ed635fa](https://github.com/pressbooks/pressbooks/commit/ed635fab622d75d13c145400377f71cfa8157956))
* pot translations workflow ([#4033](https://github.com/pressbooks/pressbooks/issues/4033)) ([6989cb1](https://github.com/pressbooks/pressbooks/commit/6989cb16e695c4e22d804b21f6f89f4932a8831c))
* replace guides and tutorials link with user guide ([#4030](https://github.com/pressbooks/pressbooks/issues/4030)) ([c1c5d9b](https://github.com/pressbooks/pressbooks/commit/c1c5d9bcdb0bb64cdbbfde67b03afbd3f5f0fc58))


### Chores

* bump aws/aws-sdk-php from 3.342.30 to 3.342.35 in the composer-dependencies group ([#4027](https://github.com/pressbooks/pressbooks/issues/4027)) ([b6b992d](https://github.com/pressbooks/pressbooks/commit/b6b992d576028fd87b4edc91b7af5109156bb99f))
* bump aws/aws-sdk-php in the composer-dependencies group ([b6b992d](https://github.com/pressbooks/pressbooks/commit/b6b992d576028fd87b4edc91b7af5109156bb99f))
* bump http-proxy-middleware from 2.0.7 to 2.0.9 in the npm_and_yarn group ([#4013](https://github.com/pressbooks/pressbooks/issues/4013)) ([2f172cd](https://github.com/pressbooks/pressbooks/commit/2f172cd31a20029005434467bdfa148c1a2f617a))
* bump http-proxy-middleware in the npm_and_yarn group ([2f172cd](https://github.com/pressbooks/pressbooks/commit/2f172cd31a20029005434467bdfa148c1a2f617a))
* bump instantsearch.js from 4.78.2 to 4.78.3 in the npm-dependencies group ([#4045](https://github.com/pressbooks/pressbooks/issues/4045)) ([7cc85d8](https://github.com/pressbooks/pressbooks/commit/7cc85d8b395e74bd6f1bb471ff24de2454b059ef))
* bump instantsearch.js in the npm-dependencies group ([7cc85d8](https://github.com/pressbooks/pressbooks/commit/7cc85d8b395e74bd6f1bb471ff24de2454b059ef))
* bump the npm-dependencies group across 1 directory with 2 updates ([#4034](https://github.com/pressbooks/pressbooks/issues/4034)) ([0a9a4b0](https://github.com/pressbooks/pressbooks/commit/0a9a4b0a44819cfb69e66ac1b975ec542c108cc3))
* **l10n:** Updates for project Pressbooks ([#4020](https://github.com/pressbooks/pressbooks/issues/4020)) ([6d3aee5](https://github.com/pressbooks/pressbooks/commit/6d3aee539c117be95a98d35551c012b6bcbc99cf))
* **l10n:** Updates for project Pressbooks ([#4024](https://github.com/pressbooks/pressbooks/issues/4024)) ([1bd9b48](https://github.com/pressbooks/pressbooks/commit/1bd9b4817797be5412dc2f4b0335c3aad59721bf))
* **l10n:** Updates for project Pressbooks ([#4041](https://github.com/pressbooks/pressbooks/issues/4041)) ([0e994d2](https://github.com/pressbooks/pressbooks/commit/0e994d270f13ce5e3dc1880b657af9ecd9760116))

## [6.25.1](https://github.com/pressbooks/pressbooks/compare/6.25.0...6.25.1) (2025-04-22)


### Bug Fixes

* add part aria-label typo ([#4012](https://github.com/pressbooks/pressbooks/issues/4012)) ([993f1b3](https://github.com/pressbooks/pressbooks/commit/993f1b3acaec33de597156291c4fd3a0c2a70dab))
* media attributions display for subscriber users ([#4005](https://github.com/pressbooks/pressbooks/issues/4005)) ([5ced795](https://github.com/pressbooks/pressbooks/commit/5ced79536221c718ae25a51e3c6448d74107b3c1))
* prevent horizontal overflow of admin top bar ([#4010](https://github.com/pressbooks/pressbooks/issues/4010)) ([568912e](https://github.com/pressbooks/pressbooks/commit/568912ec39f1df715c7ca8da031d636535ee951b))
* remove patterns menu ([#4006](https://github.com/pressbooks/pressbooks/issues/4006)) ([041444b](https://github.com/pressbooks/pressbooks/commit/041444bb9e0e1c835a6f0ca31a0e470f24e9a65f))
* remove unnecessary alt text in the admin dashboard ([#4004](https://github.com/pressbooks/pressbooks/issues/4004)) ([92b4450](https://github.com/pressbooks/pressbooks/commit/92b4450ac47811b3a729c27dc47f554dfebf61f8))
* subscriber attachments ([5ced795](https://github.com/pressbooks/pressbooks/commit/5ced79536221c718ae25a51e3c6448d74107b3c1))


### Chores

* bump eazy-logger from 4.0.1 to 4.1.0 in the npm_and_yarn group ([#3999](https://github.com/pressbooks/pressbooks/issues/3999)) ([160f0f1](https://github.com/pressbooks/pressbooks/commit/160f0f1ee9b194c9086416cf18bbe12b2c9ce6cb))
* bump the composer-dependencies group with 2 updates ([#3972](https://github.com/pressbooks/pressbooks/issues/3972)) ([37cf395](https://github.com/pressbooks/pressbooks/commit/37cf395a8271c46572d154c58454911142db90cd))
* bump the composer-dependencies group with 2 updates ([#4011](https://github.com/pressbooks/pressbooks/issues/4011)) ([bfe903f](https://github.com/pressbooks/pressbooks/commit/bfe903f73a0803fa243d9f0585f5e63ab903f780))
* revert "fix: prevent horizontal overflow of admin top bar" ([#4014](https://github.com/pressbooks/pressbooks/issues/4014)) ([1aba773](https://github.com/pressbooks/pressbooks/commit/1aba7737410bd0d71d069330ee2b97c3ff6e8a32))

## [6.25.0](https://github.com/pressbooks/pressbooks/compare/6.24.0...6.25.0) (2025-04-14)


### Features

* add accessible wp table headers ([#3990](https://github.com/pressbooks/pressbooks/issues/3990)) ([fe31b00](https://github.com/pressbooks/pressbooks/commit/fe31b00cf96b8dba68d86039c78cd5bccc318edf))


### Bug Fixes

* add autocomplete attribute for profile and contributors forms ([#3989](https://github.com/pressbooks/pressbooks/issues/3989)) ([ea2b6bf](https://github.com/pressbooks/pressbooks/commit/ea2b6bf3738dc54ac8d79505e6a7e2c809bfc854))
* default value for latest_files_public option ([#3985](https://github.com/pressbooks/pressbooks/issues/3985)) ([357377d](https://github.com/pressbooks/pressbooks/commit/357377d8357003e1588ec0686a04b7d60045e3d8))


### Chores

* code style improvements ([#4000](https://github.com/pressbooks/pressbooks/issues/4000)) ([13dc3e1](https://github.com/pressbooks/pressbooks/commit/13dc3e1894458a2df607bb73a804a9468d5e3865))
* code style issues ([13dc3e1](https://github.com/pressbooks/pressbooks/commit/13dc3e1894458a2df607bb73a804a9468d5e3865))
* improve coding style standards ([#3988](https://github.com/pressbooks/pressbooks/issues/3988)) ([b3978c0](https://github.com/pressbooks/pressbooks/commit/b3978c053107c0986bd39ee5d101e255c4ac69b7))
* update East Texas A&M University name ([#3997](https://github.com/pressbooks/pressbooks/issues/3997)) ([846a83a](https://github.com/pressbooks/pressbooks/commit/846a83aaafcb54db882e4ac8111d38180c612d3a))

## [6.24.0](https://github.com/pressbooks/pressbooks/compare/6.23.2...6.24.0) (2025-04-07)


### Features

* ensure checkbox groups use fieldset and legend ([#3982](https://github.com/pressbooks/pressbooks/issues/3982)) ([35e9daa](https://github.com/pressbooks/pressbooks/commit/35e9daaf5ecc324021dcf8230ec5afffe1f0999b))


### Bug Fixes

* apply accessible name to custom styles editor ([#3983](https://github.com/pressbooks/pressbooks/issues/3983)) ([e09c781](https://github.com/pressbooks/pressbooks/commit/e09c781842066fd303c265607e98b52bec65b68d))
* display Thema qualifiers in Subjects metaboxes ([#3979](https://github.com/pressbooks/pressbooks/issues/3979)) ([aed7bff](https://github.com/pressbooks/pressbooks/commit/aed7bff7fe23108917f090f57289ef55a9fb51cd))


### Chores

* update to Thema 1.6 terms ([#3981](https://github.com/pressbooks/pressbooks/issues/3981)) ([a7a9953](https://github.com/pressbooks/pressbooks/commit/a7a99538e9edd09f798c69451b68365d64abb02b))

## [6.23.2](https://github.com/pressbooks/pressbooks/compare/6.23.1...6.23.2) (2025-04-01)


### Bug Fixes

* conditionally require physics ([#3973](https://github.com/pressbooks/pressbooks/issues/3973)) ([b9e77a2](https://github.com/pressbooks/pressbooks/commit/b9e77a218c605a865c6fb372bfc1ee10248ea342))


### Chores

* bump instantsearch.js from 4.78.0 to 4.78.1 in the npm-dependencies group ([#3971](https://github.com/pressbooks/pressbooks/issues/3971)) ([8dffa1b](https://github.com/pressbooks/pressbooks/commit/8dffa1bcfe5639541777ea41f997300335a048a8))
* bump instantsearch.js in the npm-dependencies group ([8dffa1b](https://github.com/pressbooks/pressbooks/commit/8dffa1bcfe5639541777ea41f997300335a048a8))

## [6.23.1](https://github.com/pressbooks/pressbooks/compare/6.23.0...6.23.1) (2025-03-26)


### Bug Fixes

* add `th` to row headers in the organize page for better a11y ([#3968](https://github.com/pressbooks/pressbooks/issues/3968)) ([754e6f7](https://github.com/pressbooks/pressbooks/commit/754e6f7bb25d89d9dbe4493f49e6d219255be8c8))
* recognize all supported math delimiters in web book interface ([#3969](https://github.com/pressbooks/pressbooks/issues/3969)) ([89c4869](https://github.com/pressbooks/pressbooks/commit/89c4869be6580b190fdaa2a1356c548b25f5f54f))

## [6.23.0](https://github.com/pressbooks/pressbooks/compare/6.22.4...6.23.0) (2025-03-24)


### Features

* Add PDF preview option to export page (and improve PDF preview on diagnostics page) ([#3939](https://github.com/pressbooks/pressbooks/issues/3939)) ([0344735](https://github.com/pressbooks/pressbooks/commit/034473547467b8e7a94f298e822d7c983726a11c))
* upgrade pb-mathjax, support for new inline delimiters ([#3925](https://github.com/pressbooks/pressbooks/issues/3925)) ([4f80bda](https://github.com/pressbooks/pressbooks/commit/4f80bdae222277ac278c51f97dcaf5dd2d02a3e9))


### Bug Fixes

* add aria-current to theme options page ([#3963](https://github.com/pressbooks/pressbooks/issues/3963)) ([1aba988](https://github.com/pressbooks/pressbooks/commit/1aba9888420cfcb4a0ecf4fba5a20ba17de432a4))
* add role presentation to license renderization image ([#3944](https://github.com/pressbooks/pressbooks/issues/3944)) ([32592ad](https://github.com/pressbooks/pressbooks/commit/32592adb1140603271337bc026602cad00da2bd2))
* contributor image removal ([#3958](https://github.com/pressbooks/pressbooks/issues/3958)) ([14b1bd7](https://github.com/pressbooks/pressbooks/commit/14b1bd78b043f7578ae913e9076c4fe10fcfe8bf))
* **deps:** update @pressbooks/reorderable-multiselect ([#3962](https://github.com/pressbooks/pressbooks/issues/3962)) ([040c080](https://github.com/pressbooks/pressbooks/commit/040c08095ea1121593cf6c7f181e8fa55f5ebab8))
* display math wrapper ([#3960](https://github.com/pressbooks/pressbooks/issues/3960)) ([8a1ef12](https://github.com/pressbooks/pressbooks/commit/8a1ef126b642ca7077777a43ba84377a447236fa))
* ensure that top nav items are accessible in mobile ([#3965](https://github.com/pressbooks/pressbooks/issues/3965)) ([795fa61](https://github.com/pressbooks/pressbooks/commit/795fa6107b81d164e633b1a12bebf9a310462693))
* properly label checkboxes on export page ([#3966](https://github.com/pressbooks/pressbooks/issues/3966)) ([571c82d](https://github.com/pressbooks/pressbooks/commit/571c82d92f00dd3f73aa1a4178a63d49c0854b79))
* remove link to Pressbooks.com from admin top nav-bar ([#3938](https://github.com/pressbooks/pressbooks/issues/3938)) ([41a2c30](https://github.com/pressbooks/pressbooks/commit/41a2c3097b766fcb609cc71fcf71cb03fa144182))
* resolve bug with taxonomy terms that use non-latin characters ([#3961](https://github.com/pressbooks/pressbooks/issues/3961)) ([d74b16d](https://github.com/pressbooks/pressbooks/commit/d74b16d446b654d1b0abf68059685469c6cd20b5))


### Chores

* add institution ([#3956](https://github.com/pressbooks/pressbooks/issues/3956)) ([01032ec](https://github.com/pressbooks/pressbooks/commit/01032ec7472f82b7e0bbc2b5609681352aaedc6e))
* bump @babel/runtime from 7.26.0 to 7.26.10 in the npm_and_yarn group ([#3957](https://github.com/pressbooks/pressbooks/issues/3957)) ([1c22eab](https://github.com/pressbooks/pressbooks/commit/1c22eaba00d223e8926dcb9ef2fdf900f49d56eb))
* bump @babel/runtime in the npm_and_yarn group ([1c22eab](https://github.com/pressbooks/pressbooks/commit/1c22eaba00d223e8926dcb9ef2fdf900f49d56eb))
* bump alpinejs from 3.14.8 to 3.14.9 in the npm-dependencies group ([#3952](https://github.com/pressbooks/pressbooks/issues/3952)) ([9aee8b2](https://github.com/pressbooks/pressbooks/commit/9aee8b227705153b71d17fe319f6a8323b305643))
* bump aws/aws-sdk-php from 3.340.4 to 3.342.2 in the composer-dependencies group ([#3941](https://github.com/pressbooks/pressbooks/issues/3941)) ([4438d7a](https://github.com/pressbooks/pressbooks/commit/4438d7a6f225ef8928fbef9570d7d62d6e948e11))
* bump aws/aws-sdk-php from 3.342.2 to 3.342.6 in the composer-dependencies group ([#3953](https://github.com/pressbooks/pressbooks/issues/3953)) ([22f9441](https://github.com/pressbooks/pressbooks/commit/22f9441d1d7837a822da5b0c2fb43a6fedfdd8d6))
* bump aws/aws-sdk-php from 3.342.6 to 3.342.11 in the composer-dependencies group ([#3967](https://github.com/pressbooks/pressbooks/issues/3967)) ([386586e](https://github.com/pressbooks/pressbooks/commit/386586ef151f27f59b67dcd1f44af15e13b6e1ff))
* bump aws/aws-sdk-php in the composer-dependencies group ([386586e](https://github.com/pressbooks/pressbooks/commit/386586ef151f27f59b67dcd1f44af15e13b6e1ff))
* bump aws/aws-sdk-php in the composer-dependencies group ([22f9441](https://github.com/pressbooks/pressbooks/commit/22f9441d1d7837a822da5b0c2fb43a6fedfdd8d6))
* bump aws/aws-sdk-php in the composer-dependencies group ([4438d7a](https://github.com/pressbooks/pressbooks/commit/4438d7a6f225ef8928fbef9570d7d62d6e948e11))
* bump instantsearch.js from 4.77.3 to 4.78.0 in the npm-dependencies group ([#3940](https://github.com/pressbooks/pressbooks/issues/3940)) ([c241080](https://github.com/pressbooks/pressbooks/commit/c241080e5547d7ff90ec88e8b26402705ba0ba45))
* bump instantsearch.js in the npm-dependencies group ([c241080](https://github.com/pressbooks/pressbooks/commit/c241080e5547d7ff90ec88e8b26402705ba0ba45))

## [6.22.4](https://github.com/pressbooks/pressbooks/compare/6.22.3...6.22.4) (2025-03-04)


### Bug Fixes

* improve conditional before removing H5P menu ([#3937](https://github.com/pressbooks/pressbooks/issues/3937)) ([83b2ab1](https://github.com/pressbooks/pressbooks/commit/83b2ab19b0c7b91477193cebc807521894824a7a))


### Chores

* bump php 8.2 tests matrix ([#3934](https://github.com/pressbooks/pressbooks/issues/3934)) ([ed86ad9](https://github.com/pressbooks/pressbooks/commit/ed86ad93172a245e8df2d58a64946b3b5bac5320))
* bump the composer-dependencies group with 3 updates ([#3933](https://github.com/pressbooks/pressbooks/issues/3933)) ([2fbd7d4](https://github.com/pressbooks/pressbooks/commit/2fbd7d4a75601df387a9a1a9751caed8ba80a39f))

## [6.22.3](https://github.com/pressbooks/pressbooks/compare/6.22.2...6.22.3) (2025-02-24)


### Bug Fixes

* remove cloning stats and h5p permissions for subscribers ([#3927](https://github.com/pressbooks/pressbooks/issues/3927)) ([116b3e0](https://github.com/pressbooks/pressbooks/commit/116b3e030bd0774c1854080985480a90c4624d6f))


### Chores

* bump aws/aws-sdk-php from 3.339.14 to 3.339.19 in the composer-dependencies group ([#3928](https://github.com/pressbooks/pressbooks/issues/3928)) ([1f54cbd](https://github.com/pressbooks/pressbooks/commit/1f54cbd646d01bf5721c1161827acbb218ce5988))
* bump aws/aws-sdk-php from 3.339.9 to 3.339.14 in the composer-dependencies group ([#3922](https://github.com/pressbooks/pressbooks/issues/3922)) ([44b3abd](https://github.com/pressbooks/pressbooks/commit/44b3abdb5188a46237a9b78090513bd2ba752c73))

## [6.22.2](https://github.com/pressbooks/pressbooks/compare/6.22.1...6.22.2) (2025-02-10)


### Chores

* bump instantsearch.js from 4.75.7 to 4.77.3 in the npm-dependencies group across 1 directory ([#3909](https://github.com/pressbooks/pressbooks/issues/3909)) ([21944a1](https://github.com/pressbooks/pressbooks/commit/21944a107c753ee2a369398f56d361bb2df03157))
* bump the composer-dependencies group across 1 directory with 3 updates ([#3916](https://github.com/pressbooks/pressbooks/issues/3916)) ([c52ff87](https://github.com/pressbooks/pressbooks/commit/c52ff87a6fac55e75baff566049a9e0c5f5983e1))
* bump yoast/phpunit-polyfills from 1.1.3 to 1.1.4 in the composer-dev-dependencies group ([#3915](https://github.com/pressbooks/pressbooks/issues/3915)) ([0da5456](https://github.com/pressbooks/pressbooks/commit/0da545687bb0b77eb12c29a0a0b4cd07a49dcf7c))

## [6.22.1](https://github.com/pressbooks/pressbooks/compare/6.22.0...6.22.1) (2025-01-15)


### Bug Fixes

* social media default values when empty ([#3893](https://github.com/pressbooks/pressbooks/issues/3893)) ([eea98e5](https://github.com/pressbooks/pressbooks/commit/eea98e5b93ca71a0bb0284822bb6cb8e8b86d910))


### Chores

* bump aws/aws-sdk-php from 3.336.8 to 3.336.13 in the composer-dependencies group ([#3896](https://github.com/pressbooks/pressbooks/issues/3896)) ([ff0fbf3](https://github.com/pressbooks/pressbooks/commit/ff0fbf332bd181fea9e368eec46f06f2aeea58d6))
* bump instantsearch.js from 4.75.6 to 4.75.7 in the npm-dependencies group ([#3895](https://github.com/pressbooks/pressbooks/issues/3895)) ([433bf68](https://github.com/pressbooks/pressbooks/commit/433bf68f417b034b1a9cc676b4372c830ccce286))
* bump nesbot/carbon from 2.72.5 to 2.72.6 in the composer group ([#3901](https://github.com/pressbooks/pressbooks/issues/3901)) ([387addf](https://github.com/pressbooks/pressbooks/commit/387addf2fb200f2f3b44c7ed8bca608b624bd384))
* bump yoast/phpunit-polyfills from 1.1.2 to 1.1.3 in the composer-dev-dependencies group ([#3897](https://github.com/pressbooks/pressbooks/issues/3897)) ([6300eac](https://github.com/pressbooks/pressbooks/commit/6300eac7deff20bd91bef2d600f8ce26207647e4))
* update matrix ([#3903](https://github.com/pressbooks/pressbooks/issues/3903)) ([971f1a0](https://github.com/pressbooks/pressbooks/commit/971f1a08da4ef13ac288c9a7decb22ff9ed319f7))

## [6.22.0](https://github.com/pressbooks/pressbooks/compare/6.21.3...6.22.0) (2025-01-06)


### Features

* add LinkedIn and Email sharing options, update Twitter, allow users to choose which to display ([#3870](https://github.com/pressbooks/pressbooks/issues/3870)) ([6a4cad9](https://github.com/pressbooks/pressbooks/commit/6a4cad9e4998d718fff60c7e96b9e1352a560cf6))
* remove LTI references ([#3871](https://github.com/pressbooks/pressbooks/issues/3871)) ([5b05891](https://github.com/pressbooks/pressbooks/commit/5b058914113d62f683a1374461216caed7dcd8bc))


### Bug Fixes

* add header_bg to customizer colors array ([#3867](https://github.com/pressbooks/pressbooks/issues/3867)) ([4d79dc0](https://github.com/pressbooks/pressbooks/commit/4d79dc06c6775f16a7d3ea75802183a6601eda64))
* allow webp uploads ([#3888](https://github.com/pressbooks/pressbooks/issues/3888)) ([36a3f33](https://github.com/pressbooks/pressbooks/commit/36a3f33a4624188a68a1ae48dae043063c7ba8de))
* drag and drop menu order ([#3872](https://github.com/pressbooks/pressbooks/issues/3872)) ([1f85f88](https://github.com/pressbooks/pressbooks/commit/1f85f880bc4bff63361833d5a7ef7ed77186ef7d))
* missing restore_current_blog call in getCoverThumbnail ([#3860](https://github.com/pressbooks/pressbooks/issues/3860)) ([20e81ca](https://github.com/pressbooks/pressbooks/commit/20e81ca29b9cae87b27e5ae6e9438b5ba9763b6c))
* remove unneeded filters & functions ([#3891](https://github.com/pressbooks/pressbooks/issues/3891)) ([cc19923](https://github.com/pressbooks/pressbooks/commit/cc19923f492443c8482e99278c62be29c9f2a838))
* replace Twitter references ([#3874](https://github.com/pressbooks/pressbooks/issues/3874)) ([47ce282](https://github.com/pressbooks/pressbooks/commit/47ce282744cbc763c5131cd6e1c16f8719761fc4))
* set media attributions to display by default ([#3875](https://github.com/pressbooks/pressbooks/issues/3875)) ([67c965b](https://github.com/pressbooks/pressbooks/commit/67c965b660b278a6ea1df6c4f1d686e351eecd43))


### Chores

* add requested institutions ([#3890](https://github.com/pressbooks/pressbooks/issues/3890)) ([69dbc49](https://github.com/pressbooks/pressbooks/commit/69dbc495142e8d500763b4bbc278e77c58169848))
* bump alpinejs from 3.14.3 to 3.14.5 in the npm-dependencies group ([#3859](https://github.com/pressbooks/pressbooks/issues/3859)) ([049b686](https://github.com/pressbooks/pressbooks/commit/049b68642686f28035c104dc9e38951885a1cbaf))
* bump alpinejs from 3.14.5 to 3.14.7 in the npm-dependencies group ([#3863](https://github.com/pressbooks/pressbooks/issues/3863)) ([e35e641](https://github.com/pressbooks/pressbooks/commit/e35e6410a9e2c8adccc61ffaf860b27c500e02ae))
* bump alpinejs from 3.14.7 to 3.14.8 in the npm-dependencies group ([#3885](https://github.com/pressbooks/pressbooks/issues/3885)) ([0a8413a](https://github.com/pressbooks/pressbooks/commit/0a8413ae6b68cab8f78a899896aef9dc4ef53987))
* bump aws/aws-sdk-php from 3.332.0 to 3.334.1 in the composer-dependencies group ([#3864](https://github.com/pressbooks/pressbooks/issues/3864)) ([4295475](https://github.com/pressbooks/pressbooks/commit/42954750631c34d42a2381a011ba1e8f82c1754c))
* bump aws/aws-sdk-php from 3.334.1 to 3.334.6 in the composer-dependencies group ([#3869](https://github.com/pressbooks/pressbooks/issues/3869)) ([8e512c4](https://github.com/pressbooks/pressbooks/commit/8e512c4ff0c969b919b37a9e83d20967b4c6bd12))
* bump aws/aws-sdk-php from 3.336.6 to 3.336.8 in the composer-dependencies group ([#3892](https://github.com/pressbooks/pressbooks/issues/3892)) ([dda069f](https://github.com/pressbooks/pressbooks/commit/dda069fa9d9d06792e6b23a8f5dd86722be3a85c))
* bump instantsearch.js from 4.75.5 to 4.75.6 in the npm-dependencies group ([#3868](https://github.com/pressbooks/pressbooks/issues/3868)) ([c946e69](https://github.com/pressbooks/pressbooks/commit/c946e697d55ca270970a3b8e9272a97ae48526d2))
* bump the composer-dependencies group across 1 directory with 2 updates ([#3884](https://github.com/pressbooks/pressbooks/issues/3884)) ([da0e487](https://github.com/pressbooks/pressbooks/commit/da0e487f9c70b60255ffd7ccbe7fcb40fc2dfac6))
* bump the composer-dependencies group with 3 updates ([#3858](https://github.com/pressbooks/pressbooks/issues/3858)) ([8c27049](https://github.com/pressbooks/pressbooks/commit/8c27049f867d2ffde73425e879f1b7992ec1a382))
* reuse objects to csv function ([#3862](https://github.com/pressbooks/pressbooks/issues/3862)) ([06f7615](https://github.com/pressbooks/pressbooks/commit/06f7615a20952832ebb0e71b210bef30ba57d2eb))

## [6.21.3](https://github.com/pressbooks/pressbooks/compare/6.21.2...6.21.3) (2024-11-25)


### Chores

* bump aws/aws-sdk-php from 3.328.0 to 3.330.0 in the composer-dependencies group ([#3854](https://github.com/pressbooks/pressbooks/issues/3854)) ([12a8db5](https://github.com/pressbooks/pressbooks/commit/12a8db583e1df74eb27d6c1877fbbb5edf79c3f1))
* bump test matrix wp version ([#3856](https://github.com/pressbooks/pressbooks/issues/3856)) ([6eaa8f1](https://github.com/pressbooks/pressbooks/commit/6eaa8f1e921419add29b8a0fceaff39837ce5c77))

## [6.21.2](https://github.com/pressbooks/pressbooks/compare/6.21.1...6.21.2) (2024-11-20)


### Chores

* bump codecov/codecov-action from 4 to 5 ([#3850](https://github.com/pressbooks/pressbooks/issues/3850)) ([62ba145](https://github.com/pressbooks/pressbooks/commit/62ba1456e5ceaa7355fc2321a85aa1e5586361a7))
* bump instantsearch.js from 4.75.4 to 4.75.5 in the npm-dependencies group ([#3849](https://github.com/pressbooks/pressbooks/issues/3849)) ([be49048](https://github.com/pressbooks/pressbooks/commit/be49048e41b781c99b8df3ba681c1f65317deee9))
* bump the composer-dependencies group with 4 updates ([#3848](https://github.com/pressbooks/pressbooks/issues/3848)) ([c85e43b](https://github.com/pressbooks/pressbooks/commit/c85e43b18b03def81009580032832409bf239f3c))

## [6.21.1](https://github.com/pressbooks/pressbooks/compare/6.21.0...6.21.1) (2024-11-14)


### Bug Fixes

* copyright attribution ([#3843](https://github.com/pressbooks/pressbooks/issues/3843)) ([c6f5059](https://github.com/pressbooks/pressbooks/commit/c6f505968d955707a312a55c5d1fcdd3560c5117))


### Chores

* remove duplicated prefix ([#3847](https://github.com/pressbooks/pressbooks/issues/3847)) ([51db88b](https://github.com/pressbooks/pressbooks/commit/51db88b2b5009b9bb53d692ef4c5ca4e12af7cb5))
* update heroicons webfont, includes entire solid and outline ([#3844](https://github.com/pressbooks/pressbooks/issues/3844)) ([bf5a8d1](https://github.com/pressbooks/pressbooks/commit/bf5a8d1f4e7f93ce7155fb99a42e8964e2415952))
* update heroicons webfont, includes entire solid and outline iconset ([bf5a8d1](https://github.com/pressbooks/pressbooks/commit/bf5a8d1f4e7f93ce7155fb99a42e8964e2415952))

## [6.21.0](https://github.com/pressbooks/pressbooks/compare/6.20.6...6.21.0) (2024-11-12)


### Features

* update post_modified fields when menu_order is updated ([7bf9b7d](https://github.com/pressbooks/pressbooks/commit/7bf9b7da1eccf8ceab099732946c896ba02b02ba))


### Bug Fixes

* fix: prevent subscriber role when not needed ([edd81b3](https://github.com/pressbooks/pressbooks/commit/edd81b39cebd3a4a6c365d2f2ae440e224947fa8))

### Chores

* chore: bump instantsearch.js from 4.75.3 to 4.75.4 in the npm-dependencies group ([f467c8f](https://github.com/pressbooks/pressbooks/commit/f467c8fa05f8c2dcada37d46067a915a84a3ff5f))

## [6.20.6](https://github.com/pressbooks/pressbooks/compare/6.20.5...6.20.6) (2024-11-07)


### Chores

* add requested Colorado institution ([#3822](https://github.com/pressbooks/pressbooks/issues/3822)) ([9c4a841](https://github.com/pressbooks/pressbooks/commit/9c4a841c488210a9dee72e608f108e65fca0425d))
* bump elliptic from 6.5.7 to 6.6.0 in the npm_and_yarn group ([#3821](https://github.com/pressbooks/pressbooks/issues/3821)) ([1638917](https://github.com/pressbooks/pressbooks/commit/163891728c102c4038abd2ea0292d81e1bcb339b))
* bump instantsearch.js from 4.75.1 to 4.75.3 in the npm-dependencies group ([#3820](https://github.com/pressbooks/pressbooks/issues/3820)) ([4f86310](https://github.com/pressbooks/pressbooks/commit/4f86310205b5ee1b6b9c45a600116960bcb49368))
* bump symfony/http-foundation from 5.4.42 to 5.4.46 in the composer group ([#3838](https://github.com/pressbooks/pressbooks/issues/3838)) ([013e292](https://github.com/pressbooks/pressbooks/commit/013e29289b6a037e9f521bd17ee5ad809d8352ca))
* bump symfony/process from 6.4.13 to 6.4.14 in the composer group ([#3836](https://github.com/pressbooks/pressbooks/issues/3836)) ([c14562a](https://github.com/pressbooks/pressbooks/commit/c14562a46b62ec07f7bbc52376c99a470622f8c5))
* bump the composer-dependencies group with 2 updates ([#3824](https://github.com/pressbooks/pressbooks/issues/3824)) ([20a1116](https://github.com/pressbooks/pressbooks/commit/20a1116025d175d44f7f86252cf879145ed8f1b9))
* revert previous commit, put Colorado Anschutz Medical at the bottom of the list ([#3823](https://github.com/pressbooks/pressbooks/issues/3823)) ([5c51166](https://github.com/pressbooks/pressbooks/commit/5c51166d969b6fad0ff5a83f4cf139e9e900fd00))
* update Lemoore College name  ([#3834](https://github.com/pressbooks/pressbooks/issues/3834)) ([4588fc5](https://github.com/pressbooks/pressbooks/commit/4588fc59282b065e5f58c7fd87cebf2a4affbdb6))

## [6.20.5](https://github.com/pressbooks/pressbooks/compare/6.20.4...6.20.5) (2024-10-23)


### Bug Fixes

* avoid null return in getSubmenuBySlug method ([#3812](https://github.com/pressbooks/pressbooks/issues/3812)) ([64ad8ab](https://github.com/pressbooks/pressbooks/commit/64ad8ab18afe181875543faeec3e48642a07ec94))

## [6.20.4](https://github.com/pressbooks/pressbooks/compare/6.20.3...6.20.4) (2024-10-16)


### Bug Fixes

* default book theme needs to be accessible ([#3809](https://github.com/pressbooks/pressbooks/issues/3809)) ([92ecf71](https://github.com/pressbooks/pressbooks/commit/92ecf71924cebe94c18d1fb7bd52c83643bf3dfb))

## [6.20.3](https://github.com/pressbooks/pressbooks/compare/6.20.2...6.20.3) (2024-09-26)


### Bug Fixes

* apply the_content filter before rendering footnotes for EPUB and PDF export routines ([#3788](https://github.com/pressbooks/pressbooks/issues/3788)) ([c65187c](https://github.com/pressbooks/pressbooks/commit/c65187c4747faa45c73b9d64965b16cc2db83fe5))
* avoid applying shortcodes during mathjax content analysis ([#3795](https://github.com/pressbooks/pressbooks/issues/3795)) ([05d9d21](https://github.com/pressbooks/pressbooks/commit/05d9d21024794bc3c56a3efa36332ce8142a08da))
* do not apply shortcodes during mathjax content analysis ([05d9d21](https://github.com/pressbooks/pressbooks/commit/05d9d21024794bc3c56a3efa36332ce8142a08da))
* render mathjax formulas within glossary terms & tablepress tables ([#3793](https://github.com/pressbooks/pressbooks/issues/3793)) ([6b1862e](https://github.com/pressbooks/pressbooks/commit/6b1862e7289f180811b054b5ebeae5d186a27c50))

## [6.20.2](https://github.com/pressbooks/pressbooks/compare/6.20.1...6.20.2) (2024-09-05)


### Bug Fixes

* hide full plugin menu in books for network managers ([#3777](https://github.com/pressbooks/pressbooks/issues/3777)) ([c5197a9](https://github.com/pressbooks/pressbooks/commit/c5197a98f2492e9c2c68a95e9a92d5ca69b6815e))
* Update Yukon University name ([#3776](https://github.com/pressbooks/pressbooks/issues/3776)) ([922cef4](https://github.com/pressbooks/pressbooks/commit/922cef4727bee662e102a568db05987ffd45addd))

## [6.20.1](https://github.com/pressbooks/pressbooks/compare/6.20.0...6.20.1) (2024-08-29)


### Bug Fixes

* append hooks in noon admin context ([#3773](https://github.com/pressbooks/pressbooks/issues/3773)) ([346a51b](https://github.com/pressbooks/pressbooks/commit/346a51b5fbfa8054983222f56f6b83169f03bd01))

## [6.20.0](https://github.com/pressbooks/pressbooks/compare/6.19.2...6.20.0) (2024-08-29)


### Features

* add default value for permissive_private_content option ([#3767](https://github.com/pressbooks/pressbooks/issues/3767)) ([96f7a26](https://github.com/pressbooks/pressbooks/commit/96f7a263a55a4a6df625ed847edbf93c5bf5fa6e))


### Bug Fixes

* remove user from pb_network_managers on super admin revoke or de… ([#3771](https://github.com/pressbooks/pressbooks/issues/3771)) ([d32705b](https://github.com/pressbooks/pressbooks/commit/d32705b6c901dfb1f10df01f8ec66844349d98f3))

## [6.19.2](https://github.com/pressbooks/pressbooks/compare/6.19.1...6.19.2) (2024-08-05)


### Bug Fixes

* user menu priority ([#3747](https://github.com/pressbooks/pressbooks/issues/3747)) ([9c5c1ea](https://github.com/pressbooks/pressbooks/commit/9c5c1ea42abfc413757d22f6c8cc346b46a8820c))

## [6.19.1](https://github.com/pressbooks/pressbooks/compare/6.19.0...6.19.1) (2024-07-18)


### Bug Fixes

* remove patterns submenu item ([#3742](https://github.com/pressbooks/pressbooks/issues/3742)) ([c4578c6](https://github.com/pressbooks/pressbooks/commit/c4578c6f1c0af0d97fc35e121ca25e58329f8fdd))

## [6.19.0](https://github.com/pressbooks/pressbooks/compare/6.18.2...6.19.0) (2024-06-20)


### Features

* add filters for pb_sanitize_webbook_content config and spec ([#3609](https://github.com/pressbooks/pressbooks/issues/3609)) ([4a968c7](https://github.com/pressbooks/pressbooks/commit/4a968c77fa786f97af5b9894cd8d47bd28b049cd))

## [6.18.2](https://github.com/pressbooks/pressbooks/compare/6.18.1...6.18.2) (2024-06-19)


### Bug Fixes

* dependabot and ci updates ([#3709](https://github.com/pressbooks/pressbooks/issues/3709)) ([7f05263](https://github.com/pressbooks/pressbooks/commit/7f05263b63f33a26a73501255916eca5d0390bcb))
* replace outdated link ([#3704](https://github.com/pressbooks/pressbooks/issues/3704)) ([3a3285f](https://github.com/pressbooks/pressbooks/commit/3a3285f118df55bb6ca3e1c232218ab632131dd8))
* typo ([#3699](https://github.com/pressbooks/pressbooks/issues/3699)) ([12fbe55](https://github.com/pressbooks/pressbooks/commit/12fbe558efd06cf1cb14fd347af222b4d101a246))
