<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\ProductType;
class ProductTypeSeeder extends Seeder {
 public function run(): void {
  foreach (['Book','Music','Game'] as $label) {
   if (!ProductType::where('type',$label)->exists()) { $type = new ProductType(); $type->type = $label; $type->save(); }
  }
 }
}
