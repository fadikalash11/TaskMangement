<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $Categoiers=['work',
    
 'Personal','projects', 'Education','Data secince '  ];

 foreach ($Categoiers as $categoty)
Category::create(['name'=>$categoty]);
    }
}
