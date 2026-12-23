<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder; use App\Models\{User,Category};
class DatabaseSeeder extends Seeder { public function run(): void { foreach([['Hardware','Komputer dan perangkat keras'],['Software','Aplikasi'],['Jaringan','Internet dan jaringan'],['Printer','Perangkat printer'],['Lainnya','Kendala lain']] as [$name,$desc]) Category::firstOrCreate(['category_name'=>$name],['description'=>$desc]); User::firstOrCreate(['username'=>'admin'],['employee_id'=>'ADM001','email'=>'admin@helpdesk.local','name'=>'Admin','password'=>'admin123','role'=>'admin','department'=>'IT Support']); } }
