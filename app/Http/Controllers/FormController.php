<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    public function show()
    {
        return view('form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

        $filename = 'data_' . time() . '_' . uniqid() . '.json';
        $filepath = storage_path('app/submissions/' . $filename);

        if (!is_dir(storage_path('app/submissions'))) {
            mkdir(storage_path('app/submissions'), 0755, true);
        }

        file_put_contents($filepath, json_encode($validated, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

        return redirect()->route('form.show')->with('success', 'Данные успешно сохранены!');
    }
}
