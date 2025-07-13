<?php

namespace App\Notification;

use App\Entity\User;
use Twig\Environment;
use App\Entity\Contact;
use App\Entity\InvestInvitation;
use App\Entity\Reseller;
use App\Entity\Sponsorship;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

class ContactNotification
{
    private $renderer;
    private $mailer;

    public function __construct(Environment $renderer, MailerInterface $mailer)
    {
        $this->renderer = $renderer;
        $this->mailer = $mailer;
    }

    public function notify(Contact $contact)
    {
        $message = (new TemplatedEmail())
            ->from($_ENV['SENDER_EMAIL'])
            ->to($_ENV['SENDER_EMAIL'])
            ->subject($contact->getSubject())
            ->replyTo($contact->getEmail())
            ->htmlTemplate('emails/contact.html.twig')
            ->context([
                'contact' => $contact,
            ]);
        
        
            try {
                $this->mailer->send($message);
                $send = true;
            } catch (\Throwable $th) {
                $send = $th;
            }

            return $send;
    }

}
