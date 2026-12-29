# Changelog

## [2.1.0](https://github.com/cgoIT/contao-cmace-bundle/compare/v2.0.0...v2.1.0) (2026-12-29)


### Features

* link events to their news item in the fixed period event lists ([a064b41](https://github.com/cgoIT/contao-cmace-bundle/commit/a064b414ed0c4c17a73b6dfbd854f9917b0bc59b))
* link events to their news item in the fixed period event lists ([3fd52ef](https://github.com/cgoIT/contao-cmace-bundle/commit/3fd52ef076348cb7a1ab8a9973cc54efa6ff6b4e))

## [2.0.0](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.4.0...v2.0.0) (2026-12-23)


### ⚠ BREAKING CHANGES

* Contao 5.3 is no longer supported, 5.7 is the minimum. The templates are now mod_eventlist_fixedrange.html.twig and ce_eventlist_fixedrange.html.twig. Own .html5 overrides do not work with Contao 6.
* PHP 8.2 and Contao 4.13 are no longer supported.

### Features

* require PHP 8.3 and Contao 5.3 or higher ([6fb2ceb](https://github.com/cgoIT/contao-cmace-bundle/commit/6fb2ceb786ee44a9977023214cc5810fee27e933))
* support Contao 5.7 and 6, replace the html5 templates with Twig ([d7d7a04](https://github.com/cgoIT/contao-cmace-bundle/commit/d7d7a04f66c9c37af47f867c1e1afab300abe123))


### Bug Fixes

* keep content elements of other bundles in the events group ([67f0a54](https://github.com/cgoIT/contao-cmace-bundle/commit/67f0a5436fbfe9078f708b346552ac646b722a7f))
* open the event reader from the content element in Contao 5 ([a46003f](https://github.com/cgoIT/contao-cmace-bundle/commit/a46003fe35239b9d9675eaed40bfdd39eb145c57))


### Miscellaneous Chores

* let composer all run fix-tools ([d81aae2](https://github.com/cgoIT/contao-cmace-bundle/commit/d81aae27e29c02c64881365220d4db4fe1933d06))
* stop tracking .tool-versions ([17baf8c](https://github.com/cgoIT/contao-cmace-bundle/commit/17baf8cf7952ebd111051637292d082b1c3625c2))

## [1.4.0](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.3.12...v1.4.0) (2026-08-07)


### Features

* add rangeFrom and rangeTo to template ([15e6069](https://github.com/cgoIT/contao-cmace-bundle/commit/15e6069d8734605a7966edb5b71b110dabc95ae7))

## [1.3.12](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.3.11...v1.3.12) (2026-03-27)


### Miscellaneous Chores

* integrate twig-cs-fixer ([e56a53d](https://github.com/cgoIT/contao-cmace-bundle/commit/e56a53d9dad86526e211eca8263e4d4be8471a6f))

## [1.3.11](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.3.10...v1.3.11) (2026-03-27)


### Miscellaneous Chores

* update copyright header ([ef61504](https://github.com/cgoIT/contao-cmace-bundle/commit/ef61504895f747a645e1d00a55de5e43e345997f))

## [1.3.10](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.3.9...v1.3.10) (2025-08-19)


### Miscellaneous Chores

* update version contraints ([799488a](https://github.com/cgoIT/contao-cmace-bundle/commit/799488ae86a3ee3375e134c3debe7e48c9a63007))

## [1.3.9](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.3.8...v1.3.9) (2025-03-18)


### Bug Fixes

* remove unused column cmaceEvents ([c33f9dd](https://github.com/cgoIT/contao-cmace-bundle/commit/c33f9dd5fa7a04e84ce326ae066e9048e54c20f9))

## [1.3.8](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.3.7...v1.3.8) (2025-03-13)


### Miscellaneous Chores

* fix build-tools errors ([dbbbdc1](https://github.com/cgoIT/contao-cmace-bundle/commit/dbbbdc19219ab65b2f254afb62b2fa75913fc7df))

## [1.3.7](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.3.6...v1.3.7) (2025-02-11)


### Miscellaneous Chores

* fix copyright ([94f8975](https://github.com/cgoIT/contao-cmace-bundle/commit/94f89755d2ae9cd8a468c1f6954d09be94bdb47b))

## [1.3.6](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.3.5...v1.3.6) (2024-12-03)


### Bug Fixes

* use Doctrine Schema Representation for db columns ([b8edc24](https://github.com/cgoIT/contao-cmace-bundle/commit/b8edc24cf374ad0a4c366d8a3a06e1c4b99f7bcf))

## [1.3.5](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.3.4...v1.3.5) (2024-05-02)


### Miscellaneous Chores

* add shadow dependencies ([d13a7a2](https://github.com/cgoIT/contao-cmace-bundle/commit/d13a7a209e2388a90ce632204f310608d1859900))
* minor adjustments in composer.json ([547ed91](https://github.com/cgoIT/contao-cmace-bundle/commit/547ed91e1d3289d25e4b905c3bea3bee9a7610d3))

## [1.3.4](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.3.3...v1.3.4) (2024-04-04)


### Bug Fixes

* change column types to prevent "row to large" errors ([7e61f2b](https://github.com/cgoIT/contao-cmace-bundle/commit/7e61f2b87ab38f95f599f6496a15f719003a3a1f))

## [1.3.3](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.3.2...v1.3.3) (2024-03-22)


### Miscellaneous Chores

* compatibility with php 8.3 ([9313aa5](https://github.com/cgoIT/contao-cmace-bundle/commit/9313aa5009bd70dc1615289010c9280d11d65742))

## [1.3.2](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.3.1...v1.3.2) (2024-03-20)


### Bug Fixes

* fix minor bug for contao 5 ([97c7473](https://github.com/cgoIT/contao-cmace-bundle/commit/97c7473702010e0651f7b895c2775d6fa3a8807d))

## [1.3.1](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.3.0...v1.3.1) (2024-03-18)


### Bug Fixes

* fix error on news copy when fixed range element is used ([d7397b4](https://github.com/cgoIT/contao-cmace-bundle/commit/d7397b4c939fb5cdc23cfc6c50d9eb275b237ab3))


### Miscellaneous Chores

* fix ecs errors ([fdce397](https://github.com/cgoIT/contao-cmace-bundle/commit/fdce3976b91bb5c0cee22ca59aa1d7f2f8803c19))

## [1.3.0](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.2.2...v1.3.0) (2023-11-28)


### Features

* compatibility with contao 5 ([e49a50b](https://github.com/cgoIT/contao-cmace-bundle/commit/e49a50b6caff574d776619f00d66757a55c116d7))

## [1.2.2](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.2.1...v1.2.2) (2023-11-13)


### Bug Fixes

* fix ecs and rector errors ([4932aa4](https://github.com/cgoIT/contao-cmace-bundle/commit/4932aa42199e022847d740d8915c2b9b8f173e9c))
* fix ecs and rector errors ([a2b6a06](https://github.com/cgoIT/contao-cmace-bundle/commit/a2b6a06808c79dee01836934a411841b8b7e63b4))
* fix ecs and rector errors ([3321d24](https://github.com/cgoIT/contao-cmace-bundle/commit/3321d2455e13e9d3c544cd0868f67ecbf5d2da55))
* fix ecs and rector errors ([257ee33](https://github.com/cgoIT/contao-cmace-bundle/commit/257ee33a0f1d59100007b9b7fb7eda634ffed0ad))
* fix setup with new project structure after refactoring ([fc5f124](https://github.com/cgoIT/contao-cmace-bundle/commit/fc5f1248f70d25d963036944ff1011215f77b823))

## [1.2.1](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.2.0...v1.2.1) (2023-11-07)


### Miscellaneous Chores

* add funding links ([d388071](https://github.com/cgoIT/contao-cmace-bundle/commit/d388071754365a97913ef2e7505a89c236242a4c))
* add issue and pr templates ([a6c8559](https://github.com/cgoIT/contao-cmace-bundle/commit/a6c855917543f5ff78871872d7bbec4c9ab0c279))

## [1.2.0](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.1.0...v1.2.0) (2023-11-06)


### Features

* add english translation ([d81b4d0](https://github.com/cgoIT/contao-cmace-bundle/commit/d81b4d0c4bc2c62b23a16af02087c87cc89d8371))

## [1.1.0](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.0.2...v1.1.0) (2023-10-31)


### Features

* add option to link a news entry to an event ([22cf92b](https://github.com/cgoIT/contao-cmace-bundle/commit/22cf92b16eed04f410a85315333b7317424f8017))


### Bug Fixes

* fix ecs issues ([a0f65d7](https://github.com/cgoIT/contao-cmace-bundle/commit/a0f65d7a24e0801f72207bdf4412680ab92290bb))

## [1.0.2](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.0.1...v1.0.2) (2023-10-15)


### Bug Fixes

* bundle and extension should be prefixed with "cgoit" instead of "contao" ([82e82ea](https://github.com/cgoIT/contao-cmace-bundle/commit/82e82eaab82b30efaa6395393e197fdae7881e7f))

## [1.0.1](https://github.com/cgoIT/contao-cmace-bundle/compare/v1.0.0...v1.0.1) (2023-10-10)


### Bug Fixes

* fix content element ([438256d](https://github.com/cgoIT/contao-cmace-bundle/commit/438256d7fd0308a146cb0456b6279f47bcc9241e))

## 1.0.0 (2023-10-10)


### Features

* create first working version, needs some adjustments regarding reusing a module as a content element ([63219a7](https://github.com/cgoIT/contao-cmace-bundle/commit/63219a76df873c44babfd8fb741ff7ba23948bbc))


### Bug Fixes

* fix ecs errors ([ca2b390](https://github.com/cgoIT/contao-cmace-bundle/commit/ca2b390173863399148502322acd3bb98f36298c))


### Miscellaneous Chores

* initial commit ([51a7f5b](https://github.com/cgoIT/contao-cmace-bundle/commit/51a7f5b411ec48d1e54cde53bac97c24f4813a99))
