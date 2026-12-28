<?php

defined('BASEPATH') OR exit('No Direct Script Acces Allowed');
/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Pushws
 *
 * @author Achmad-PC
 */
require FCPATH . 'vendor/autoload.php';

class Pushws {

    //put your code here
    protected $ip = "";
    protected $port = "";
    protected $pesan = "";

    public function __construct($ip = "10.10.0.17", $port = "") {
        $this->ip = $ip;
        $this->port = $port;
    }

    public function setPesan(string $pesan) {
        $this->pesan = $pesan;
    }

    public function send() {
        try {
            $options = [
                "uri" => "ws://{$this->ip}:{$this->port}",
                'opcode' => 'text',
            ];
            $client = new \WebSocket\Client($options['uri'], $options);
            $client->send($this->pesan);
            $client->close();
        } catch (\Throwable $e) {
            throw $e;
        }
    }
}
