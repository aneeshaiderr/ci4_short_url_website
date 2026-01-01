<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class URLController extends BaseController
{
    private $db;
    public function __construct(){
        $this->db= db_connect();
    }

    public function urlShortener()
    {
        $prevShortcode="";
        $prevLongURL ="";
        if($this->request->getMethod()=="post"){
        $shortcode= $this->getURLShortcode();
        $long_url =  $this->request->getPost("long_url");
        $tableObject = $this->db->table("urls");
        $tableObject->insert([
            "long_url"=>$long_url,
            "shortcode"=>$shortcode

        ]);
        $prevShortcode=$shortcode;
        $prevLongURL =$long_url;
        }
        return view("url-shortener", [
            "shortcode"=> $prevShortcode,
            "longurl"=>$prevLongURL,
        ]);

    }
   private function getURLShortcode()
    {
        $stringPattern = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
        $shufflePattern =str_shuffle($stringPattern);
        return substr(str_shuffle($stringPattern), 0, 6);
    }
}
