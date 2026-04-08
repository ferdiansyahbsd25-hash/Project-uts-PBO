<?php
// Classes/DataManager.php
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Dosen.php';
require_once __DIR__ . '/MataKuliah.php';

class DataManager {
    private $dataFile = __DIR__ . '/../data/data.json';

    public function __construct() {
        if (!file_exists($this->dataFile)) {
            $initialData = [
                'mahasiswa' => [],
                'dosen' => [],
                'mata_kuliah' => []
            ];
            file_put_contents($this->dataFile, json_encode($initialData, JSON_PRETTY_PRINT));
        }
    }

    private function readData() {
        $json = file_get_contents($this->dataFile);
        return json_decode($json, true);
    }

    private function writeData($data) {
        file_put_contents($this->dataFile, json_encode($data, JSON_PRETTY_PRINT));
    }

    // --- Mahasiswa ---
    public function getMahasiswaList() {
        $data = $this->readData();
        $list = [];
        foreach ($data['mahasiswa'] as $m) {
            $list[] = new Mahasiswa($m['id'], $m['nama'], $m['jurusan'], $m['khs']);
        }
        return $list;
    }

    public function getMahasiswa($id) {
        $list = $this->getMahasiswaList();
        foreach ($list as $m) {
            if ($m->getId() == $id) return $m;
        }
        return null;
    }

    public function addMahasiswa(Mahasiswa $m) {
        $data = $this->readData();
        // Check if ID exists
        foreach($data['mahasiswa'] as $k => $v) {
            if ($v['id'] == $m->getId()) return false;
        }
        $data['mahasiswa'][] = $m->toArray();
        $this->writeData($data);
        return true;
    }

    public function updateMahasiswa(Mahasiswa $m) {
        $data = $this->readData();
        foreach ($data['mahasiswa'] as $key => $val) {
            if ($val['id'] == $m->getId()) {
                $data['mahasiswa'][$key] = $m->toArray();
                $this->writeData($data);
                return true;
            }
        }
        return false;
    }

    // --- Mata Kuliah ---
    public function getMataKuliahList() {
        $data = $this->readData();
        $list = [];
        foreach ($data['mata_kuliah'] as $mk) {
            $list[] = new MataKuliah($mk['kode'], $mk['nama'], $mk['sks'], $mk['dosenPengampu']);
        }
        return $list;
    }
    
    public function getMataKuliah($kode) {
        $list = $this->getMataKuliahList();
        foreach ($list as $mk) {
            if ($mk->getKode() == $kode) return $mk;
        }
        return null;
    }

    public function addMataKuliah(MataKuliah $mk) {
        $data = $this->readData();
        foreach($data['mata_kuliah'] as $k => $v) {
            if ($v['kode'] == $mk->getKode()) return false;
        }
        $data['mata_kuliah'][] = $mk->toArray();
        $this->writeData($data);
        return true;
    }
}
