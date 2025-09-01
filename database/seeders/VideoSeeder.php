<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class VideoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(path: 'database/json/videos.json');

        $data = collect(json_decode($json));

        $data->each(function($video){
            Video::create([
                'title' => $video->title,
                'url' => $video->url,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        });
        
    }
}
