<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiProviderSetting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class AiProviderSettingController extends Controller
{
    public function index()
    {
        $setting = AiProviderSetting::where('is_active', true)->first();

        return view('admin.ai-provider-settings', compact('setting'));
    }

    public function update(Request $request)
    {
        

        $validated = $request->validate([
            'provider' => [
                'required',
                'string',
                Rule::in([
                    'openai',
                    'anthropic',
                    'groq',
                    'openrouter',
                    'nvidia',
                ]),
            ],
            'api_key' => ['nullable', 'string', 'max:1000'],
            'model' => ['required', 'string', 'max:255'],
            'temperature' => ['required', 'numeric', 'min:0', 'max:2'],
            'max_tokens' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $setting = AiProviderSetting::first();

        $data = [
            'provider' => $validated['provider'],
            'model' => $validated['model'],
            'temperature' => $validated['temperature'],
            'max_tokens' => $validated['max_tokens'],
            'is_active' => $request->boolean('is_active'),
        ];

        // API key sirf tab update karo jab Admin nayi key enter kare.
        if (!empty($validated['api_key'])) {
            $data['api_key'] = $validated['api_key'];
        }

        if ($setting) {
            $setting->update($data);
        } else {
            $setting = AiProviderSetting::create($data);
        }

        return redirect()
            ->route('admin.ai-provider-settings')
            ->with('success', 'AI provider settings updated successfully.');
    }

    
    public function apiSettings(Request $request)
    {
        $setting = AiProviderSetting::where('is_active', true)->first();

        if (!$setting) {
            return response()->json([
                'status' => false,
                'message' => 'AI provider settings not configured.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'provider' => $setting->provider,
                'model' => $setting->model,
                'temperature' => $setting->temperature,
                'max_tokens' => $setting->max_tokens,
            ],
        ]);
    }

    public function pythonSettings(Request $request)
    {
        $setting = AiProviderSetting::where('is_active', true)->first();

        if (!$setting) {
            return response()->json([
                'status' => false,
                'message' => 'AI provider settings not configured.',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'provider' => $setting->provider,
                'api_key' => $setting->api_key,
                'model' => $setting->model,
                'temperature' => $setting->temperature,
                'max_tokens' => $setting->max_tokens,
            ],
        ]);
    }
}