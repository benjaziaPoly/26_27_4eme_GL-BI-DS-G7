<?php

namespace App\Controller;

use App\Entity\Candidature;
use App\Entity\Job;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CandidatureController extends AbstractController
{
    #[Route('/candidature', name: 'list_candidature')]
    public function index(EntityManagerInterface $em): Response
    {   //list des candidiatures
        $lc= $em->getRepository(Candidature::class)->findAll();
        return $this->render('candidature/index.html.twig', [
            'listCands' => $lc,
        ]);
    }
    #[Route('/candidature/ajouter', name:'add_candidature')]
    public function add(Request $request,EntityManagerInterface $em){
        //creation d'un formulaire + save table candiudature
        $cd=new Candidature();
        $formbuilder=$this->createFormBuilder($cd);
        $formbuilder->add('candidat',TextType::class,['label'=>"Nom Candidat"]);
        $formbuilder->add('contenu',TextType::class,['label'=>"Contenu:"]);
        $formbuilder->add('date',DateType::class,['label'=>"Date:"]);
        $formbuilder->add('job',EntityType::class,
         [
            'class'=>Job::class,
            'choice_label' =>'description'
         ]
        );
        $formbuilder->add('Enregistrer',SubmitType::class);
        $form=$formbuilder->getForm();

        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->persist($cd);
            $em->flush();
            $this->addFlash('success',"votre condidature ajouté avec succées");
            return $this->redirectToRoute('list_candidature');

        }

        return $this->render('candidature/add.html.twig',
        ['form'=>$form->createView()]);

    }
}
