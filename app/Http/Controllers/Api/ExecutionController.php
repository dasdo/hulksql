<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Challenge;
use App\Models\Progress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class ExecutionController extends Controller
{
    public function execute(Request $request, Challenge $challenge)
    {
        $request->validate([
            'query' => 'required|string',
        ]);

        $query = $request->input('query');

        // Security check
        $forbiddenKeywords = ['DROP', 'DELETE', 'UPDATE', 'INSERT', 'ALTER', 'TRUNCATE', 'GRANT', 'REVOKE', 'CREATE'];
        $upperQuery = strtoupper($query);
        foreach ($forbiddenKeywords as $keyword) {
            if (preg_match("/\b{$keyword}\b/", $upperQuery)) {
                return response()->json([
                    'success' => false,
                    'error' => "Consulta denegada. La palabra clave '{$keyword}' no está permitida."
                ], 403);
            }
        }

        try {
            // Execute student's query
            $results = DB::connection('sandbox')->select($query);
            
            // Execute expected query
            $expectedResults = DB::connection('sandbox')->select($challenge->expected_query);

            // Compare result arrays. PDO returns objects, so we convert to arrays
            $resultsArray = json_decode(json_encode($results), true);
            $expectedArray = json_decode(json_encode($expectedResults), true);

            $matched = ($resultsArray == $expectedArray);

            if ($matched) {
                // Mark progress
                Progress::updateOrCreate(
                    [
                        'user_id' => $request->user()->id,
                        'challenge_id' => $challenge->id,
                    ],
                    ['completed' => true]
                );
            }

            return response()->json([
                'success' => true,
                'matched' => $matched,
                'results' => $resultsArray,
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }
}
