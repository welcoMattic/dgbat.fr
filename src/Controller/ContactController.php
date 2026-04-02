<?php

namespace App\Controller;

use App\Entity\ContactSubmission;
use App\Repository\SettingRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ContactController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly MailerInterface $mailer,
        private readonly SettingRepository $settingRepository,
        private readonly HttpClientInterface $httpClient,
    ) {
    }

    #[Route('/fr/page/contact', name: 'front_contact_submit', methods: ['POST'])]
    #[Route('/fr/page/{category}/{city}', name: 'front_location_submit', methods: ['POST'], requirements: ['category' => '[a-z0-9\-]+', 'city' => '[a-z0-9\-]+'])]
    public function submit(Request $request): Response
    {
        // Determine which form was submitted
        $data = $request->request->all('front_contact') ?: $request->request->all('contact');

        if (empty($data)) {
            return $this->redirectToReferer($request);
        }

        // Validate math captcha
        $expectedAnswer = (int) ($data['contact_verification'] ?? 0);
        $givenAnswer = (int) ($data['question'] ?? -1);
        if ($givenAnswer !== $expectedAnswer) {
            $this->addFlash('error', 'La vérification anti-spam a échoué.');
            return $this->redirectToReferer($request);
        }

        // Verify reCAPTCHA v3
        $settings = $this->settingRepository->getAll();
        $recaptchaSecret = $settings['recaptcha_secret'] ?? '';
        $recaptchaToken = $data['captcha'] ?? '';

        $recaptchaScore = null;
        if ($recaptchaSecret && $recaptchaToken) {
            $recaptchaScore = $this->verifyRecaptcha($recaptchaSecret, $recaptchaToken);
            if ($recaptchaScore !== null && $recaptchaScore < 0.3) {
                $this->addFlash('error', 'Vérification reCAPTCHA échouée.');
                return $this->redirectToReferer($request);
            }
        }

        // Store submission
        $submission = new ContactSubmission();
        $submission->setFirstName($data['first_name'] ?? null);
        $submission->setLastName($data['last_name'] ?? null);
        $submission->setEmail($data['email'] ?? null);
        $submission->setPhone($data['phone'] ?? null);
        $submission->setSubject($data['subject'] ?? null);
        $submission->setMessage($data['message'] ?? null);
        $submission->setSourcePage($request->getPathInfo());
        $submission->setIpAddress($request->getClientIp());
        $submission->setRecaptchaScore($recaptchaScore);

        $this->em->persist($submission);
        $this->em->flush();

        // Send email
        $recipientEmail = $data['selected_society'] ?? $settings['company_email'] ?? '';
        if ($recipientEmail && ($data['email'] ?? '')) {
            $email = (new Email())
                ->from($data['email'])
                ->to($recipientEmail)
                ->subject(sprintf('[DGBAT] %s', $data['subject'] ?? 'Nouveau message'))
                ->text(sprintf(
                    "Nom: %s %s\nTéléphone: %s\nEmail: %s\n\n%s",
                    $data['first_name'] ?? '',
                    $data['last_name'] ?? '',
                    $data['phone'] ?? '',
                    $data['email'] ?? '',
                    $data['message'] ?? ''
                ));

            try {
                $this->mailer->send($email);
            } catch (\Exception) {
                // Log but don't fail — submission is already stored
            }
        }

        $this->addFlash('success', 'Votre message a bien été envoyé.');
        return $this->redirectToReferer($request);
    }

    private function verifyRecaptcha(string $secret, string $token): ?float
    {
        try {
            $response = $this->httpClient->request('POST', 'https://www.google.com/recaptcha/api/siteverify', [
                'body' => [
                    'secret' => $secret,
                    'response' => $token,
                ],
            ]);

            $data = $response->toArray();
            return $data['score'] ?? null;
        } catch (\Exception) {
            return null;
        }
    }

    private function redirectToReferer(Request $request): Response
    {
        $referer = $request->headers->get('referer', '/');
        return $this->redirect($referer);
    }
}
