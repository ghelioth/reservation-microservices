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

class UpdateNameType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullName', TextType::class, [
                'attr' => [
                    'class' => 'form-control',
                ],
                'required' => true,
                'label' => 'Nom / Prenom',
                'label_attr' => [
                    'class' => 'form-label mt-2',
                ],
                'constraints' => [
                    new Assert\Length(min: 2, max: 150),
                    new Assert\NotBlank(),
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
