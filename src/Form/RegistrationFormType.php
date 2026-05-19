<?php

namespace App\Form;

use App\Entity\Utilisateur;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

/**
 * Formulaire d'inscription : collecte les informations du nouvel utilisateur
 * et un mot de passe saisi deux fois pour éviter les erreurs de frappe.
 * Le champ plainPassword n'est pas mappé à l'entité – le hachage est fait dans le contrôleur.
 */
class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label'    => 'Nom de famille',
                'attr'     => ['placeholder' => 'Ex : Obame'],
            ])
            ->add('prenom', TextType::class, [
                'label'    => 'Prénom',
                'attr'     => ['placeholder' => 'Ex : Jean-Pierre'],
            ])
            ->add('email', EmailType::class, [
                'label'    => 'Adresse e-mail',
                'attr'     => ['placeholder' => 'votre@email.ga'],
            ])
            ->add('plainPassword', RepeatedType::class, [
                // mapped: false car on ne stocke jamais le mot de passe en clair dans l'entité
                'mapped'          => false,
                'type'            => PasswordType::class,
                'invalid_message' => 'Les deux mots de passe doivent être identiques.',
                'first_options'   => [
                    'label' => 'Mot de passe',
                    'attr'  => ['placeholder' => 'Minimum 6 caractères', 'autocomplete' => 'new-password'],
                ],
                'second_options'  => [
                    'label' => 'Confirmer le mot de passe',
                    'attr'  => ['placeholder' => 'Répétez le mot de passe', 'autocomplete' => 'new-password'],
                ],
                'constraints' => [
                    new NotBlank(['message' => 'Le mot de passe est obligatoire.']),
                    new Length([
                        'min'        => 6,
                        'minMessage' => 'Le mot de passe doit faire au moins {{ limit }} caractères.',
                        'max'        => 4096,
                    ]),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Utilisateur::class,
        ]);
    }
}
