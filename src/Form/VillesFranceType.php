<?php

namespace App\Form;

use App\Entity\Villesfrance;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class VillesFranceType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('departement')
            ->add('slug')
            ->add('nom')
            ->add('nomsimple')
            ->add('nomreel')
            ->add('nomsoundex')
            ->add('nommetaphone')
            ->add('codepostal')
            ->add('commune')
            ->add('codecommune')
            ->add('arrondissement')
            ->add('canton')
            ->add('amdi')
            ->add('population2010')
            ->add('population1999')
            ->add('population2012')
            ->add('densite2010')
            ->add('surface')
            ->add('longitudedeg')
            ->add('latitudedeg')
            ->add('longitudegrd')
            ->add('latitudegrd')
            ->add('longitudedms')
            ->add('latitudedms')
            ->add('zmin')
            ->add('zmax')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Villesfrance::class,
        ]);
    }
}
