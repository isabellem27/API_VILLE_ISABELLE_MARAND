<?php

namespace App\Form;

use App\Entity\VillesFrance;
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
            ->add('nomSimple')
            ->add('nomReel')
            ->add('nomSoundex')
            ->add('nomMetaphone')
            ->add('codePostal')
            ->add('commune')
            ->add('codeCommune')
            ->add('arrondissement')
            ->add('canton')
            ->add('amdi')
            ->add('population2010')
            ->add('population1999')
            ->add('population2012')
            ->add('densite2010')
            ->add('surface')
            ->add('longitudeDeg')
            ->add('latitudeDeg')
            ->add('longitudeGrd')
            ->add('latitudeGrd')
            ->add('longitudeDms')
            ->add('latitudeDms')
            ->add('zmin')
            ->add('zmax')
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => VillesFrance::class,
        ]);
    }
}
