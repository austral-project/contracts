<?php

/*
 * This file is part of the Austral Contracts package.
 *
 * (c) Austral <support@austral.dev>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace Austral\Contracts\Tests\Action;

use Austral\Contracts\Action\Action;
use Austral\Contracts\Action\ActionGroup;
use Austral\Contracts\Tests\Fixtures\Article;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;

/**
 * Austral Action Test.
 *
 * Moved from list-bundle (Austral\ListBundle\Action) with the classes.
 *
 * @author Matthieu Beurel <matthieu@austral.dev>
 */
#[CoversClass(Action::class)]
#[CoversClass(ActionGroup::class)]
final class ActionTest extends TestCase
{
  /**
   * testTheView
   *
   * @return void
   */
  public function testTheView(): void
  {
    $view = new Action('create', ['url' => '/create', 'picto' => 'austral-picto-plus', 'class' => 'primary'])->buildView();

    self::assertSame([
      'name' => 'create',
      'widget' => 'action',
      'label' => 'actions.create',
      'label_parameters' => [],
      'translation_domain' => null,
      'url' => '/create',
      'tag' => 'a',
      'picto' => 'austral-picto-plus',
      'class' => 'primary',
      'theme' => null,
      'color' => null,
      'is_internal' => true,
      'target' => null,
      'attr' => [],
      'actions' => [],
    ], $view);
  }

  /**
   * testTheNameAndTheResolvedOptions
   *
   * @return void
   */
  public function testTheNameAndTheResolvedOptions(): void
  {
    $action = new Action('create', ['picto' => 'austral-picto-plus']);

    self::assertSame('create', $action->getName());
    self::assertSame('austral-picto-plus', $action->getOptions()['picto']);
    self::assertSame('actions.create', $action->getOptions()['label']);
    self::assertTrue($action->getOptions()['is_internal']);
    self::assertNull($action->getOptions()['target']);
  }

  /**
   * testTheThemeAndTheColorOfTheButton
   *
   * @return void
   */
  public function testTheThemeAndTheColorOfTheButton(): void
  {
    $view = new Action('export', ['url' => '/export', 'theme' => 'outline', 'color' => 'tertiary'])->buildView();

    self::assertSame('outline', $view['theme'] ?? null);
    self::assertSame('tertiary', $view['color'] ?? null);
  }

  /**
   * testAnExternalLinkInANewTab
   *
   * @return void
   */
  public function testAnExternalLinkInANewTab(): void
  {
    $view = new Action('website', ['url' => 'https://austral.dev', 'is_internal' => false, 'target' => '_blank'])->buildView();

    self::assertFalse($view['is_internal'] ?? null);
    self::assertSame('_blank', $view['target'] ?? null);
  }

  /**
   * testTheTargetIsAKnownTarget
   *
   * @return void
   */
  public function testTheTargetIsAKnownTarget(): void
  {
    foreach ([null, '_self', '_blank', '_parent', '_top'] as $target)
    {
      self::assertSame($target, new Action('website', ['target' => $target])->getOptions()['target']);
    }
    foreach (['_BLANK', 'austral', 'javascript:alert(1)', ''] as $target)
    {
      try
      {
        new Action('website', ['target' => $target]);
        self::fail(\sprintf('The target "%s" is refused.', $target));
      }
      catch (InvalidOptionsException)
      {
        self::addToAssertionCount(1);
      }
    }
  }

  /**
   * testIsInternalIsABoolean
   *
   * @return void
   */
  public function testIsInternalIsABoolean(): void
  {
    $this->expectException(InvalidOptionsException::class);
    new Action('website', ['is_internal' => 'no']);
  }

  /**
   * testTheThemeIsAString
   *
   * @return void
   */
  public function testTheThemeIsAString(): void
  {
    $this->expectException(InvalidOptionsException::class);
    new Action('export', ['theme' => true]);
  }

  /**
   * testTheUrlAndTheAttributesOfAnItem
   *
   * @return void
   */
  public function testTheUrlAndTheAttributesOfAnItem(): void
  {
    $action = new Action('delete', [
      'url' => static fn (Article $article): string => "/articles/{$article->id}/delete",
      'attr' => static fn (Article $article): array => ['data-remove-element' => "#row-{$article->id}"],
    ]);

    $view = $action->buildView(new Article(9));

    self::assertNotNull($view);
    self::assertSame('/articles/9/delete', $view['url']);
    self::assertSame(['data-remove-element' => '#row-9'], $view['attr']);
  }

  /**
   * testDataUrlRendersAButton
   *
   * @return void
   */
  public function testDataUrlRendersAButton(): void
  {
    $view = new Action('refresh', ['url' => '/refresh', 'data_url' => true, 'keyboard_shortcut' => 'r', 'attr' => ['data-a' => 'b']])->buildView();

    self::assertNotNull($view);
    self::assertSame('button', $view['tag']);
    self::assertSame(['data-a' => 'b', 'data-url' => '/refresh', 'data-keyboard-shortcut' => 'r'], $view['attr']);
  }

  /**
   * testWithoutUrl
   *
   * @return void
   */
  public function testWithoutUrl(): void
  {
    $view = new Action('noop')->buildView();

    self::assertNotNull($view);
    self::assertSame('button', $view['tag']);
  }

  /**
   * testNotGranted
   *
   * @return void
   */
  public function testNotGranted(): void
  {
    $action = new Action('edit', ['granted' => static fn (?Article $article): bool => null !== $article && $article->id > 1]);

    self::assertFalse($action->isGranted());
    self::assertNull($action->buildView());
    self::assertNull($action->buildView(new Article(1)));
    self::assertTrue($action->isGranted(new Article(2)));
    self::assertNotNull($action->buildView(new Article(2)));
    self::assertNull(new Action('edit', ['granted' => false])->buildView());
  }

  /**
   * testAStringIsNeverCalledAsAFunction
   *
   * @return void
   */
  public function testAStringIsNeverCalledAsAFunction(): void
  {
    $view = new Action('a', ['url' => 'date'])->buildView();

    self::assertNotNull($view);
    self::assertSame('date', $view['url']);
    $this->expectException(InvalidOptionsException::class);
    new Action('a', ['granted' => 'is_object']);
  }

  /**
   * testAGroup
   *
   * @return void
   */
  public function testAGroup(): void
  {
    $group = new ActionGroup('more', ['picto' => 'dots'])
      ->add(new Action('edit', ['url' => '/edit']))
      ->add(new Action('delete', ['url' => '/delete', 'granted' => false]));

    self::assertSame(['edit', 'delete'], array_keys($group->getActions()));
    $view = $group->buildView(new Article(1));
    self::assertNotNull($view);
    self::assertSame('group', $view['widget']);
    self::assertSame('button', $view['tag']);
    self::assertSame(['edit'], array_column($view['actions'], 'name'));
  }

  /**
   * testAnActionOfTheSameNameReplacesTheOneOfTheGroup
   *
   * @return void
   */
  public function testAnActionOfTheSameNameReplacesTheOneOfTheGroup(): void
  {
    $group = new ActionGroup('more')
      ->add(new Action('edit', ['url' => '/edit']))
      ->add(new Action('edit', ['url' => '/edit-again']));

    self::assertSame(['edit'], array_keys($group->getActions()));
    self::assertSame('/edit-again', $group->getActions()['edit']->getOptions()['url']);
  }

  /**
   * testAnEmptyGroupIsHidden
   *
   * @return void
   */
  public function testAnEmptyGroupIsHidden(): void
  {
    self::assertNull(new ActionGroup('more')->add(new Action('delete', ['granted' => false]))->buildView());
    self::assertNull(new ActionGroup('more', ['granted' => false])->add(new Action('edit'))->buildView());
    self::assertNotNull(new ActionGroup('more', ['url' => '/more'])->buildView());
  }
}
