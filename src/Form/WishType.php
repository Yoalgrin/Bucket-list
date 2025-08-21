<?php

namespace App\form;


use App\Entity\Wish;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class WisheType extends AbstractType
{
public function buildForm(FormBuilderInterface $builder, array $options): void
{
    $builder
        ->add('name', TextType::class, [
            'label' => 'Nom du souhait', 'required' => true,
        ])
        ->add('overview', TextType::class, [
            'required' => false,])
        ->add('status', ChoiceType::class, [
            'choices' => [
                'En cours' => 'returning',
                'Terminé' => 'ended',
                'Abandonné' => 'Canceled'
            ], 'placeholder' => '-- Choisissez un status --',
        ])
        ->add('firstAirDate', DateType::class, [
            'widget' => 'single_text',
        ])
        ->add('lastAirDate', DateType::class, [
            'required' => false,])
        ->add('submit', SubmitType::class, [
            'label' => 'Enregistrer',
        ]);;
}

public function configureOptions(OptionsResolver $resolver): void
{
    $resolver->setDefaults([
        'data_class' => Wish::class,
    ]);
}
}