<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Symfony\Component\Yaml\Yaml; 

class GenerateCardRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Get template keys to ensure a valid festival is selected
        $yamlFilePath = storage_path('app/templates.yaml');
        $templatesConfig = Yaml::parseFile($yamlFilePath);
        $templateKeys = array_keys($templatesConfig['templates'] ?? []);

        return [
            'name' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'festivalKey' => ['required', Rule::in($templateKeys)],
            'image' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,gif',
                'max:5120', // 5120 KB = 5MB
                'dimensions:max_width=200,max_height=200',
            ],
        ];
    }
}
