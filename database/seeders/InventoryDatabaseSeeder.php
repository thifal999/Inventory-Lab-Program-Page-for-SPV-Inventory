<?php

namespace Database\Seeders;

use App\Models\Aset;
use App\Models\Lab;
use App\Models\Pc;
use App\Models\RequestKebutuhan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InventoryDatabaseSeeder extends Seeder
{
    /**
     * @var array<int, array{processor: string, ram: string, ssd: string, vga: string, motherboard: string, cpu_fan: string}>
     */
    private array $pcSpecs = [
        ['processor' => 'Intel Core i5-12400', 'ram' => '16GB DDR4', 'ssd' => '512GB NVMe', 'vga' => 'Intel UHD 730', 'motherboard' => 'ASUS PRIME H610M', 'cpu_fan' => 'Stock Cooler'],
        ['processor' => 'AMD Ryzen 5 5600G', 'ram' => '16GB DDR4', 'ssd' => '512GB NVMe', 'vga' => 'Radeon Vega', 'motherboard' => 'MSI A520M-A PRO', 'cpu_fan' => 'Wraith Stealth'],
        ['processor' => 'Intel Core i7-12700', 'ram' => '32GB DDR4', 'ssd' => '1TB NVMe', 'vga' => 'GTX 1650 4GB', 'motherboard' => 'Gigabyte B660M DS3H', 'cpu_fan' => 'Tower Cooler'],
        ['processor' => 'AMD Ryzen 7 5700G', 'ram' => '16GB DDR4', 'ssd' => '512GB NVMe', 'vga' => 'Radeon Graphics', 'motherboard' => 'ASRock B550M', 'cpu_fan' => 'Stock Cooler'],
    ];

    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        RequestKebutuhan::truncate();
        Pc::truncate();
        Aset::truncate();
        User::truncate();
        Lab::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        User::create([
            'nama' => 'Thifal',
            'nim' => '2511501468',
            'username' => 'thifal123',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_SPV_INVENTORY,
            'status_aktif' => true,
            'lab_id' => null,
        ]);

        $labsConfig = [
            ['nama_lab' => 'Lab Akuntansi', 'hidup' => 25, 'mati' => 5],
            ['nama_lab' => 'Lab Network', 'hidup' => 31, 'mati' => 2],
            ['nama_lab' => 'Ruang Asisten', 'hidup' => 1, 'mati' => 0],
            ['nama_lab' => 'Lab Desain', 'hidup' => 28, 'mati' => 3],
            ['nama_lab' => 'Lab 3D', 'hidup' => 32, 'mati' => 4],
        ];

        $labs = [];
        $labAdmins = [];

        foreach ($labsConfig as $index => $config) {
            $lab = Lab::create(['nama_lab' => $config['nama_lab']]);
            $labs[] = $lab;

            $this->seedPcsForLab($lab, $config['hidup'], $config['mati']);
            $this->seedAsetsForLab($lab, $index);

            $labAdmins[] = User::create([
                'nama' => 'Admin ' . $config['nama_lab'],
                'nim' => '25115014' . (60 + $index),
                'username' => 'admin_lab' . ($index + 1),
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'lab_id' => $lab->lab_id,
                'status_aktif' => true,
            ]);
        }

        $this->seedSampleUsers($labs);
        $this->seedRequests($labs, $labAdmins);
    }

    private function seedPcsForLab(Lab $lab, int $hidup, int $mati): void
    {
        $total = $hidup + $mati;

        for ($i = 1; $i <= $total; $i++) {
            $spec = $this->pcSpecs[($i - 1) % count($this->pcSpecs)];

            Pc::create([
                'lab_id' => $lab->lab_id,
                'nomor_pc' => 'PC-' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'nama_pc' => $lab->nama_lab . ' Workstation ' . $i,
                'status_pc' => $i <= $hidup ? 'Hidup' : 'Mati',
                'processor' => $spec['processor'],
                'ram' => $spec['ram'],
                'ssd' => $spec['ssd'],
                'vga' => $spec['vga'],
                'motherboard' => $spec['motherboard'],
                'cpu_fan' => $spec['cpu_fan'],
                'keterangan' => 'Catatan spesifikasi PC unit ' . $i,
            ]);
        }
    }

    private function seedAsetsForLab(Lab $lab, int $labIndex): void
    {
        $electronicAssets = [
            ['nama_aset' => 'Monitor 24 inch', 'jumlah' => 30 + $labIndex, 'rusak' => 1],
            ['nama_aset' => 'Keyboard USB', 'jumlah' => 32 + $labIndex, 'rusak' => 2],
            ['nama_aset' => 'Mouse Optical', 'jumlah' => 32 + $labIndex, 'rusak' => 1],
            ['nama_aset' => 'Headset Lab', 'jumlah' => 20 + $labIndex, 'rusak' => 1],
            ['nama_aset' => 'Webcam HD', 'jumlah' => 10 + $labIndex, 'rusak' => 0],
            ['nama_aset' => 'UPS 650VA', 'jumlah' => 15 + $labIndex, 'rusak' => 1],
            ['nama_aset' => 'Switch 24 Port', 'jumlah' => 2, 'rusak' => 0],
        ];

        $nonElectronicAssets = [
            ['nama_aset' => 'Kursi Lab', 'jumlah' => 35 + $labIndex, 'rusak' => 2],
            ['nama_aset' => 'Meja Komputer', 'jumlah' => 30 + $labIndex, 'rusak' => 1],
            ['nama_aset' => 'Kabel LAN 5m', 'jumlah' => 50, 'rusak' => 3],
            ['nama_aset' => 'Whiteboard Marker', 'jumlah' => 12, 'rusak' => 0],
            ['nama_aset' => 'Stop Kontak 4 Lubang', 'jumlah' => 20, 'rusak' => 1],
        ];

        foreach ($electronicAssets as $asset) {
        $aset = Aset::create([
        'nama_aset'         => $asset['nama_aset'],
        'jumlah_aset'       => $asset['jumlah'],
        'jumlah_aset_rusak' => $asset['rusak'],
        'kategori'          => 'electronic',
        'lokasi'            => 'Lab',
        ]);
        $lab->asets()->attach($aset->id, [
        'stok_di_lab' => $asset['jumlah'],
        ]);
    }

        foreach ($nonElectronicAssets as $asset) {
        $aset = Aset::create([
        'nama_aset'         => $asset['nama_aset'],
        'jumlah_aset'       => $asset['jumlah'],
        'jumlah_aset_rusak' => $asset['rusak'],
        'kategori'          => 'non electronic', // ← satu-satunya yang beda
        'lokasi'            => 'Lab',
        ]);
        $lab->asets()->attach($aset->id, [
        'stok_di_lab' => $asset['jumlah'],
        ]);
    }

        Aset::create([
            'nama_aset' => 'Stok Cadangan ' . $lab->nama_lab,
            'jumlah_aset' => 4,
            'jumlah_aset_rusak' => 0,
            'kategori' => 'electronic',
            'lokasi' => 'Gudang',
        ]);
    }

    /**
     * @param  array<int, Lab>  $labs
     */
    private function seedSampleUsers(array $labs): void
    {
        $roles = ['pic', 'asisten lab', 'calon asisten'];

        foreach ($labs as $labIndex => $lab) {
            foreach ($roles as $roleIndex => $role) {
                User::create([
                    'nama' => ucfirst($role) . ' ' . $lab->nama_lab,
                    'nim' => '251160' . str_pad((string) (($labIndex * 10) + $roleIndex + 1), 4, '0', STR_PAD_LEFT),
                    'username' => str_replace(' ', '_', $role) . '_lab' . ($labIndex + 1),
                    'password' => Hash::make('password123'),
                    'role' => $role,
                    'lab_id' => $lab->lab_id,
                    'status_aktif' => true,
                ]);
            }
        }
    }

    /**
     * @param  array<int, Lab>   $labs
     * @param  array<int, User>  $labAdmins
     */
private function seedRequests(array $labs, array $labAdmins): void
{
    $requestPlans = [
        [
            'lab_index'  => 0,
            'admin_index'=> 0,
            'items'      => [
                ['aset_name' => 'Monitor 24 inch', 'jumlah' => 5,
                 'keterangan' => 'Monitor tambahan untuk praktikum akuntansi.'],
                ['aset_name' => 'Keyboard USB',    'jumlah' => 5,
                 'keterangan' => 'Keyboard pengganti yang rusak.'],
            ],
        ],
        [
            'lab_index'  => 1,
            'admin_index'=> 1,
            'items'      => [
                ['aset_name' => 'Switch 24 Port', 'jumlah' => 2,
                 'keterangan' => 'Upgrade jaringan lab network.'],
                ['aset_name' => 'Kabel LAN 5m',   'jumlah' => 10,
                 'keterangan' => 'Kabel pengganti yang rusak.'],
            ],
        ],
        [
            'lab_index'  => 3,
            'admin_index'=> 3,
            'items'      => [
                ['aset_name' => 'Headset Lab', 'jumlah' => 8,
                 'keterangan' => 'Headset untuk kelas desain multimedia.'],
            ],
        ],
    ];

    foreach ($requestPlans as $plan) {
        $lab   = $labs[$plan['lab_index']];
        $admin = $labAdmins[$plan['admin_index']];

        // 1. Buat header request (1 transaksi = 1 baris di request_kebutuhans)
        $req = RequestKebutuhan::create([
            'user_id'     => $admin->user_id,
            'lab_id'      => $lab->lab_id,
            'tanggal_req' => now()->subDays($plan['lab_index'] + 1)->toDateString(),
            'status_req'  => 'Pending',
        ]);

        // 2. Attach semua item ke header via pivot aset_request
        foreach ($plan['items'] as $itemPlan) {
            $aset = Aset::whereHas('labs', fn ($q) => $q->where('labs.lab_id', $lab->lab_id))
                        ->where('nama_aset', $itemPlan['aset_name'])
                        ->first();

            if (!$aset) continue;

            // attach() = tambah baris baru di pivot table aset_request
            $req->asets()->attach($aset->id, [
                'jumlah_request'     => $itemPlan['jumlah'],
                'keterangan_request' => $itemPlan['keterangan'],
                'status_item'        => 'Pending',
            ]);
        }
    }
}
}
