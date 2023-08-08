<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class TestController extends AbstractController
{
    public function sendTestEmail(MailerInterface $mailer): Response
    {
        $email = (new Email())
            ->from('contact@webntricks.com')
            ->to('sayari.slim@gmail.com')
            ->subject('Test Email')
            ->text('This is a test email.');

        $mailer->send($email);

        return new Response('Test email sent.');
    }
}
