<?php
namespace App\Http\Controllers;

use App\Models\Evidence;
use Illuminate\Support\Facades\Storage;

class IntelligentAnalysisController extends Controller
{
    public function index()
    {
        $evidences = Evidence::where('type', 'log')
            ->whereHas('incident', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->with('incident')
            ->latest()
            ->get();

        $results = [];
        $summary = [
            'total' => 0,
            'critical' => 0,
            'high' => 0,
            'medium' => 0,
            'low' => 0,
        ];

        foreach ($evidences as $evidence) {
            $disk = Storage::disk('local');

            if (!$disk->exists($evidence->file_path)) {
                continue;
            }

            if ($disk->size($evidence->file_path) > 10 * 1024 * 1024) {
                continue;
            }

            $content = $disk->get($evidence->file_path);
            $lines = preg_split('/\r\n|\r|\n/', $content);

            foreach ($lines as $index => $line) {
                if (trim($line) === '') {
                    continue;
                }

                $risk = $this->assessRisk($line);

                $summary['total']++;
                $summary[$risk['level']]++;

                if ($risk['level'] !== 'low') {
                    $results[] = [
                        'evidence' => $evidence->name,
                        'incident' => $evidence->incident->title,
                        'line_number' => $index + 1,
                        'content' => $line,
                        'level' => $risk['level'],
                        'reason' => $risk['reason'],
                    ];
                }
            }
        }

        return view('intelligent-analysis.index', compact(
            'evidences',
            'results',
            'summary'
        ));
    }

    private function assessRisk(string $line): array
    {
        if (preg_match('/critical|unauthorized access|data breach/i', $line)) {
            return [
                'level' => 'critical',
                'reason' => 'Critical security event detected.',
            ];
        }

        if (preg_match('/failed login|multiple failed|suspicious activity|unauthorized|denied/i', $line)) {
            return [
                'level' => 'high',
                'reason' => 'Suspicious access activity detected.',
            ];
        }

        if (preg_match('/warning|error|failure|timeout/i', $line)) {
            return [
                'level' => 'medium',
                'reason' => 'Potential system issue detected.',
            ];
        }

        return [
            'level' => 'low',
            'reason' => 'No suspicious keyword detected.',
        ];
    }
}
