<?php

namespace App\Form;

use App\Entity\user;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\IsTrue;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email')
            ->add('nombre')
            ->add('apellidos')
            ->add('telefono', NumberType::class,
                [
                    'attr' => [
                        'min' => 600000000,
                        'max' => 799999999,
                    ],
                ]
            )
            ->add('fecha_nacimiento', DateType::class, [
                'widget' => 'single_text',
                'format' => 'yyyy-MM-dd',
                'attr' => ['class' => 'js-datepicker'],
            ])
            ->add('direccion')
            ->add('codigo_postal', NumberType::class,
                [
                    'attr' => [
                        'min' => 10000,
                        'max' => 52999,
                    ],
                ]
            )
            ->add('provincia', ChoiceType::class,
                [
                    'choices' => [
                        'Almería' => 'Almería',
                        'Cádiz' => 'Cádiz',
                        'Córdoba' => 'Córdoba',
                        'Granada' => 'Granada',
                        'Huelva' => 'Huelva',
                        'Jaén' => 'Jaén',
                        'Málaga' => 'Málaga',
                        'Sevilla' => 'Sevilla',
                        'Huesca' => 'Huesca',
                        'Teruel' => 'Teruel',
                        'Zaragoza' => 'Zaragoza',
                        'Álava' => 'Álava',
                        'Guipúzcoa' => 'Guipúzcoa',
                        'Vizcaya' => 'Vizcaya',
                        'Islas Baleares' => 'Islas Baleares',
                        'Las Palmas' => 'Las Palmas',
                        'Santa Cruz de Tenerife' => 'Santa Cruz de Tenerife',
                        'Cantabria' => 'Cantabria',
                        'Ávila' => 'Ávila',
                        'Burgos' => 'Burgos',
                        'León' => 'León',
                        'Palencia' => 'Palencia',
                        'Salamanca' => 'Salamanca',
                        'Segovia' => 'Segovia',
                        'Soria' => 'Soria',
                        'Valladolid' => 'Valladolid',
                        'Zamora' => 'Zamora',
                        'Albacete' => 'Albacete',
                        'Ciudad Real' => 'Ciudad Real',
                        'Cuenca' => 'Cuenca',
                        'Guadalajara' => 'Guadalajara',
                        'Toledo' => 'Toledo',
                        'Barcelona' => 'Barcelona',
                        'Gerona' => 'Gerona',
                        'Lérida' => 'Lérida',
                        'Tarragona' => 'Tarragona',
                        'Ceuta' => 'Ceuta',
                        'Alicante' => 'Alicante',
                        'Castellón' => 'Castellón',
                        'Valencia' => 'Valencia',
                        'Badajoz' => 'Badajoz',
                        'Cáceres' => 'Cáceres',
                        'A Coruña' => 'A Coruña',
                        'Lugo' => 'Lugo',
                        'Orense' => 'Orense',
                        'Pontevedra' => 'Pontevedra',
                        'La Rioja' => 'La Rioja',
                        'Madrid' => 'Madrid',
                        'Melilla' => 'Melilla',
                        'Murcia' => 'Murcia',
                        'Navarra' => 'Navarra',
                    ],
            ])
            ->add('comunidad', ChoiceType::class, [
                'choices' => [
                    'Andalucía' => 'Andalucía',
                    'Aragón' => 'Aragón',
                    'Asturias' => 'Asturias',
                    'Baleares' => 'Baleares',
                    'Canarias' => 'Canarias',
                    'Cantabria' => 'Cantabria',
                    'Castilla y León' => 'Castilla y León',
                    'Castilla-La Mancha' => 'Castilla-La Mancha',
                    'Cataluña' => 'Cataluña',
                    'Ceuta' => 'Ceuta',
                    'Comunidad Valenciana' => 'Comunidad Valenciana',
                    'Extremadura' => 'Extremadura',
                    'Galicia' => 'Galicia',
                    'La Rioja' => 'La Rioja',
                    'Madrid' => 'Madrid',
                    'Melilla' => 'Melilla',
                    'Murcia' => 'Murcia',
                    'Navarra' => 'Navarra',
                    'País Vasco' => 'País Vasco',
                    'Principado de Asturias' => 'Principado de Asturias',
                    'Región de Murcia' => 'Región de Murcia',
                    'Comunidad de Madrid' => 'Comunidad de Madrid',
                    'Comunidad Foral de Navarra' => 'Comunidad Foral de Navarra',
                ],
            ])
            ->add('plainPassword', PasswordType::class, [
                // instead of being set onto the object directly,
                // this is read and encoded in the controller
                'mapped' => false,
                'attr' => ['autocomplete' => 'new-password'],
                'constraints' => [
                    new NotBlank([
                        'message' => 'Por favor introduzca una contraseña',
                    ]),
                    new Length([
                        'min' => 6,
                        'minMessage' => 'Tu contraseña debe de tener un minimo de {{ limit }} caracteres',
                        // max length allowed by Symfony for security reasons
                        'max' => 4096,
                    ]),
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
