<?php

namespace App\Form;

use App\Entity\Contact;
use App\Entity\Product;
use Doctrine\ORM\EntityRepository;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class ContactFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstname', TextType::class, [
                'label' => 'Prénom <span class="text-red">*</span>',
                'label_html' => true,
                'label_attr' => [
                    'class' => 'fw-6'
                ],
                'attr' => [
                    'placeholder' => 'Prénom'
                ],
                'constraints' => [
                    new NotBlank(),
                    new Length([
                        'min' => 2,
                        'minMessage' => 'Votre prénom doit contenir au minimum {{ limit }} lettres',
                    ]),
                ],
            ])

            ->add('lastname', TextType::class, [
                'label' => 'Nom <span class="text-red">*</span>',
                'label_html' => true,
                'label_attr' => [
                    'class' => 'fw-6'
                ],
                'attr' => [
                    'placeholder' => 'Nom'
                ],
                'constraints' => [
                    new NotBlank(),
                    new Length([
                        'min' => 2,
                        'minMessage' => 'Votre prénom doit contenir au minimum {{ limit }} lettres',
                    ]),
                ],
            ])

            ->add('phone', TelType::class, [
                'label' => 'Téléphone <span class="text-red">*</span>',
                'label_html' => true,
                'label_attr' => [
                    'class' => 'fw-6'
                ],
                'label_attr' => [
                    'class' => 'fw-6'
                ],
                'attr' => [
                    'placeholder' => 'Téléphone',
                ],
                'constraints' => [
                    new NotBlank(),
                ],
            ])

            ->add('email', EmailType::class,[
                'label' => 'Email <span class="text-red">*</span>',
                'label_html' => true,
                'label_attr' => [
                    'class' => 'fw-6'
                ],
                'attr' => [
                    'placeholder' => 'Email'
                ],
            ])

            ->add("message", TextareaType::class, [
                'label' => 'Message <span class="text-red">*</span>',
                'label_html' => true,
                'label_attr' => [
                    'class' => 'fw-6'
                ],
                'attr' => [
                    'placeholder' => 'Message'
                ],
                'constraints' => [
                    new NotBlank(),
                ],
            ]);

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Contact::class
        ]);
    }
}
