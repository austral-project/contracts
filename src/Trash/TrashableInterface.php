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

namespace Austral\Contracts\Trash;

/**
 * Austral Trashable Interface.
 *
 * Entity whose deletion may go to the trash, from where it is restored or deleted for good. A marker: no method and
 * no column to add to the entity. Without a bundle that provides a trash, the entity is deleted as any other.
 *
 * @author Matthieu Beurel <matthieu@austral.dev>
 */
interface TrashableInterface
{
}
