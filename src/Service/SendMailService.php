<?php
namespace App\Service;

use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;

class SendMailService 
{
    private $mailer;

    public function __construct(MailerInterface $mailer){
        $this->mailer=$mailer;
    }
    public function send(
        string $form,
        string $to,
        string $subject,
        string $template,
        array $context

    ): void
    {
        //on va crée l'email
        $email= (new TemplatedEmail())
            ->from($form)
            ->to($to)
            ->subject($subject)
            ->htmlTemplate("emails/$template.html.twig")
            ->context($context);

        //on va envoyer l'email
        $this->mailer->send($email);
    

    }
}