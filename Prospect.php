<?php
class Prospect {
    private $codProspect;
    private $nome;
    private $email;
    private $celular;
    private $facebook;
    private $whatsapp;

    public function __construct($nome = "", $email = "", $celular = "", $facebook = "", $whatsapp = "", $codProspect = null) {
        $this->nome = $nome;
        $this->email = $email;
        $this->celular = $celular;
        $this->facebook = $facebook;
        $this->whatsapp = $whatsapp;
        $this->codProspect = $codProspect;
    }

    public function getCodProspect() { return $this->codProspect; }
    public function getNome() { return $this->nome; }
    public function getEmail() { return $this->email; }
    public function getCelular() { return $this->celular; }
    public function getFacebook() { return $this->facebook; }
    public function getWhatsapp() { return $this->whatsapp; }

    public function setCodProspect($codProspect) { $this->codProspect = $codProspect; }
    public function setNome($nome) { $this->nome = $nome; }
    public function setEmail($email) { $this->email = $email; }
    public function setCelular($celular) { $this->celular = $celular; }
    public function setFacebook($facebook) { $this->facebook = $facebook; }
    public function setWhatsapp($whatsapp) { $this->whatsapp = $whatsapp; }
}
