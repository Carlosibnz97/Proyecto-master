<?php

namespace App\Form;

use App\Entity\Donaciones;
use phpDocumentor\Reflection\Type;
use phpDocumentor\Reflection\Types\Integer;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use function Webmozart\Assert\Tests\StaticAnalysis\allNullOrIsNotA;

class DonacionesType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('cantidad'
                , NumberType::class
                , [
                    'attr' => [
                        'placeholder' => 'Escribe la cantidad a donar',
                        'class' => 'form-control',
                        'min' => '1',
                        'max' => '500',
                        'pattern' => '[0-9]+([\,|\.][0-9]+)?',
                    ],
                    'constraints' => [
                        new Length([
                            'max' => 500,
                            'maxMessage' => 'La donación no puede ser superior a {{ limit }} euros',
                            'min' => 1,
                            'minMessage' => 'La cantidad no puede ser menos de 1 euro',
                        ]),
                    ],
                ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Donaciones::class,
        ]);
    }
}
