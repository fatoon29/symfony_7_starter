<?php

namespace App\Controller;

use DateTime;
use App\Entity\Contact;
use App\Form\ContactFormType;
use App\Service\GoogleCaptchaService;
use Symfony\Component\Form\FormError;
use Doctrine\ORM\EntityManagerInterface;
use App\Notification\ContactNotification;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class ContactController extends AbstractController
{
    private $googleCaptchaService;

    public function __construct(GoogleCaptchaService $googleCaptchaService)
    {
        $this->googleCaptchaService = $googleCaptchaService;
    }

    #[Route('/contact', name: 'contact')]
    public function contact(Request $request, EntityManagerInterface $em, ContactNotification $notification)
    {
        $contact = new Contact();
        $contactForm = $this->createForm(ContactFormType::class, $contact);
        $contactForm->handleRequest($request);

        if ($contactForm->isSubmitted() && $contactForm->isValid()):

            $recaptcha = $_POST['g-recaptcha-response'];
            $isCaptchaValid = $this->googleCaptchaService->captchaverify($recaptcha);

            if($isCaptchaValid){
                $contact->setDateCreated(new DateTime());
                $send = $notification->notify($contact);

                if($send == true):
                    $contact->setStatus('send');
                else:    
                    $contact->setStatus('error');
                endif;

                $em->persist($contact);
                $em->flush();
            }else{
                $contactForm->addError(new FormError('Problème de vérification du captcha. Veuillez réessayer'));
            }

            return $this->redirectToRoute('contact_success');

        endif;

        return $this->render('contact/contact.html.twig', [
            'contactForm' => $contactForm->createView(),
        ]);
    }


    #[Route('/message-envoye', name: 'contact_success')]
    public function contactSuccess()
    {
        return $this->render('contact/contact-success.html.twig');
    }
}