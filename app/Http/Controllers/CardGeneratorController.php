<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Yaml\Yaml;
use App\Http\Requests\GenerateCardRequest; 

class CardGeneratorController extends Controller
{
    /**
     * Display the card generator view.
     */
    public function show()
    {
        // Path to the YAML file
        $yamlFilePath = storage_path('app/templates.yaml');

        // Check if the file exists
        if (!file_exists($yamlFilePath)) {
            abort(500, 'Template configuration file not found.');
        }

        // Parse the YAML file
        $templatesConfig = Yaml::parseFile($yamlFilePath);
        $templates = $templatesConfig['templates'] ?? [];

        // Pass the templates to the view
        return view('card-generator', ['templates' => $templates]);
    }


    /**
     * Validate the form data and process the image upload.
     */
    public function generate(GenerateCardRequest $request)
    {
        $validated = $request->validated();

    // Convert uploaded image to base64 string (no saving to disk)
    $imageFile = $request->file('image');
    $imageData = base64_encode(file_get_contents($imageFile->getRealPath()));
    $mimeType = $imageFile->getMimeType();

    $imageUrl = "data:{$mimeType};base64,{$imageData}";

    return response()->json([
        'success' => true,
        'data' => array_merge($validated, ['imageUrl' => $imageUrl]),
    ]);
    }
}