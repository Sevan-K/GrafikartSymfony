<?php

namespace App\Controller;

use App\DTO\ContactDTO;
use App\Event\ContactRequestEvent;
use App\Form\ContactType;
use \Exception;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;

final class ContactController extends AbstractController
{
    #[Route('/contact', name: 'contact')]
    public function contact(Request $request, MailerInterface $mailer, EventDispatcherInterface $dispatcher): Response
    {
        $data = new ContactDTO();

        $form = $this->createForm(ContactType::class, $data);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Dispatch event to send email
            try {
                $dispatcher->dispatch(new ContactRequestEvent($data));
                $this->addFlash('success', "Votre email a bien été envoyé");

                return $this->redirectToRoute('contact');
            } catch (Exception $e) {
                $this->addFlash('danger', "Impossible d'envoyer votre email");
            }
            // Send Email
            /* try {
                $email = (new TemplatedEmail())
                    ->from($data->email)
                    ->to('sevan.kabakian@cirad.fr')
                    ->cc($data->service)
                    ->subject('[Test Symfony] Mail de contact de ' . $data->name)
                    ->htmlTemplate('emails/contact.html.twig')
                    ->context(['data' => $data,]);

                $mailer->send($email);
                $this->addFlash('success', "Votre email a bien été envoyé");

                return $this->redirectToRoute('contact');
            } catch (Exception $e) {
                $this->addFlash('danger', "Impossible d'envoyer votre email");
            } */
        }


        return $this->render('contact/contact.html.twig', [
            'form' => $form,
        ]);
    }
}
