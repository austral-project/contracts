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

namespace Austral\Contracts\Tests\Fixtures;

/**
 * Austral Article fixture.
 *
 * Item given to the callables of the actions in the tests.
 *
 * @author Matthieu Beurel <matthieu@austral.dev>
 */
final class Article
{
  /**
   * __construct
   *
   * @param int|string $id
   *
   * @return void
   */
  public function __construct(public int|string $id)
  {
  }
}
