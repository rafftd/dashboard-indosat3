<?php

namespace Database\Seeders;

use App\Models\VendorShipment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class VendorShipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendorUser = User::where('role', 'vendor')->first();
        
        if (!$vendorUser) {
            echo "Warning: Vendor user not found. Skipping seeder.\n";
            return;
        }

        // Create sample shipments using existing foto files
        $existingFotos = [
            '5VBzHF2InubF539KsNcqofDCiPI0LQkG3kXbFdsD.jpg',
            'AX3Ey3B5AfPXMLoyABIt94W5cLMLMmuarJ8yeRWx.jpg',
            'fVVavMJEmAh5PRkaSBb3n360hEDIN1ou8YZbxM5A.jpg',
        ];

        VendorShipment::create([
            'user_id' => $vendorUser->id,
            'resi_pengiriman' => 'JNE12345678901',
            'nama_vendor' => 'PT Vendor Utama',
            'kontak_vendor' => null,
            'jenis_item' => 'Banner, Spanduk',
            'jumlah_item' => '50 pcs',
            'alamat_pengiriman' => 'Jl. Raya Surabaya No. 123, Surabaya',
            'tanggal_pengiriman' => Carbon::now()->subDays(5),
            'catatan' => 'Pengiriman sesuai PO, barang dalam kondisi baik',
            'foto_resi' => $existingFotos[0],
            'status' => 'Selesai',
        ]);

        VendorShipment::create([
            'user_id' => $vendorUser->id,
            'resi_pengiriman' => 'TIKI98765432109',
            'nama_vendor' => 'CV Printing Jaya',
            'kontak_vendor' => null,
            'jenis_item' => 'Backdrop event',
            'jumlah_item' => '20 pcs',
            'alamat_pengiriman' => 'Jl. Pahlawan No. 45, Semarang',
            'tanggal_pengiriman' => Carbon::now()->subDays(3),
            'catatan' => 'Pengiriman urgent, sudah dikonfirmasi penerima',
            'foto_resi' => $existingFotos[1],
            'status' => 'Dalam Proses',
        ]);

        VendorShipment::create([
            'user_id' => $vendorUser->id,
            'resi_pengiriman' => 'SICEPAT55667788',
            'nama_vendor' => 'UD Banner Express',
            'kontak_vendor' => null,
            'jenis_item' => 'Bunting, Banner',
            'jumlah_item' => '100 pcs',
            'alamat_pengiriman' => 'Jl. Ahmad Yani No. 88, Bandung',
            'tanggal_pengiriman' => Carbon::now()->subDays(1),
            'catatan' => 'Pengiriman untuk event besar',
            'foto_resi' => $existingFotos[2],
            'status' => 'Dalam Proses',
        ]);
    }
}
