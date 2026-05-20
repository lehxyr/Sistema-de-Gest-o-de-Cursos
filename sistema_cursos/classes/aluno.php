<?php

class Aluno {

    private $nome;
    private $documentoIdentity;

    public function __construct($nome, $documentoIdentity) {
        $this->nome = $nome;
        $this->documentoIdentity = $documentoIdentity;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getDocumentoIdentity() {
        return $this->documentoIdentity;
    }
}

?>