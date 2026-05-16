<?php

/*
WoW Signup Page - A PHP Signup page for CMaNGOS-based WoW servers.
Copyright (C) 2026 Logan C. et al. loganius@cghmn.org

This program is free software: you can redistribute it and/or modify it under
the terms of the GNU General Public License as published by the Free Software
Foundation, either version 3 of the License, or (at your option) any later
version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY
WARRANTY; without even the implied warranty of  MERCHANTABILITY or FITNESS FOR
A PARTICULAR PURPOSE. See the GNU General Public License for more details.

You should have received a copy of the GNU General Public License along with
this program.  If not, see <http://www.gnu.org/licenses/>.
*/

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;

class SignupType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('username', TextType::class, [
                'constraints' => [
                    new Regex(
                        pattern: '/^[a-z][!#-~]{0, 9}$/i',
                        message: 'You must enter a valid username ' .
                        '(no spaces, quotation marks, or non-English characters, ' .
                        'and no more than 10 characters).',
                    ),
                    new NotBlank(
                        message: 'Please choose a username ya dingus.',
                    ),
                ],
                'label_attr' => ['class' => 'required-opt'],
            ])
            ->add('password', RepeatedType::class, [
                'type' => PasswordType::class,
                'invalid_message' => 'Sorry, your passwords don\'t match. Please try again.',
                'required' => true,
                'first_options'  => ['label' => 'Password'],
                'second_options' => ['label' => 'Confirm Password'],
                'options' => ['label_attr' => ['class' => 'required-opt']],
                'constraints' => [
                    new NotBlank(
                        message: 'Please choose a password.'
                    ),
                    new Regex(
                        pattern: '/^[^"]{6,16}$/i',
                        message: 'You must enter a valid password ' .
                        '(no quotation marks and no more than 16 characters).',
                    )
                ],
            ])
            ->add('submit', SubmitType::class, ['label' => 'Submit']);
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
