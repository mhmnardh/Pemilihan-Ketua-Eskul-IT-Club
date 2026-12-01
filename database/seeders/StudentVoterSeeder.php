<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class StudentVoterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $students = [
            ['nisn' => '0092949440', 'name' => 'Arya Pamukhur Prabawa'],
            ['nisn' => '0097949320', 'name' => 'Awal Purnama'],
            ['nisn' => '0097057802', 'name' => 'Ervana Arafa'],
            ['nisn' => '0099565027', 'name' => 'Fathin Zidni Qinthara'],
            ['nisn' => '0085821301', 'name' => 'Gazlan Hazieq El Akbar'],
            ['nisn' => '0088358895', 'name' => 'Jasmine Dwi Rista'],
            ['nisn' => '0107600597', 'name' => 'M Fadil Pratama'],
            ['nisn' => '0092239942', 'name' => 'M Fadlan Alfarizal Akbar'],
            ['nisn' => '3091030914', 'name' => 'M Gibran Rasyad Bais Sukmana'],
            ['nisn' => '0093786332', 'name' => 'M Rizky Pratama'],
            ['nisn' => '0094352376', 'name' => 'M Tifal H RamdaNur Purta'],
            ['nisn' => '242511592', 'name' => 'Moch Naufal Surya Salim'],
            ['nisn' => '0091610557', 'name' => 'Muhaimin Hasan Ardhi Muqaffi'],
            ['nisn' => '0099250374', 'name' => 'Nayla Mutiara'],
            ['nisn' => '0085222796', 'name' => 'Rustaman Delvianova'],
            ['nisn' => '0094117244', 'name' => 'Shafwan Sauqi Al fajar'],
            ['nisn' => '0109173707', 'name' => 'Sultan Hifdzu Al-dien'],
            ['nisn' => '0095647260', 'name' => 'Syifa Oktafiani'],
            ['nisn' => '0092270438', 'name' => 'Tristan Malika Zulkifli'],
            ['nisn' => '0112691186', 'name' => 'Rahma Maemona Mustika'],
            ['nisn' => '0113468614', 'name' => 'Izhad Ananda Risan'],
            ['nisn' => '0105268748', 'name' => 'M Fajrin Alfarizi'],
            ['nisn' => '0107248300', 'name' => 'Jaskia Ellysya'],
            ['nisn' => '3090434616', 'name' => 'Syakira Adelia Zahra'],
            ['nisn' => '0104257499', 'name' => 'Muhammad Alifha Akbar Ramdhana'],
            ['nisn' => '3117754434', 'name' => 'Naswa Asri Munipah'],
            ['nisn' => '0108950587', 'name' => 'Erlangga Putra Kaumbur'],
            ['nisn' => '0109557856', 'name' => 'Muhammad Raihan Qori Kusumah'],
            ['nisn' => '0115678158', 'name' => 'Risa Aila'],
            ['nisn' => '0112136686', 'name' => 'Naila Putri Tasgar'],
            ['nisn' => '0114305408', 'name' => 'Quinsha Azka Berliani'],
            ['nisn' => '0114738300', 'name' => 'Meysa Anggraeni'],
            ['nisn' => '0116038084', 'name' => 'Andi M Dzaki Jumayyil'],
            ['nisn' => '0102649216', 'name' => 'Ihsam Alaudin'],
            ['nisn' => '0108703373', 'name' => 'Syifa Widya Akrimah'],
            ['nisn' => '0119582386', 'name' => 'Jasmine Nasyashira Zahrani'],
            ['nisn' => '0111087488', 'name' => 'Khalida Shofiyatul Ashfia'],
            ['nisn' => '0082535790', 'name' => 'Cinta Syara Aulia'],
            ['nisn' => '0093734371', 'name' => 'Revana Novianti'],
            ['nisn' => '0091166883', 'name' => 'Andri Salim'],
            ['nisn' => '0111402895', 'name' => 'Naila Puteri Alifa'],
            ['nisn' => '0095537661', 'name' => 'Muhamad Syaban Ziyad Thoriq'],
        ];

        foreach ($students as $student) {
            User::query()->updateOrCreate(
                ['nis' => $student['nisn']],
                [
                    'name' => $student['name'],
                    'email' => $student['nisn'] . '@students.local',
                    'password' => $student['name'],
                    'is_admin' => false,
                ],
            );
        }

        $this->command?->info('Berhasil menyiapkan 42 akun pemilih siswa.');
    }
}
