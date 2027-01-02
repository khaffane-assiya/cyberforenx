
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forensic Report - CyberForenX</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-7xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Forensic Investigation Report
            </h1>
            <p class="text-gray-500 mt-1">
                CyberForenX - Generated {{ now()->format('d/m/Y H:i') }}
            </p>
        </div>

        <button onclick="window.print()"
                class="bg-blue-600 text-white px-5 py-2 rounded">
            Print Report
        </button>
    </div>

    <!-- Incident Information -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">1. Incident Information</h2>

        <p><strong>Title:</strong> {{ $incident->title }}</p>
        <p><strong>Type:</strong> {{ $incident->incident_type }}</p>
        <p><strong>Severity:</strong> {{ ucfirst($incident->severity) }}</p>
        <p><strong>Status:</strong> {{ ucfirst($incident->status) }}</p>
        <p><strong>Description:</strong> {{ $incident->description ?? 'N/A' }}</p>
        <p><strong>Detected at:</strong> {{ $incident->detected_at?->format('d/m/Y H:i') ?? 'N/A' }}</p>
    </div>

    <!-- Evidence Summary -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">2. Evidence Summary</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-blue-50 p-4 rounded">
                <p>Evidence Files</p>
                <p class="text-2xl font-bold">{{ $summary['evidence_count'] }}</p>
            </div>

            <div class="bg-purple-50 p-4 rounded">
                <p>Versions</p>
                <p class="text-2xl font-bold">{{ $summary['version_count'] }}</p>
            </div>

            <div class="bg-red-50 p-4 rounded">
                <p>Critical Events</p>
                <p class="text-2xl font-bold">{{ $summary['critical'] }}</p>
            </div>

            <div class="bg-yellow-50 p-4 rounded">
                <p>Warnings</p>
                <p class="text-2xl font-bold">{{ $summary['warning'] }}</p>
            </div>
        </div>

        @forelse($evidences as $evidence)
            <div class="border rounded p-4 mb-4">
                <h3 class="font-bold">{{ $evidence->name }}</h3>
                <p>Type: {{ $evidence->type }}</p>
                <p>Description: {{ $evidence->description ?? 'N/A' }}</p>
                <p>Uploaded by: {{ $evidence->uploader?->name ?? 'Unknown' }}</p>

                <h4 class="font-semibold mt-3">Version History</h4>

                @forelse($evidence->versions as $version)
                    <div class="bg-gray-50 p-3 rounded mt-2">
                        <p>Version: {{ $version->version_number }}</p>
                        <p>Original name: {{ $version->original_name }}</p>
                        <p>Uploaded by: {{ $version->uploader?->name ?? 'Unknown' }}</p>
                        <p>File size: {{ number_format($version->file_size) }} bytes</p>
                        <p>SHA-256:</p>
                        <p class="text-xs break-all font-mono">{{ $version->sha256 }}</p>
                    </div>
                @empty
                    <p class="text-gray-500">No versions recorded.</p>
                @endforelse
            </div>
        @empty
            <p>No evidence found for this incident.</p>
        @endforelse
    </div>

    <!-- Log Analysis -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">3. Log Analysis</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
            <div class="bg-gray-100 p-4 rounded">
                <p>Total Events</p>
                <p class="text-2xl font-bold">{{ $summary['log_events'] }}</p>
            </div>

            <div class="bg-red-50 p-4 rounded">
                <p>Critical</p>
                <p class="text-2xl font-bold">{{ $summary['critical'] }}</p>
            </div>

            <div class="bg-yellow-50 p-4 rounded">
                <p>Warnings</p>
                <p class="text-2xl font-bold">{{ $summary['warning'] }}</p>
            </div>

            <div class="bg-green-50 p-4 rounded">
                <p>Info</p>
                <p class="text-2xl font-bold">{{ $summary['info'] }}</p>
            </div>
        </div>

        @forelse($logEvents as $event)
            <div class="border-l-4 border-yellow-500 bg-gray-50 p-3 mb-3">
                <p class="font-semibold">
                    {{ strtoupper($event['level']) }} -
                    {{ $event['evidence'] }} -
                    Line {{ $event['line_number'] }}
                </p>
                <p class="text-sm break-words">{{ $event['content'] }}</p>
            </div>
        @empty
            <p class="text-gray-500">No log events available.</p>
        @endforelse
    </div>

    <!-- Intelligent Analysis -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-bold mb-4">4. Intelligent Analysis</h2>

        <div class="grid grid-cols-2 gap-4 mb-5">
            <div class="bg-red-50 p-4 rounded">
                <p>High Risk Findings</p>
                <p class="text-2xl font-bold">{{ $summary['high_risk'] }}</p>
            </div>

            <div class="bg-yellow-50 p-4 rounded">
                <p>Medium Risk Findings</p>
                <p class="text-2xl font-bold">{{ $summary['medium_risk'] }}</p>
            </div>
        </div>

        @forelse($suspiciousEvents as $event)
            <div class="border rounded p-3 mb-3">
                <p class="font-bold">
                    {{ strtoupper($event['level']) }} -
                    {{ $event['evidence'] }} -
                    Line {{ $event['line_number'] }}
                </p>
                <p class="text-sm">{{ $event['content'] }}</p>
                <p class="text-sm text-gray-600">{{ $event['reason'] }}</p>
            </div>
        @empty
            <p class="text-gray-500">No suspicious events detected.</p>
        @endforelse

        <p class="text-sm text-gray-500 mt-4">
            Note: Intelligent analysis uses rule-based keyword detection.
            Findings require human verification and are not definitive proof.
        </p>
    </div>

    <div class="text-sm text-gray-500 text-center mt-8">
        End of Forensic Report - CyberForenX
    </div>

</div>

<style>
@media print {
    button { display: none; }
    body { background: white; }
    .shadow { box-shadow: none; }
}
</style>

</body>
</html>
