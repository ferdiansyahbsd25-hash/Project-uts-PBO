<?php
// Classes/Dosen.php
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/CetakLaporan.php';

class Dosen extends User implements CetakLaporan {
    private $mataKuliahDiampu;

    public function __construct($id, $nama, $mataKuliahDiampu) {
        parent::__construct($id, $nama);
        $this->mataKuliahDiampu = $mataKuliahDiampu;
    }

    public function getMataKuliahDiampu() { return $this->mataKuliahDiampu; }

    public function getRole() { 
        return 'Dosen'; 
    }

    public function toArray() {
        return [
            'type' => 'dosen',
            'id' => $this->id,
            'nama' => $this->nama,
            'mataKuliahDiampu' => $this->mataKuliahDiampu
        ];
    }

    public function cetak() {
        // Polymorphism: Dosen mencetak laporan mengajar, bukan KHS
        $html = "<div class='dosen-card'>";
        $html .= "<h3>Jadwal / Laporan Mengajar</h3>";
        $html .= "<p><strong>NIDN:</strong> {$this->id}</p>";
        $html .= "<p><strong>Nama Dosen:</strong> {$this->nama}</p>";
        $html .= "<p><strong>MK Diampu:</strong> {$this->mataKuliahDiampu}</p>";
        $html .= "<p><em>Status: Aktif Mengajar</em></p>";
        $html .= "</div>";

        return $html;
    }
}
