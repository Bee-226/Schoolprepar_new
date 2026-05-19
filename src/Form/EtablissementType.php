<?php

namespace App\Form;

use App\Entity\Etablissement;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Formulaire personnalisé pour Etablissement (TP4).
 * Ajout de labels descriptifs et placeholders pour chaque champ.
 */
class EtablissementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => 'Nom de l\'établissement',
                'attr'  => ['placeholder' => 'Ex : IPNET Graduate School of Engineering'],
            ])
            ->add('ville', TextType::class, [
                'label'    => 'Ville',
                'required' => false,
                'attr'     => ['placeholder' => 'Ex : Libreville'],
            ])
            ->add('adresse', TextType::class, [
                'label'    => 'Adresse postale',
                'required' => false,
                'attr'     => ['placeholder' => 'Ex : BP 12345, Libreville'],
            ])
            ->add('telephone', TextType::class, [
                'label'    => 'Téléphone',
                'required' => false,
                'attr'     => ['placeholder' => 'Ex : +241 01 74 00 00'],
            ])
            ->add('siteWeb', UrlType::class, [
                'label'            => 'Site web',
                'required'         => false,
                'default_protocol' => 'https',
                'attr'             => ['placeholder' => 'https://www.exemple.ga'],
            ])
            ->add('description', TextareaType::class, [
                'label'    => 'Présentation de l\'établissement',
                'required' => false,
                'attr'     => [
                    'placeholder' => 'Brève description, spécialités, historique…',
                    'rows'        => 4,
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Etablissement::class]);
    }
}
