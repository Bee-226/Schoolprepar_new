<?php

namespace App\Form;

use App\Entity\Etablissement;
use App\Entity\Filiere;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Formulaire personnalisé pour Filiere (TP4).
 * Ajout de labels explicites, placeholders, ChoiceType pour le niveau
 * et sélecteur multiple pour les établissements.
 */
class FiliereType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de la filière',
                'attr'  => ['placeholder' => 'Ex : Génie Logiciel'],
            ])
            // ChoiceType au lieu de TextType pour guider l'utilisateur vers des valeurs cohérentes
            ->add('niveau', ChoiceType::class, [
                'label'   => 'Niveau d\'études',
                'choices' => [
                    'Licence (Bac +3)' => 'Licence',
                    'Master (Bac +5)'  => 'Master',
                    'Doctorat (Bac +8)' => 'Doctorat',
                    'BTS / DUT'         => 'BTS/DUT',
                ],
                'placeholder' => '-- Choisir un niveau --',
            ])
            ->add('duree', TextType::class, [
                'label' => 'Durée de la formation',
                'attr'  => ['placeholder' => 'Ex : 3 ans'],
            ])
            ->add('description', TextareaType::class, [
                'label'    => 'Description',
                'required' => false,
                'attr'     => [
                    'placeholder' => 'Décrivez les grandes lignes du programme…',
                    'rows'        => 4,
                ],
            ])
            ->add('debouches', TextareaType::class, [
                'label'    => 'Débouchés professionnels',
                'required' => false,
                'attr'     => [
                    'placeholder' => 'Ex : Développeur, Chef de projet, Architecte logiciel…',
                    'rows'        => 3,
                ],
            ])
            ->add('etablissements', EntityType::class, [
                'class'        => Etablissement::class,
                'choice_label' => 'nom',
                'label'        => 'Établissements proposant cette filière',
                'multiple'     => true,
                'expanded'     => false, // <select multiple>
                'required'     => false,
                'attr'         => ['size' => 5],
                'help'         => 'Maintenez Ctrl (ou Cmd sur Mac) pour sélectionner plusieurs établissements.',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Filiere::class]);
    }
}
