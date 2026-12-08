<?php

declare(strict_types=1);

namespace App\Home;

use Wispr\Csrf\Csrf;
use Wispr\Map\Get;
use Wispr\Map\Post;
use Wispr\Request;
use Wispr\Response;
use App\Shared\View;
use Wispr\Session\Session;
use Wispr\Validation\Validator;

/**
 * One feature, one folder: the route, the form handling and the template live
 * together. The route is the attribute; nothing else declares it.
 */
final class HomeController
{
    #[Get('/')]
    public function index(Session $session, Csrf $csrf, View $view): Response
    {
        $flash = $session->get('flash');
        $session->remove('flash');

        return Response::html($view->render('Home/home', [
            'csrfField' => $csrf->field(),
            'flash' => is_string($flash) ? $flash : null,
        ]));
    }

    #[Post('/contact')]
    public function contact(Request $request, Session $session, Validator $validator): Response
    {
        $errors = $validator->validate(
            [
                'email' => $request->post['email'] ?? null,
                'message' => $request->post['message'] ?? null,
            ],
            [
                'email' => ['required', 'email'],
                'message' => ['required', 'min:10'],
            ],
        );

        if (!$errors->isEmpty()) {
            $session->set('flash', $errors->first('email') ?? $errors->first('message') ?? 'Check your input.');

            return Response::redirect('/');
        }

        $session->set('flash', 'Thanks — your message was received.');

        return Response::redirect('/');
    }
}
