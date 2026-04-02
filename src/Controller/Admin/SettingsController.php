<?php

namespace App\Controller\Admin;

use App\Entity\Setting;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SettingsController extends AbstractController
{
    private const FIELDS = [
        'Entreprise' => [
            'company_name' => ['label' => 'Nom de l\'entreprise', 'type' => 'text'],
            'company_phone' => ['label' => 'Téléphone', 'type' => 'tel'],
            'company_email' => ['label' => 'Email de contact', 'type' => 'email'],
        ],
        'Apparence' => [
            'primary_color' => ['label' => 'Couleur principale (jaune)', 'type' => 'color'],
            'secondary_color' => ['label' => 'Couleur secondaire (vert)', 'type' => 'color'],
            'tertiary_color' => ['label' => 'Couleur tertiaire (orange)', 'type' => 'color'],
        ],
        'Analytics' => [
            'matomo_site_id' => ['label' => 'Identifiant Matomo', 'type' => 'text'],
            'matomo_url' => ['label' => 'URL Matomo', 'type' => 'url'],
        ],
        'Anti-spam (reCAPTCHA)' => [
            'recaptcha_site_key' => ['label' => 'Clé du site', 'type' => 'text'],
            'recaptcha_secret' => ['label' => 'Clé secrète', 'type' => 'text'],
        ],
    ];

    #[Route('/admin/parametres', name: 'admin_settings')]
    public function index(Request $request, EntityManagerInterface $em): Response
    {
        $repo = $em->getRepository(Setting::class);
        $allSettings = [];
        foreach ($repo->findAll() as $setting) {
            $allSettings[$setting->getKey()] = $setting;
        }

        if ($request->isMethod('POST')) {
            $data = $request->request->all('settings');

            foreach (self::FIELDS as $fields) {
                foreach ($fields as $key => $config) {
                    $value = $data[$key] ?? '';
                    if (isset($allSettings[$key])) {
                        $allSettings[$key]->setValue($value);
                    } else {
                        $setting = new Setting();
                        $setting->setKey($key);
                        $setting->setValue($value);
                        $setting->setType($config['type'] === 'color' ? 'color' : 'text');
                        $em->persist($setting);
                    }
                }
            }

            $em->flush();
            $this->addFlash('success', 'Paramètres enregistrés.');
            return $this->redirectToRoute('admin_settings');
        }

        // Build values map for the template
        $values = [];
        foreach ($allSettings as $key => $setting) {
            $values[$key] = $setting->getValue();
        }

        return $this->render('admin/settings.html.twig', [
            'fields' => self::FIELDS,
            'values' => $values,
        ]);
    }
}
