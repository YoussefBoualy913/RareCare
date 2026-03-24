<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class Permissionseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $permissions = [
   
       'create_patient',
       'update_patient',
      ' delete_patient',
       'view_patient',
       'generate_report'

];
foreach ($permissions as $name) {
        Permission::findOrCreate($name);   
    }
    }
}
