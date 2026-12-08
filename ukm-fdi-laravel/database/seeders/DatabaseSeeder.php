<?php
namespace Database\Seeders;
use App\Models\User; use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
 public function run():void { User::updateOrCreate(['email'=>'admin@ukmfdi.test'],['name'=>'Admin UKM FDI','password'=>'password']); $this->call(ProgramSeeder::class); }
}
