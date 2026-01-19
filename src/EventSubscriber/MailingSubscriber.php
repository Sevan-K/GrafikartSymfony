<?php

namespace App\EventSubscriber;

use App\Entity\User;
use App\Event\ContactRequestEvent;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Security\Http\Event\InteractiveLoginEvent;

class MailingSubscriber implements EventSubscriberInterface
{

    public function __construct(private readonly MailerInterface $mailer) {}

    public function onContactRequestEvent(ContactRequestEvent $event): void
    {
        $data = $event->data;
        $email = (new TemplatedEmail())
            ->from($data->email)
            ->to('sevan.kabakian@cirad.fr')
            ->cc($data->service)
            ->subject('[Test Symfony] Mail de contact de ' . $data->name)
            ->htmlTemplate('emails/contact.html.twig')
            ->context(['data' => $data,]);

        $this->mailer->send($email);
    }
    public function onLogin(InteractiveLoginEvent $event)
    {
        $user = $event->getAuthenticationToken()->getUser();

        if (!$user instanceof User) {
            return;
        }

        $email = (new Email())
            ->from('support@tuto-grafikart.com')
            ->to('sevan.kabakian@cirad.fr')
            ->subject('[Test Symfony] Nouvelle connexion')
            ->text("'{$user->getUsername()}' vient de se connecter.");

        $this->mailer->send($email);
    }

    public static function getSubscribedEvents(): array
    {
        return [
            ContactRequestEvent::class => 'onContactRequestEvent',
            InteractiveLoginEvent::class => 'onLogin',
        ];
    }
}
