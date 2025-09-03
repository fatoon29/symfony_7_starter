<?php

namespace App\Notification;

use App\Entity\Contact;

use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

class ContactNotification
{
    private $mailer;

    public function __construct(MailerInterface $mailer)
    {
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
