<?php

namespace App\Form;

use App\Entity\Page;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PageType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Page Title',
                'attr' => ['class' => 'form-control']
            ])
            ->add('slug', TextType::class, [
                'label' => 'URL Slug',
                'attr' => [
                    'class' => 'form-control',
                    'pattern' => '^[a-z0-9-]+$',
                    'title' => 'Only lowercase letters, numbers, and hyphens are allowed'
                ],
                'help' => 'This will be the URL path for your page (e.g., "about-us")'
            ])
            ->add('status', ChoiceType::class, [
                'label' => 'Status',
                'choices' => [
                    'Draft' => Page::STATUS_DRAFT,
                    'Published' => Page::STATUS_PUBLISHED,
                    'Unpublished' => Page::STATUS_UNPUBLISHED,
                ],
                'attr' => ['class' => 'form-select']
            ])
            ->add('metaDescription', TextareaType::class, [
                'label' => 'Meta Description',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 3,
                    'maxlength' => 160
                ],
                'help' => 'SEO description (max 160 characters)'
            ])
            ->add('metaKeywords', TextareaType::class, [
                'label' => 'Meta Keywords',
                'required' => false,
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 2
                ],
                'help' => 'Comma-separated keywords for SEO'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Page::class,
        ]);
    }
}
