<?php

namespace App\Form;

use App\Entity\Classe;
use App\Entity\Cours;
use App\Entity\Enseignant;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CoursType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('intitule', null, [
                'attr' => ['placeholder' => 'Ex: Mathématiques Avancées']
            ])
            ->add('description', null, [
                'attr' => ['placeholder' => 'Description du cours...']
            ])
            ->add('enseignant', EntityType::class, [
                'class' => Enseignant::class,
                'choice_label' => function(Enseignant $enseignant) {
                    return $enseignant->getPrenom() . ' ' . $enseignant->getNom();
                },
                'placeholder' => 'Choisir un enseignant',
                'attr' => ['class' => 'form-select']
            ])
            ->add('classe', EntityType::class, [
                'class' => Classe::class,
                'choice_label' => function(Classe $classe) {
                    return $classe->getNom() . ' - ' . $classe->getFiliere();
                },
                'placeholder' => 'Choisir une classe',
                'attr' => ['class' => 'form-select']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Cours::class,
        ]);
    }
}