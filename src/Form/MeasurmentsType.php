<?php

namespace App\Form;

use App\Entity\Location;
use App\Entity\Measurments;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TimeType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MeasurmentsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('idMeasurement', NumberType::class, [
                'label' => 'ID pomiaru',
                'required' => true,
            ])
            ->add('date', DateType::class, [
                'label' => 'Data',
                'widget' => 'single_text',
                'required' => true,
            ])
            ->add('time', TimeType::class, [
                'widget' => 'single_text',
                'with_seconds' => true,
                'input' => 'datetime',
                'label' => 'Godzina pomiaru',
            ])
            ->add('temperature', NumberType::class, [
                'label' => 'Temperatura (°C)',
                'required' => true,
                'scale' => 2,
            ])
            ->add('pressure', NumberType::class, [
                'label' => 'Ciśnienie (hPa)',
                'required' => true,
            ])
            ->add('humidity', NumberType::class, [
                'label' => 'Wilgotność (%)',
                'required' => true,
            ])
            ->add('wind_speed', NumberType::class, [
                'label' => 'Prędkość wiatru (km/h)',
                'required' => true,
            ])
            ->add('location', EntityType::class, [
                'class' => Location::class,
                'choice_label' => 'name',
                'placeholder' => 'Wybierz lokalizację',
                'label' => 'Lokalizacja',
                'required' => true,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Measurments::class,
        ]);
    }
}
