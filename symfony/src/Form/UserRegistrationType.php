<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class UserRegistrationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('fullName', TextType::class, [
                'attr' => [
                    'class' => 'form-control',
                    'style' => 'display:none',
                ],
                'required' => true,
                'constraints' => [
                    new Assert\Length(min: 2, max: 150),
                    new Assert\NotBlank(),
                ]
            ])
            ->add('Nom', TextType::class, [
                'attr' => [
                    'class' => 'form-control',
                ],
                'mapped' => false,
                'required' => true,
                'label' => 'Nom',
                'label_attr' => [
                    'class' => 'form-label mt-2',
                ]
            ])
            ->add('Prenom', TextType::class, [
                'attr' => [
                    'class' => 'form-control',
                ],
                'mapped' => false,
                'required' => true,
                'label' => 'Prénom',
                'label_attr' => [
                    'class' => 'form-label mt-2',
                ]
            ])
            ->add('phone', TelType::class, [
                'attr' => [
                    'class' => 'form-control',
                ],
                'required' => true,
                'label' => 'Téléphone',
                'label_attr' => [
                    'class' => 'form-label  mt-2',
                ],
                'constraints' => [
                    new Assert\Length(min: 8, max: 20),
                    new Assert\NotBlank(),
                ]
            ])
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
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'required' => true,
                'invalid_message' => 'Les mots de passe ne correspondent pas',
                'first_options' => [
                    'attr' => [
                        'class' => 'form-control',
                    ],
                    'label' => 'Mot de passe',
                    'label_attr' => [
                        'class' => 'form-label  mt-2',
                    ],
                    'constraints' => [
                        new Assert\NotBlank(),
                    ]
                ],
                'second_options' => [
                    'attr' => [
                        'class' => 'form-control',
                    ],
                    'label' => 'Confirmation du mot de passe',
                    'label_attr' => [
                        'class' => 'form-label  mt-2',
                    ],
                    'constraints' => [
                        new Assert\NotBlank(),
                    ]
                ],
            ])
            ->add('CGU', CheckboxType::class, [
                'attr' => [
                    'class' => 'form-check-input',
                ],
                'mapped' => false,
                'required' => true,
                'label_attr' => [
                    'class' => 'form-check-label',
                ],
                'label' => "J'accepte les <a href='#'>Conditions Générales d'Utilisation</a> ",
                'label_html' => true,
            ])
            ->add('Valider', SubmitType::class, [
                'attr' => [
                    'class' => 'btn btn-primary mt-2',
                ],
                'label' => "S'inscrire",
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
            'allow_extra_fields' => true,
        ]);
    }
}
