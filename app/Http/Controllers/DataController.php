<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataController extends Controller
{
    public function index()
    {
        $submissions = [];
        $directory = storage_path('app/submissions');

        if (is_dir($directory)) {
            $files = glob($directory . '/*.json');

            foreach ($files as $file) {
                $content = file_get_contents($file);
                $data = json_decode($content, true);

                if ($data) {
                    $submissions[] = $data;
                }
            }
        }

        return view('data', ['submissions' => $submissions]);
    }
}
