
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forensic Reports - CyberForenX</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <div class="max-w-6xl mx-auto p-6">

        <h1 class="text-3xl font-bold text-gray-800 mb-2">
            Forensic Reports
        </h1>

        <p class="text-gray-600 mb-8">
            Generate forensic reports for your security incidents.
        </p>

        <div class="bg-white rounded-lg shadow p-6">

            <h2 class="text-xl font-semibold mb-4">
                Select an Incident
            </h2>

            @forelse($incidents as $incident)

                <div class="border rounded-lg p-4 mb-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div>
                        <h3 class="font-bold text-lg text-gray-800">
                            {{ $incident->title }}
                        </h3>

                        <p class="text-sm text-gray-600 mt-1">
                            Type: {{ $incident->type }}
                        </p>

                        <p class="text-sm text-gray-600">
                            Severity: {{ ucfirst($incident->severity) }}
                        </p>

                        <p class="text-sm text-gray-600">
                            Status: {{ ucfirst($incident->status) }}
                        </p>
                    </div>

                    <a href="{{ route('forensic-reports.show', $incident) }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded text-center">
                        Generate Report
                    </a>

                </div>

            @empty

                <p class="text-gray-500">
                    No incidents available to generate reports.
                </p>

            @endforelse

        </div>

    </div>

</body>
</html>
