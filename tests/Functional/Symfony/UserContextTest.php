<?php

/*
 * This file is part of the FOSHttpCache package.
 *
 * (c) FriendsOfSymfony <http://friendsofsymfony.github.com/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace FOS\HttpCache\Tests\Functional\Symfony;

use FOS\HttpCache\Test\SymfonyTestCase;
use PHPUnit\Framework\Attributes as PHPUnit;

#[PHPUnit\Group('webserver')]
#[PHPUnit\Group('symfony')]
class UserContextTest extends SymfonyTestCase
{
    /**
     * A page and the fragment it includes with ESI both vary on the user context.
     */
    public function testEsi(): void
    {
        foreach (['alice', 'bob'] as $user) {
            $expected = sprintf('page for %s, fragment for %s', $user, $user);

            $response = $this->getResponse('/symfony.php/user_context', ['Cookie' => 'PHPSESSID='.$user]);
            $this->assertSame($expected, (string) $response->getBody());
            $this->assertSame(200, $response->getStatusCode());
            $this->assertMiss($response);

            $response = $this->getResponse('/symfony.php/user_context', ['Cookie' => 'PHPSESSID='.$user]);
            $this->assertSame($expected, (string) $response->getBody());
            $this->assertSame(200, $response->getStatusCode());
            $this->assertHit($response);
        }
    }
}
