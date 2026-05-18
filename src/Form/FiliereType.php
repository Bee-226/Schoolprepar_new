<?php

namespace App\Form;

use App\Entity\Etablissement;
use App\Entity\Filiere;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Formulaire de base pour Filiere (TP3).
 * Les labels, placeholders et types personnalisés seront ajoutés en TP4.
 */
class FiliereType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class)
            ->add('niveau', TextType::class)
            ->add('duree', TextType::class)
            ->add('description', TextareaType::class, ['required' => false])
            ->add('debouches', TextareaType::class, ['required' => false])
            ->add('etablissements', EntityType::class, [
                'class'        => Etablissement::class,
                'choice_label' => 'nom',
                'multiple'     => true,
                'expanded'     => false, // select multiple
                'required'     => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Filiere::class]);
    }
}
