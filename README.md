# Austral Contracts

[![Version](https://img.shields.io/packagist/v/austral/contracts?label=version)](https://packagist.org/packages/austral/contracts)
[![CI](https://github.com/austral-project/contracts/actions/workflows/ci.yml/badge.svg?branch=4.x)](https://github.com/austral-project/contracts/actions/workflows/ci.yml)
[![PHP](https://img.shields.io/packagist/dependency-v/austral/contracts/php?version=4.x-dev)](https://packagist.org/packages/austral/contracts)
[![Symfony](https://img.shields.io/badge/symfony-7.4-black)](https://symfony.com/releases/7.4)
[![License](https://img.shields.io/github/license/austral-project/contracts)](LICENSE)

Shared abstractions of the [Austral](https://austral.dev) bundles: interfaces, small value objects and enums.

This is **layer 0** of Austral V4. Every Austral bundle may depend on it; it depends on no Austral bundle.
When a bundle needs something from another bundle that is not below it, it goes through a contract defined here,
never through the concrete classes of the other bundle.

## Installation

```bash
composer require austral/contracts
```

Requires PHP 8.4 or higher. It is not a Symfony bundle: there is nothing to register in `config/bundles.php`.

## Content

| Namespace | Contract | Implemented by |
|-----------|----------|----------------|
| `Austral\Contracts\Entity` | `EntityInterface` | entity-bundle (`Entity`) |
| `Austral\Contracts\Translate` | `TranslateMasterInterface`, `TranslateChildInterface` | entity-translate-bundle |
| `Austral\Contracts\File` | `FileInterface`, `CropperInterface` | entity-file-bundle |
| `Austral\Contracts\Domain` | `FilterByDomainInterface` | domain-bundle |
| `Austral\Contracts\Link` | `LinkResolverInterface`, `ResolvedLink` | seo-bundle |
| `Austral\Contracts\Enum` | `PublicationStatus` | — |
| `Austral\Contracts\Action` | `Action`, `ActionGroup` | used by list-bundle, form-bundle and admin-bundle (`FormAction`) |
| `Austral\Contracts\Trash` | `TrashableInterface` | the entities of the application or of a bundle; used by trash-bundle |

### Internal links

```php
use Austral\Contracts\Link\LinkResolverInterface;

final class LinkRenderer
{
  public function __construct(private ?LinkResolverInterface $linkResolver = null) {}

  public function url(string $entityClass, string $id): ?string
  {
    // Without seo-bundle there is no resolver: internal links are not resolved.
    return $this->linkResolver?->resolve($entityClass, $id)?->url;
  }
}
```

### Actions

`Action` is a link or a button of a list or of a page: the row actions and the global actions of list-bundle
(`ListMapper::addRowAction()`, `addAction()`), the actions of a form of form-bundle (`FormMapper::addAction()`).
`buildView($item)` returns its view, or `null` when it is not granted for the item; a theme renders it.

```php
use Austral\Contracts\Action\Action;
use Austral\Contracts\Action\ActionGroup;

$edit = new Action('edit', [
  'url' => fn (Page $page): string => $urls->generate('page_edit', ['id' => $page->getId()]),
  'picto' => 'austral-picto/edit',
  'granted' => $canEdit,
]);
$preview = new Action('preview', ['url' => $previewUrl, 'target' => '_blank']);

$more = (new ActionGroup('more'))->add($edit)->add($preview);
$view = $more->buildView($page); // null when none of its actions is granted and it has no URL
```

| Option | Default | |
|---|---|---|
| `label` | `actions.{name}` | Translation key |
| `label_parameters`, `translation_domain` | `[]`, `null` | `null`: the domain of the list or of the page |
| `url` | `null` | string or `Closure(?item): ?string`; without URL the view is a button |
| `picto`, `class` | `null` | |
| `theme`, `color` | `null` | Style and color of the button; `null`: chosen by the theme |
| `is_internal` | `true` | `false`: a normal link, not loaded by the ReloadTrigger module of design-bundle |
| `target` | `null` | Target of the link; the themes of design-bundle never load a link with `_blank` by the ReloadTrigger module |
| `attr` | `[]` | array or `Closure(?item): array` |
| `granted` | `true` | bool or `Closure(?item): bool`; a refused action has no view (`null`) |
| `data_url` | `false` | A `<button data-url="...">` instead of a link |
| `keyboard_shortcut` | `null` | `data-keyboard-shortcut` |

The view: `name`, `widget` (`action` or `group`), `label`, `label_parameters`, `translation_domain`, `url`, `tag`
(`a` or `button`), `picto`, `class`, `theme`, `color`, `is_internal`, `target`, `attr`, `actions` (the views of the
actions of a group). A child class adds its own options in `configureOptions()` (call `parent::configureOptions()`
first) and its own keys in `buildView()`, as `FormAction` of admin-bundle (`method`).

## Rules

What can go in this package:

- interfaces, enums, value objects and events shared by **several** bundles, and the actions of the lists and
  of the forms (`Action`, `ActionGroup`);
- no service, no configuration, no Symfony bundle class;
- no reference to an Austral bundle nor to `App\` (checked by `tests/ContractsTest.php`);
- dependencies limited to `doctrine/collections`, `symfony/http-foundation` and `symfony/options-resolver`
  (the options of `Action`).

A contract used by a single bundle, or only by bundles that already depend on its owner, stays in that bundle.

## Development

```bash
composer install
composer test
composer stan
```

## License

MIT, see [LICENSE](LICENSE).

## Credits

Created by [Matthieu Beurel](https://www.mbeurel.com). Sponsored by [Yipikai Studio](https://yipikai.studio).
