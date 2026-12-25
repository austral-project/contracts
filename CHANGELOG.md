# Changelog

All notable changes to this package are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html). All Austral bundles share the same major and minor version.

## [Unreleased]

### Added

First version of `austral/contracts`, the layer 0 package of Austral V4.

- `Entity\EntityInterface` (from entity-bundle `Austral\EntityBundle\Entity\EntityInterface`)
- `Translate\TranslateMasterInterface`, `Translate\TranslateChildInterface` (from entity-translate-bundle)
- `File\FileInterface` (from entity-file-bundle)
- `File\CropperInterface` (from entity-file-bundle `Austral\EntityFileBundle\Entity\Interfaces\CropperInterface`)
- `Domain\FilterByDomainInterface` (from http-bundle), with the `DOMAIN_ID_MASTER` constant
- `Link\LinkResolverInterface` and `Link\ResolvedLink`: internal link resolution, implemented by seo-bundle
- `Enum\PublicationStatus`: `published`, `unpublished`, `draft`
- `Trash\TrashableInterface`: marker (no method) of an entity whose deletion may go to the trash (trash-bundle)
- `Action\Action` and `Action\ActionGroup` (moved from list-bundle `Austral\ListBundle\Action\`, same options and same
  view): an action of a list or of a page, a link or a button (`buildView()`), shared by list-bundle (`ListMapper`),
  form-bundle (`FormMapper::addAction()`) and admin-bundle (`FormAction`)
- Dependency `symfony/options-resolver` (`^7.4`), used by `Action`
- Tests of `Action` and `ActionGroup` (moved from list-bundle)

### Changed

- `Action\Action`: the option `target` only accepts `null`, `_self`, `_blank`, `_parent` or `_top`

- **BREAKING** Every PHP file is in strict mode (`declare(strict_types=1)`): a scalar of the wrong type given to a method of the bundle (an `int` for a `string`, a numeric string for an `int`…) throws a `TypeError` instead of being converted

### Fixed

### Removed

[Unreleased]: https://github.com/austral-project/contracts/commits/4.x
