<?php

require_once __DIR__.'../../Models/Country.php';

class Countrycontroller{
    public function __construct()
    {
        
    }

    public function list(){
        $countries=Country::all();
        header('Content-Type:application/json');
        echo json_encode($countries);
    }
}

?>