<?php

namespace App\Http\Controllers;

use App\Models\AiAnalysis;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiServiceController extends Controller
{
    protected $aiServiceUrl;

    public function __construct()
    {
        $this->aiServiceUrl = config('services.ai_service.url', 'http://localhost:8000');
    }

    public function summarizeDocument(Request $request)
    {
        $request->validate([
            'document_id' => 'required|exists:documents,id',
        ]);

        $document = Document::findOrFail($request->document_id);
        $content = file_get_contents(storage_path('app/' . $document->file_path));

        try {
            $response = Http::timeout(60)->post($this->aiServiceUrl . '/api/summarize', [
                'text' => $content,
                'document_type' => $document->document_type,
            ]);

            if ($response->successful()) {
                $result = $response->json();
                
                $analysis = AiAnalysis::create([
                    'document_id' => $document->id,
                    'analysis_type' => 'summarization',
                    'result' => $result,
                    'confidence_score' => $result['confidence'] ?? null,
                    'tokens_used' => $result['tokens_used'] ?? null,
                ]);

                // Update document with summary
                $document->update(['summary' => $result['summary']]);

                return response()->json([
                    'success' => true,
                    'summary' => $result['summary'],
                    'analysis' => $analysis,
                ]);
            }

            return response()->json(['success' => false, 'message' => 'AI service error'], 500);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function findPrecedents(Request $request)
    {
        $request->validate([
            'case_description' => 'required|string',
            'jurisdiction' => 'nullable|string',
        ]);

        try {
            $response = Http::timeout(60)->post($this->aiServiceUrl . '/api/precedents', [
                'description' => $request->case_description,
                'jurisdiction' => $request->jurisdiction ?? 'Nigeria',
            ]);

            if ($response->successful()) {
                return response()->json($response->json());
            }

            return response()->json(['success' => false, 'message' => 'AI service error'], 500);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function legalResearch(Request $request)
    {
        $request->validate([
            'query' => 'required|string',
        ]);

        try {
            $response = Http::timeout(60)->post($this->aiServiceUrl . '/api/research', [
                'query' => $request->query,
            ]);

            if ($response->successful()) {
                return response()->json($response->json());
            }

            return response()->json(['success' => false, 'message' => 'AI service error'], 500);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function analyzeContract(Request $request)
    {
        $request->validate([
            'document_id' => 'required|exists:documents,id',
        ]);

        $document = Document::findOrFail($request->document_id);
        $content = file_get_contents(storage_path('app/' . $document->file_path));

        try {
            $response = Http::timeout(60)->post($this->aiServiceUrl . '/api/analyze-contract', [
                'text' => $content,
            ]);

            if ($response->successful()) {
                $result = $response->json();
                
                AiAnalysis::create([
                    'document_id' => $document->id,
                    'analysis_type' => 'contract_analysis',
                    'result' => $result,
                    'confidence_score' => $result['confidence'] ?? null,
                ]);

                return response()->json($result);
            }

            return response()->json(['success' => false, 'message' => 'AI service error'], 500);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function predictOutcome(Request $request)
    {
        $request->validate([
            'case_description' => 'required|string',
            'precedents' => 'nullable|array',
        ]);

        try {
            $response = Http::timeout(60)->post($this->aiServiceUrl . '/api/predict-outcome', [
                'description' => $request->case_description,
                'precedents' => $request->precedents ?? [],
            ]);

            if ($response->successful()) {
                return response()->json($response->json());
            }

            return response()->json(['success' => false, 'message' => 'AI service error'], 500);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
