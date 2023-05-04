<?php

namespace App\Entity;

use App\Repository\AcheteurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AcheteurRepository::class)]
class Acheteur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $nom = null;

    #[ORM\Column(length: 50)]
    private ?string $prenom = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $note = null;

    #[ORM\ManyToOne]
    private ?Couleur $couleur = null;

    #[ORM\ManyToOne]
    private ?ModePaiement $modePaiement = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $gererPar = null;

    #[ORM\ManyToOne]
    private ?Qualite $qualite = null;

    #[ORM\ManyToOne]
    private ?Paiement $paiement = null;

    #[ORM\ManyToOne]
    private ?TypePrepaye $paiementPrepaye = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $addresse = null;

    #[ORM\Column(length: 10, nullable: true)]
    private ?string $cp = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $ville = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $pays = null;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $dob = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $login = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $password = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mail_sec = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $old_mail = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $old_mail_sec = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mail = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $tel = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $note_tel = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $secret = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $tel_securite = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $tel_securite_sec = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mail_securite = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mail_securite_sec = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mail_transfert = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $mail_transfert_sec = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $note_login = null;

    #[ORM\OneToMany(mappedBy: 'acheteur', targetEntity: SerieBillet::class)]
    private Collection $serieBillets;

    public function __construct()
    {
        $this->serieBillets = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): self
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): self
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): self
    {
        $this->note = $note;

        return $this;
    }

    public function getCouleur(): ?Couleur
    {
        return $this->couleur;
    }

    public function setCouleur(?Couleur $couleur): self
    {
        $this->couleur = $couleur;

        return $this;
    }

    public function getModePaiement(): ?ModePaiement
    {
        return $this->modePaiement;
    }

    public function setModePaiement(?ModePaiement $modePaiement): self
    {
        $this->modePaiement = $modePaiement;

        return $this;
    }

    public function getGererPar(): ?string
    {
        return $this->gererPar;
    }

    public function setGererPar(?string $gererPar): self
    {
        $this->gererPar = $gererPar;

        return $this;
    }

    public function getQualite(): ?Qualite
    {
        return $this->qualite;
    }

    public function setQualite(?Qualite $qualite): self
    {
        $this->qualite = $qualite;

        return $this;
    }

    public function getPaiement(): ?Paiement
    {
        return $this->paiement;
    }

    public function setPaiement(?Paiement $paiement): self
    {
        $this->paiement = $paiement;

        return $this;
    }

    public function getPaiementPrepaye(): ?TypePrepaye
    {
        return $this->paiementPrepaye;
    }

    public function setPaiementPrepaye(?TypePrepaye $paiementPrepaye): self
    {
        $this->paiementPrepaye = $paiementPrepaye;

        return $this;
    }

    public function getAddresse(): ?string
    {
        return $this->addresse;
    }

    public function setAddresse(?string $addresse): self
    {
        $this->addresse = $addresse;

        return $this;
    }

    public function getCp(): ?string
    {
        return $this->cp;
    }

    public function setCp(?string $cp): self
    {
        $this->cp = $cp;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(?string $ville): self
    {
        $this->ville = $ville;

        return $this;
    }

    public function getPays(): ?string
    {
        return $this->pays;
    }

    public function setPays(?string $pays): self
    {
        $this->pays = $pays;

        return $this;
    }

    public function getDob(): ?\DateTimeInterface
    {
        return $this->dob;
    }

    public function setDob(?\DateTimeInterface $dob): self
    {
        $this->dob = $dob;

        return $this;
    }

    public function getLogin(): ?string
    {
        return $this->login;
    }

    public function setLogin(?string $login): self
    {
        $this->login = $login;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): self
    {
        $this->password = $password;

        return $this;
    }

    public function getMailSec(): ?string
    {
        return $this->mail_sec;
    }

    public function setMailSec(?string $mail_sec): self
    {
        $this->mail_sec = $mail_sec;

        return $this;
    }

    public function getOldMail(): ?string
    {
        return $this->old_mail;
    }

    public function setOldMail(?string $old_mail): self
    {
        $this->old_mail = $old_mail;

        return $this;
    }

    public function getOldMailSec(): ?string
    {
        return $this->old_mail_sec;
    }

    public function setOldMailSec(?string $old_mail_sec): self
    {
        $this->old_mail_sec = $old_mail_sec;

        return $this;
    }

    public function getMail(): ?string
    {
        return $this->mail;
    }

    public function setMail(?string $mail): self
    {
        $this->mail = $mail;

        return $this;
    }

    public function getTel(): ?string
    {
        return $this->tel;
    }

    public function setTel(?string $tel): self
    {
        $this->tel = $tel;

        return $this;
    }

    public function getNoteTel(): ?string
    {
        return $this->note_tel;
    }

    public function setNoteTel(?string $note_tel): self
    {
        $this->note_tel = $note_tel;

        return $this;
    }

    public function getSecret(): ?string
    {
        return $this->secret;
    }

    public function setSecret(?string $secret): self
    {
        $this->secret = $secret;

        return $this;
    }

    public function getTelSecurite(): ?string
    {
        return $this->tel_securite;
    }

    public function setTelSecurite(?string $tel_securite): self
    {
        $this->tel_securite = $tel_securite;

        return $this;
    }

    public function getTelSecuriteSec(): ?string
    {
        return $this->tel_securite_sec;
    }

    public function setTelSecuriteSec(?string $tel_securite_sec): self
    {
        $this->tel_securite_sec = $tel_securite_sec;

        return $this;
    }

    public function getMailSecurite(): ?string
    {
        return $this->mail_securite;
    }

    public function setMailSecurite(?string $mail_securite): self
    {
        $this->mail_securite = $mail_securite;

        return $this;
    }

    public function getMailSecuriteSec(): ?string
    {
        return $this->mail_securite_sec;
    }

    public function setMailSecuriteSec(?string $mail_securite_sec): self
    {
        $this->mail_securite_sec = $mail_securite_sec;

        return $this;
    }

    public function getMailTransfert(): ?string
    {
        return $this->mail_transfert;
    }

    public function setMailTransfert(?string $mail_transfert): self
    {
        $this->mail_transfert = $mail_transfert;

        return $this;
    }

    public function getMailTransfertSec(): ?string
    {
        return $this->mail_transfert_sec;
    }

    public function setMailTransfertSec(?string $mail_transfert_sec): self
    {
        $this->mail_transfert_sec = $mail_transfert_sec;

        return $this;
    }

    public function getNoteLogin(): ?string
    {
        return $this->note_login;
    }

    public function setNoteLogin(string $note_login): self
    {
        $this->note_login = $note_login;

        return $this;
    }

    /**
     * @return Collection<int, SerieBillet>
     */
    public function getSerieBillets(): Collection
    {
        return $this->serieBillets;
    }

    public function addSerieBillet(SerieBillet $serieBillet): self
    {
        if (!$this->serieBillets->contains($serieBillet)) {
            $this->serieBillets->add($serieBillet);
            $serieBillet->setAcheteur($this);
        }

        return $this;
    }

    public function removeSerieBillet(SerieBillet $serieBillet): self
    {
        if ($this->serieBillets->removeElement($serieBillet)) {
            // set the owning side to null (unless already changed)
            if ($serieBillet->getAcheteur() === $this) {
                $serieBillet->setAcheteur(null);
            }
        }

        return $this;
    }
}
