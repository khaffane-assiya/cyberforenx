<?php
namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Evidence;
use Illuminate\Support\Facades\Storage;

class ForensicReportController extends Controller
{
    public function index()
    {
        $incidents = Incident::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('forensic-reports.index', compact('incidents'));
    }

    public function show(Incident $incident)
    {
        abort_unless($incident->user_id === auth()->id(), 403);

        $evidences = Evidence::where('incident_id', $incident->id)
            ->with(['versions.uploader', 'uploader'])
            ->latest()
            ->get();

        $summary = [
            'evidence_count' => $evidences->count(),
            'version_count' => $evidences->sum(
                fn ($evidence) => $evidence->versions->count()
            ),
            'log_events' => 0,
            'critical' => 0,
            'warning' => 0,
            'info' => 0,
            'high_risk' => 0,
            'medium_risk' => 0,
        ];

        $logEvents = [];
        $suspiciousEvents = [];

        foreach ($evidences->where('type', 'log') as $evidence) {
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

                $level = $this->detectLevel($line);

                $summary['log_events']++;
                $summary[$level]++;

                if ($level !== 'info') {
                    $logEvents[] = [
                        'evidence' => $evidence->name,
                        'line_number' => $index + 1,
                        'content' => $line,
                        'level' => $level,
                    ];
                }

                $risk = $this->assessRisk($line);

                if ($risk['level'] === 'high') {
                    $summary['high_risk']++;
                } elseif ($risk['level'] === 'medium') {
                    $summary['medium_risk']++;
                }

                if ($risk['level'] === 'critical' ||
                    $risk['level'] === 'high' ||
                    $risk['level'] === 'medium') {
                    $suspiciousEvents[] = [
                        'evidence' => $evidence->name,
                        'line_number' => $index + 1,
                        'content' => $line,
                        'level' => $risk['level'],
                        'reason' => $risk['reason'],
                    ];
                }
            }
        }

        return view('forensic-reports.show', compact(
            'incident',
            'evidences',
            'summary',
            'logEvents',
            'suspiciousEvents'
        ));
    }

    private function detectLevel(string $line): string
    {
        if (preg_match('/\b(critical|fatal|emergency|alert)\b/i', $line)) {
            return 'critical';
        }

        if (preg_match('/\b(warning|warn|error|failed|failure|denied|unauthorized|suspicious)\b/i', $line)) {
            return 'warning';
        }

        return 'info';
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
