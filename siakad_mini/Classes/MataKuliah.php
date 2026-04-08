<?php
// Classes/MataKuliah.php

class MataKuliah {
    private $kode;
    private $nama;
    private $sks;
    private $dosenPengampu;

    public function __construct($kode, $nama, $sks, $dosenPengampu) {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->sks = $sks;
        $this->dosenPengampu = $dosenPengampu;
    }

    public function getKode() { return $this->kode; }
    public function  getNama() { return $this->nama; }
    public function getSks() { return $this->sks; }
    public function getDosenPengampu() { return $this->dosenPengampu; }

    public function toArray() {
        return [
            'kode' => $this->kode,
            'nama' => $this->nama,
            'sks' => $this->sks,
            'dosenPengampu' => $this->dosenPengampu
        ];
    }
}
