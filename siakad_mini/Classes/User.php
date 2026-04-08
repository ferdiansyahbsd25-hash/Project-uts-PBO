<?php
// Classes/User.php

abstract class User {
    protected $id;
    protected $nama;

    public function __construct($id, $nama) {
        $this->id = $id;
        $this->nama = $nama;
    }

    public function getId() { return $this->id; }
    public function getNama() { return $this->nama; }

    // Abstract method must be defined by subclass
    abstract public function getRole();
}
