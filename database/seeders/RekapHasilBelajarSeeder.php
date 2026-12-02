<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RekapHasilBelajarSeeder extends Seeder
{
   public function run(): void
{
    $data = [
        ['nim'=>3,'kelas'=>'A','ipk'=>2.74,'semester'=>5,'total_sks'=>105],
        ['nim'=>4,'kelas'=>'B','ipk'=>3.52,'semester'=>5,'total_sks'=>105],
        ['nim'=>2,'kelas'=>'B','ipk'=>3.23,'semester'=>7,'total_sks'=>139],
        ['nim'=>1,'kelas'=>'A','ipk'=>2.75,'semester'=>5,'total_sks'=>105],
        ['nim'=>6,'kelas'=>'A','ipk'=>2.50,'semester'=>5,'total_sks'=>104],
        ['nim'=>5,'kelas'=>'B','ipk'=>3.70,'semester'=>7,'total_sks'=>139],
        ['nim'=>8,'kelas'=>'B','ipk'=>2.80,'semester'=>5,'total_sks'=>104],
        ['nim'=>7,'kelas'=>'A','ipk'=>3.01,'semester'=>3,'total_sks'=>63],
    ];

    foreach ($data as $item) {
        \App\Models\RekapHasilBelajar::create($item);
    }
}

}
