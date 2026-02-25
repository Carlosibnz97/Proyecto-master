<?php

namespace App\Form;

use App\Entity\Proyectos;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;

class ProyectosType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('Nombre'
                , TextType::class, [
                    'constraints' => [
                        new Length([
                            'max' => 100,
                            'maxMessage' => 'El nombre no puede tener más de {{ limit }} caracteres',
                        ]),
                    ],
                ])
            ->add('Resumen'
                , TextType::class, [
                    'constraints' => [
                        new Length([
                            'max' => 255,
                            'maxMessage' => 'El resumen no puede tener más de {{ limit }} caracteres',
                        ]),
                    ],
                ])
            ->add('Descripcion'
                , TextType::class, [
                    'constraints' => [
                        new Length([
                            'max' => 3000,
                            'maxMessage' => 'La descripción no puede tener más de {{ limit }} caracteres',
                        ]),
                    ],
                ])
            ->add('Imagen', FileType::class, [
                'label' => 'Imagen',
                'mapped' => false,
                'required' => true,
                'attr' => [
                    'class' => 'form-control-file'
                ]
            ])
            ->add('objetivo'
                , NumberType::class
                , [
                    'constraints' => [
                        new Length([
                            'max' => 1000000000,
                            'maxMessage' => 'El objetivo no puede ser mayor de {{ limit }}',
                            'min' => 1,
                            'minMessage' => 'El objetivo no puede ser menor de {{ limit }}',
                        ]),
                    ],
                ])
            ->add('fecha_fin', DateType::class, [
                'widget' => 'single_text',
                'format' => 'yyyy-MM-dd',
                'attr' => ['class' => 'js-datepicker'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Proyectos::class,
        ]);
    }
}
