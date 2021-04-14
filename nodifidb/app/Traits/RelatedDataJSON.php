<?php

namespace App\Traits;


trait RelatedDataJSON
{
    private $json;

    public function getRelatedDataJSON($json)
    {
        $this->json = $json;
        $this->getAccountList();

    }

    private function getAccountList()
    {

        $json = $this->json;
        
        // get related people / business
        

    }

    private function getRoleList()
    {
        // TODO 

    }


    private function getPurchaseList()
    {

        // TODO 

    }

}

?>