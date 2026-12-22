<?php

namespace App\Controller;

use App\Model\Signature;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class StatsController extends AbstractController
{
    public function index(Signature $signatureModel)
    {
        return $this->render('Stats/index.html.twig', [
            'stats' => $signatureModel->overallStats(),
            'hours' => $signatureModel->hourlyStats(),
        ]);
    }

//    public function cloud(Signature $signatureModel)
//    {
//        $top100Words = $signatureModel->top100OccupationWords();
//
//        foreach ($top100Words as $word => $count)
//        {
//            echo "1\t$word\n";
//        }
//        die;
//    }
}