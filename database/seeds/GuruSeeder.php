<?php

use App\Guru;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        DB::table('guru')->delete();
        Guru::create([
            'kodeguru'      =>  '2020120128',
            'nama'          =>  'Perwira Alam Shah',
            'tempatlahir'   =>  'Indonesia',
            'tgllahir'      =>  '2000-05-02',
            'email'         =>  'perwira@gmail.com',
            'alamat'        =>  'Probolinggo',
            'nohp'          =>  '081499736845'
        ]);
        Guru::create([
            'kodeguru'      =>  '2020120126',
            'nama'          =>  'M. Fikih Nurul Fatkhan',
            'tempatlahir'   =>  'Indonesia',
            'tgllahir'      =>  '2000-08-15',
            'email'         =>  'fikih@gmail.com',
            'alamat'        =>  'Mojokerto',
            'nohp'          =>  '081590196844'
        ]);
        Guru::create([
            'kodeguru'      =>  '2020120132',
            'nama'          =>  'Muhammad Galang Firmansyah',
            'tempatlahir'   =>  'Indonesia',
            'tgllahir'      =>  '2000-02-20',
            'email'         =>  'galang@gmail.com',
            'alamat'        =>  'Tulungagung',
            'nohp'          =>  '082495736745'
        ]);
        Guru::create([
            'kodeguru'      =>  '2020120135',
            'nama'          =>  'Yupsiki',
            'tempatlahir'   =>  'Indonesia',
            'tgllahir'      =>  '2000-04-10',
            'email'         =>  'yupsiki@gmail.com',
            'alamat'        =>  'Probolinggo',
            'nohp'          =>  '085419748641'
        ]);
        Guru::create([
            'kodeguru'      =>  '2020120139',
            'nama'          =>  'Mohammad Mahandhika Sultan Romadhon',
            'tempatlahir'   =>  'Indonesia',
            'tgllahir'      =>  '2000-10-13',
            'email'         =>  'sultan@gmail.com',
            'alamat'        =>  'Tulungagung',
            'nohp'          =>  '087953766855'
        ]);
    }
}
