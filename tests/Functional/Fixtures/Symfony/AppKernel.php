<?php

/*
 * This file is part of the FOSHttpCache package.
 *
 * (c) FriendsOfSymfony <http://friendsofsymfony.github.com/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace FOS\HttpCache\Tests\Functional\Fixtures\Symfony;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\HttpCache\Esi;
use Symfony\Component\HttpKernel\HttpKernelInterface;

/**
 * A simplistic kernel that is actually the whole application.
 */
class AppKernel implements HttpKernelInterface
{
    /**
     * This simplistic kernel handles the request immediately inline.
     *
     * {@inheritdoc}
     */
    public function handle(Request $request, $type = HttpKernelInterface::MAIN_REQUEST, $catch = true): Response
    {
        switch ($request->getPathInfo()) {
            case '/cache':
                $response = new Response(microtime(true));
                $response->setCache(['max_age' => 3600, 'public' => true]);

                return $response;
            case '/tags':
                $response = new Response(microtime(true));
                $response->setCache(['max_age' => 3600, 'public' => true]);
                $response->headers->set('X-Cache-Tags', 'tag1,tag2');

                return $response;
            case '/tags_multi_header':
                $response = new Response(microtime(true));
                $response->setCache(['max_age' => 3600, 'public' => true]);
                $response->headers->set('X-Cache-Tags', ['tag1', 'tag2']);

                return $response;
            case '/negotiation':
                $response = new Response(microtime(true));
                $response->setCache(['max_age' => 3600, 'public' => true]);
                $response->headers->set('Content-Type', $request->headers->get('Accept'));
                $response->setVary('Accept');

                return $response;
            case '/_fos_user_context_hash':
                return new Response('', 200, ['X-User-Context-Hash' => 'hash-'.$this->getUser($request)]);
            case '/user_context':
                $esi = new Esi();
                $response = new Response(sprintf(
                    'page for %s, %s',
                    $this->getUser($request),
                    $esi->renderIncludeTag($request->getBaseUrl().'/user_context_fragment', null, false)
                ));
                $response->setCache(['max_age' => 3600, 'public' => true]);
                $response->setVary('X-User-Context-Hash');
                $esi->addSurrogateControl($response);

                return $response;
            case '/user_context_fragment':
                $response = new Response('fragment for '.$this->getUser($request));
                $response->setCache(['max_age' => 3600, 'public' => true]);
                $response->setVary('X-User-Context-Hash');

                return $response;
            default:
                return new Response('Unknown request '.$request->getPathInfo(), 404);
        }
    }

    /**
     * The session id is the name of the user.
     */
    private function getUser(Request $request): string
    {
        return $request->cookies->get('PHPSESSID', 'anonymous');
    }
}
