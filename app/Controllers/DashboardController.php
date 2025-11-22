<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Person;

class DashboardController extends Controller{
        public function index(){
             $personModel = new Person();
        $persons = $personModel->all();
            $this->view('dashboard/index',compact('persons'));
        }


         public function getPersonsData(){
        $personModel = new Person();
        $persons = $personModel->all();

        header('Content-Type: application/json');
        echo json_encode($persons);
    }


}