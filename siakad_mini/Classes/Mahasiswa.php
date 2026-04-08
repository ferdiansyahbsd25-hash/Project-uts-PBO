<?php
// Classes/Mahasiswa.php
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/CetakLaporan.php';

class Mahasiswa extends User implements CetakLaporan {
    private $jurusan;
    private $khs = []; // array of grades

    public function __construct($id, $nama, $jurusan, $khs = []) {
        parent::__construct($id, $nama);
        $this->jurusan = $jurusan;
        $this->khs = $khs;
    }

    public function getJurusan() { return $this->jurusan; }
    
    public function addNilai($kodeMK, $namaMK, $sks, $nilaiHuruf) {
        $this->khs[] = [
            'kode' => $kodeMK,
            'nama' => $namaMK,
            'sks' => $sks,
            'nilai_huruf' => $nilaiHuruf
        ];
    }
    
    public function getNilaiAngka($huruf) {
        switch(strtoupper($huruf)) {
            case 'A': return 4;
            case 'B': return 3;
            case 'C': return 2;
            case 'D': return 1;
            default: return 0;
        }
    }

    public function hitungIPK() {
        if (empty($this->khs)) return 0;
        
        $totalSKS = 0;
        $totalBobot = 0;

        foreach ($this->khs as $mk) {
            $sks = (int)$mk['sks'];
            $nilaiAngka = $this->getNilaiAngka($mk['nilai_huruf']);
            
            $totalSKS += $sks;
            $totalBobot += ($sks * $nilaiAngka);
        }

        if ($totalSKS == 0) return 0;
        return round($totalBobot / $totalSKS, 2);
    }

    public function getRole() { 
        return 'Mahasiswa'; 
    }
    
    public function getKHS() {
        return $this->khs;
    }

    // Custom serialize for saving state
    public function toArray() {
        return [
            'type' => 'mahasiswa',
            'id' => $this->id,
            'nama' => $this->nama,
            'jurusan' => $this->jurusan,
            'khs' => $this->khs
        ];
    }

    public function cetak() {
        $html = "<div class='khs-card'>";
        $html .= "<h3>Kartu Hasil Studi (KHS)</h3>";
        $html .= "<p><strong>NIM:</strong> {$this->id}</p>";
        $html .= "<p><strong>Nama:</strong> {$this->nama}</p>";
        $html .= "<p><strong>Jurusan:</strong> {$this->jurusan}</p>";
        
        $html .= "<table class='retro-table'>";
        $html .= "<thead><tr><th>Kode MK</th><th>Mata Kuliah</th><th>SKS</th><th>Nilai</th></tr></thead><tbody>";
        foreach ($this->khs as $mk) {
            $html .= "<tr>";
            $html .= "<td>{$mk['kode']}</td>";
            $html .= "<td>{$mk['nama']}</td>";
            $html .= "<td>{$mk['sks']}</td>";
            $html .= "<td>{$mk['nilai_huruf']}</td>";
            $html .= "</tr>";
        }
        $html .= "</tbody></table>";
        
        $html .= "<div class='ipk-box'><strong>Total IPK: " . $this->hitungIPK() . "</strong></div>";
        $html .= "</div>";
        
        return $html;
    }
}
