<?php

namespace App\Services;

use App\Entity\Commande;
use App\Entity\CommandeActions;
use App\Entity\Setting;
use App\Entity\Spectateur;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\KernelInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class CommandeService
{
    private EntityManagerInterface $em;
    private MailerInterface $mailer;
    private KernelInterface $kernel;

    public function __construct(EntityManagerInterface $em, MailerInterface $mailer, KernelInterface $kernel)
    {
        $this->em = $em;
        $this->mailer = $mailer;
        $this->kernel = $kernel;
    }

    public function updateSpectateurs(array $spectateurs, array $ids, Commande $commande): void
    {
        foreach ($spectateurs as $key => $newSpectateur) {
            if(!empty(trim($newSpectateur))) {
                $spectateur = $this->em->getRepository(Spectateur::class)->find(intval($ids[$key]));
                $spectateur->setNom($newSpectateur);
            }
        }

        if($commande->getStatut() == Commande::COMMANDE_STATUS_NOT_DEFINED) $commande->setStatut(Commande::COMMANDE_STATUS_SAISIE);

        $action = new CommandeActions();
        $action->setCommande($commande)
            ->setAction('Saisie des Spectateurs')
            ->setDate(new \DateTime());
        $this->em->persist($action);

        $this->em->flush();
    }

    public function sendEmailPdf(Commande $commande, string $destinataire, string $langue, ?string $enCopie, ?string $texteSupp): void
    {
        // Récupérer les données de l'entité Setting
        $setting = $this->em->getRepository(Setting::class)->find(1);

        // Récupérer le contenu de l'email en fonction de la langue
        $contenuEmail = '';
        switch ($langue) {
            case 'mailFr':
                $contenuEmail = $setting->getMailFr();
                break;
            case 'mailUk':
                $contenuEmail = $setting->getMailUk();
                break;
            case 'mailDe':
                $contenuEmail = $setting->getMailDe();
                break;
            case 'mailEs':
                $contenuEmail = $setting->getMailEs();
                break;
            case 'mailIt':
                $contenuEmail = $setting->getMailIt();
                break;
            // Gérer les autres cas si nécessaire
        }

        // Remplacer les variables dans le contenu de l'email
        $contenuEmail = str_replace('##client##', $commande->getClient()->getFullName(), $contenuEmail);
        $contenuEmail = str_replace('##date_match##', $commande->getSession()->getLocalizedDate(), $contenuEmail);
        $contenuEmail = str_replace('##all_client##', $commande->getAllSpectateurToEmail(), $contenuEmail);
        $contenuEmail = str_replace('##notes_perso##', $commande->getNoteCommande(), $contenuEmail);
        $contenuEmail = str_replace('##link_confirme##', '', $contenuEmail);

        // Concaténer le texte supplémentaire à la fin du contenu de l'email
        $contenuEmail .= ' ' . $texteSupp;

        // Envoyer l'email via Symfony
        $email = (new Email())
            ->from($setting->getExpediteur())
            ->to($destinataire)
            ->subject('Envoie E-tickets : '.$commande->getSession()->getLocalizedDate())
            ->html($contenuEmail);

        if (!is_null($enCopie) && $enCopie != "") $email->cc($enCopie);

        $action = new CommandeActions();
        $action->setCommande($commande)
            ->setAction('Livraison de la commande')
            ->setDate(new \DateTime());
        $this->em->persist($action);

        $commande->setStatut(Commande::COMMANDE_STATUS_LIVRER);

        $this->em->flush();

        // Ajouter la pièce jointe $pdf si nécessaire
        $publicPath = $this->kernel->getProjectDir() . '/public';
        $uploadDirectory = $publicPath . '/uploads/billets/';
        foreach ($commande->getAttributions() as $attribution) {
            $pdf = null;
            if(!is_null($attribution->getBillet())) $pdf = $attribution->getBillet()->getFile();
            if(!is_null($pdf) && $pdf) {
                $attachment = $uploadDirectory.$pdf;
                $email->attachFromPath($attachment, $pdf);
            }
            $attribution->setStatut(Commande::COMMANDE_STATUS_LIVRER);
        }
        $this->mailer->send($email);
        sleep(5);
    }
}