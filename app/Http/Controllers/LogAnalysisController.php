<?php
namespace App\Http\Controllers;

use App\Models\Evidence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LogAnalysisController extends Controller
{
    public function index(Request $request)
    {
        // Get only log evidence belonging to the authenticated user
        $evidences = Evidence::where('type', 'log')
            ->whereHas('incident', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->with('incident')
            ->latest()
            ->get();

        $selectedEvidence = null;
        $logs = [];
        $summary = [
            'total' => 0,
            'critical' => 0,
            'warning' => 0,
            'info' => 0,
        ];

        $search = $request->query('search', '');

        // Select a log file
        if ($request->filled('evidence_id')) {
            $selectedEvidence = $evidences->firstWhere(
                'id',
                (int) $request->query('evidence_id')
            );
        } else {
            $selectedEvidence = $evidences->first();
        }

        if ($selectedEvidence) {
            $disk = Storage::disk('local');

            if ($disk->exists($selectedEvidence->file_path)) {
                // Protect the application from reading oversized log files
                if ($disk->size($selectedEvidence->file_path) > 10 * 1024 * 1024) {
                    abort(413, 'The selected log file is too large to analyze.');
                }

                $content = $disk->get($selectedEvidence->file_path);
                $lines = preg_split('/\r\n|\r|\n/', $content);

                foreach ($lines as $index => $line) {
                    if (trim($line) === '') {
                        continue;
                    }

                    $level = $this->detectLevel($line);

                    $summary['total']++;
                    $summary[$level]++;

                    if (
                        $search !== '' &&
                        !str_contains(
                            strtolower($line),
                            strtolower($search)
                        )
                    ) {
                        continue;
                    }

                    $logs[] = [
                        'line_number' => $index + 1,
                        'content' => $line,
                        'level' => $level,
                    ];
                }
            }
        }

        return view('log-analysis.index', compact(
            'evidences',
            'selectedEvidence',
            'logs',
            'summary',
            'search'
        ));
    }

    /**
     * Classify a log line using common event keywords.
     */
    private function detectLevel(string $line): string
    {
        if (preg_match(
            '/\b(critical|fatal|emergency|alert)\b/i',
            $line
        )) {
            return 'critical';
        }

        if (preg_match(
            '/\b(warning|warn|error|failed|failure|denied|unauthorized|suspicious)\b/i',
            $line
        )) {
            return 'warning';
        }

        return 'info';
    }
}
