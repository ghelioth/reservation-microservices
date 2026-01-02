<?php

namespace App\Form\ProfileUpdateForm;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class UpdateEmailType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', EmailType::class, [
                'attr' => [
                    'class' => 'form-control',
                ],
                'required' => true,
                'label' => 'Adresse email',
                'label_attr' => [
                    'class' => 'form-label  mt-2',
                ],
                'constraints' => [
                    new Assert\Length(min: 10, max: 180),
                    new Assert\Email(),
                ]
            ])
            ->add('Confirmer', SubmitType::class, [
                'attr' => [
                    'class' => 'btn btn-primary mt-2 me-1 col-auto',
                ],
                'label' => "Ok",
            ])
            ->add('Abandon', SubmitType::class, [
                'attr' => [
                    'class' => 'btn btn-primary mt-2 me-1 row col-auto',
                ],
                'label' => "Annuler",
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
