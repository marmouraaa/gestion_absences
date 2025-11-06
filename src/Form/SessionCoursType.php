<?php

namespace App\Form;

use App\Entity\Cours;
use App\Entity\SessionCours;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SessionCoursType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('dateSession')
            ->add('heureDebut')
            ->add('heureFin')
            ->add('sujet')
            ->add('cours', EntityType::class, [
                'class' => Cours::class,
                'choice_label' => 'intitule',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => SessionCours::class,
        ]);
    }
}
