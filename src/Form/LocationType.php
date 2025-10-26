<?php

namespace App\Form;

use App\Entity\Location;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class LocationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('ID_location', ChoiceType::class, [
                'placeholder' => 'Wybierz kraj',
                'required' => false,
                'choices' => [
                    'Poland' => 1,
                    'Germany'=>2,
                    'France'=>3,
                    'Spain'=>4,
                    'Italy'=>5,
                    'United States'=>6,
                    'United Kingdom'=>7,
                ],
            ])

            ->add('name', TextType::class, [
                'label' => 'Nazwa lokalizacji',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Location::class,
        ]);
    }
}
