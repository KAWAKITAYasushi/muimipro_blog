<?php

use Illuminate\Database\Seeder;

class EntriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $now = date('Y-m-d H:i:s');
        $values = [];
        for ($i = 0; $i < 100; ++$i) {
            $values[] = [
               'title' => "title_{$i}",
               'body' => "body_{$i}",
               'created_at' => $now,
               'updated_at' => $now
            ];
        }
        DB::table('entries')->insert($values);
    }
}
