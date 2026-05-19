<?php

namespace App\Form;

use App\Entity\Evenement;
use App\Entity\Filiere;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Formulaire personnalisé pour Evenement (TP4).
 * widget single_text sur les dates pour afficher un sélecteur datetime natif du navigateur.
 */
class EvenementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre', TextType::class, [
                'label' => 'Titre de l\'événement',
                'attr'  => ['placeholder' => 'Ex : Journée portes ouvertes 2025'],
            ])
            ->add('description', TextareaType::class, [
                'label'    => 'Description',
                'required' => false,
                'attr'     => [
                    'placeholder' => 'Programme, intervenants, informations pratiques…',
                    'rows'        => 4,
                ],
            ])
            ->add('dateDebut', DateTimeType::class, [
                'label'  => 'Date et heure de début',
                'widget' => 'single_text', // génère un <input type="datetime-local">
            ])
            ->add('dateFin', DateTimeType::class, [
                'label'    => 'Date et heure de fin',
                'widget'   => 'single_text',
                'required' => false,
                'help'     => 'Laisser vide si la date de fin n\'est pas encore connue.',
            ])
            ->add('filiere', EntityType::class, [
                'class'       => Filiere::class,
                'choice_label' => 'nom',
                'label'        => 'Filière concernée',
                'placeholder'  => '-- Choisir une filière --',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Evenement::class]);
    }
}
