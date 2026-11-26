<?php

namespace App\Form;

use App\Entity\Review;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array$options): void
    {
        $builder
            ->add('rating', ChoiceType::class, [
                'label' => 'Note',
                'choices' => [
                    '5 / 5 - Excellent' => 5,
                    '4 / 5 - Très bon' => 4,
                    '3 / 5 - Sympa' => 3,
                    '2 / 5 - Moyen' => 2,
                    '1 / 5 - Décevant' => 1,
                ],
                'attr' => ['class' => 'form-select'],
            ])
            ->add('comment', TextareaType::class, [
                'label' => 'Votre commentaire',
                'attr' => [
                    'rows' => 3,
                    'class' => 'form-control',
                    'placeholder' => 'Partagez votre expérience sur ce jeu...',
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
        ]);
    }
}