<?php

namespace App\Form;

use App\Entity\GameNight;
use App\Entity\Game;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GameNightType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('dateTime', null, [
                'widget' => 'single_text'
            ])
            ->add('location', ChoiceType::class, [
            'label' => 'Salle',
            'choices' => [
                'Salle Principale' => 'Salle Principale',
                'Salle Rose' => 'Salle Rose',
                'Salle Bleu' => 'Salle Bleu',
            ],
            ])
            ->add('maxParticipants')
            ->add('game', EntityType::class, [
            'class' => Game::class,
            'choice_label' => 'title',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => GameNight::class,
        ]);
    }
}
