<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EtudiantController extends AbstractController
{
    #[Route('/etudiant', name: 'app_etudiant')]
    public function index(): Response
    {
        return new Response("bonjour");
    }

    #[Route('/etudiant/{id<\d{2}>}', name: 'affichage_etudiant')] // {id<\d{2}>} lazem l id ykoun metkawen mn 2 chiffres aala akal makenchi mayekhdemch
    public function affichageEtudiant($id): Response
    {
        return $this->render('etudiant/index.html.twig', [
            'id' => $id,
        ]);
    }

    #[Route('/etudiant/{name}', name: 'etudiant_name')]
    public function voirNom($name): Response
    {
        return $this->render('etudiant/etudiant.html.twig', [
            'name' => $name,
        ]);
    }

    #[Route('/list',name:'liste')]
    public function listeEtudiant(){
        //liste etudiants
        $etudiants = array("mootez", "hamza");

        //liste des modules
        $modules = array(
            array("nom" => "symfony",
                "id"=>1,
                "enseignant" => "mootez",
                "nbrHeurs" => 42,
                "date" => "12-12-2024"),
            array("nom" => "JEE",
                "id"=>2,
                "enseignant" => "Hamza",
                "nbrHeurs" => 31,
                "date" => "12-10-2024"),
        );

        return $this->render('etudiant/list.html.twig', array("etudiants"=>$etudiants, "listeModules"=>$modules));
    }


    #[Route('/affectation',name:'Affectation')]
    public function affecter(){
        return $this->render('etudiant/affecter.html.twig');
    }

    #[Route('/indexFils',name:'index_fils')]
    public function indexFils(){
        return $this->render('etudiant/indexx.html.twig');
    }

}

