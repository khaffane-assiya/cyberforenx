<?php

namespace App\Http\Controllers;

use App\Models\Evidence;
use App\Models\EvidenceVersion;
use App\Models\EvidenceAuditLog;
use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EvidenceController extends Controller
{
    /**
     * Record an action in the evidence audit trail.
     */
    private function recordAudit(
        Evidence $evidence,
        string $action,
        ?string $details = null
    ): void {
        EvidenceAuditLog::create([
            'evidence_id' => $evidence->id,
            'user_id' => auth()->id(),
            'action' => $action,
            'details' => $details,
            'ip_address' => request()->ip(),
        ]);
    }

    public function index()
    {
        $evidences = Evidence::whereHas('incident', function ($query) {
            $query->where('user_id', auth()->id());
        })
            ->with(['incident', 'uploader', 'versions'])
            ->latest()
            ->get();

        return view('evidences.index', compact('evidences'));
    }

    public function create()
    {
        $incidents = Incident::where('user_id', auth()->id())->get();

        return view('evidences.create', compact('incidents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'incident_id' => [
                'required',
                Rule::exists('incidents', 'id')
                    ->where('user_id', auth()->id()),
            ],
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'description' => 'nullable|string',
            'file' => 'required|file|max:10240|mimes:pdf,txt,log,csv,json,jpg,jpeg,png',
        ]);

        $file = $request->file('file');
        $path = $file->store('evidences', 'local');

        try {
            DB::transaction(function () use ($validated, $file, $path) {
                $evidence = Evidence::create([
                    'incident_id' => $validated['incident_id'],
                    'name' => $validated['name'],
                    'type' => $validated['type'],
                    'description' => $validated['description'] ?? null,
                    'file_path' => $path,
                    'uploaded_by' => auth()->id(),
                ]);

                $this->createVersion(
                    $evidence,
                    $path,
                    $file->getClientOriginalName(),
                    $file->getMimeType(),
                    $file->getSize(),
                    1
                );

                $this->recordAudit(
                    $evidence,
                    'evidence_uploaded',
                    'First evidence version uploaded and recorded.'
                );
            });
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        return redirect()
            ->route('evidences.index')
            ->with('success', 'Evidence uploaded and its first version recorded successfully.');
    }

    public function show(Evidence $evidence)
    {
        $this->authorizeEvidence($evidence);

        $evidence->load([
            'incident',
            'uploader',
            'versions.uploader'
        ]);

        return view('evidences.show', compact('evidence'));
    }

    public function edit(Evidence $evidence)
    {
        $this->authorizeEvidence($evidence);

        $incidents = Incident::where('user_id', auth()->id())->get();

        return view('evidences.edit', compact('evidence', 'incidents'));
    }

    public function update(Request $request, Evidence $evidence)
    {
        $this->authorizeEvidence($evidence);

        $validated = $request->validate([
            'incident_id' => [
                'required',
                Rule::exists('incidents', 'id')
                    ->where('user_id', auth()->id()),
            ],
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'description' => 'nullable|string',
            'file' => 'nullable|file|max:10240|mimes:pdf,txt,log,csv,json,jpg,jpeg,png',
        ]);

        // Keep the original investigation context unchanged.
        if ((int) $validated['incident_id'] !== (int) $evidence->incident_id) {
            return back()
                ->withErrors([
                    'incident_id' => 'An evidence file cannot be reassigned to another incident.'
                ])
                ->withInput();
        }

        $newPath = null;

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                $evidence,
                &$newPath
            ) {
                $this->registerExistingVersion($evidence);

                $changes = [];

                if ($request->hasFile('file')) {
                    $file = $request->file('file');
                    $newPath = $file->store('evidences', 'local');

                    $nextVersion = (
                        EvidenceVersion::where('evidence_id', $evidence->id)
                            ->max('version_number') ?? 0
                    ) + 1;

                    $this->createVersion(
                        $evidence,
                        $newPath,
                        $file->getClientOriginalName(),
                        $file->getMimeType(),
                        $file->getSize(),
                        $nextVersion
                    );

                    $evidence->file_path = $newPath;

                    $changes[] = 'New file version: ' . $nextVersion;
                }

                $evidence->name = $validated['name'];
                $evidence->type = $validated['type'];
                $evidence->description = $validated['description'] ?? null;

                $evidence->save();

                $this->recordAudit(
                    $evidence,
                    $newPath ? 'evidence_version_uploaded' : 'evidence_updated',
                    $changes
                        ? implode('; ', $changes)
                        : 'Evidence metadata updated.'
                );
            });
        } catch (\Throwable $exception) {
            if ($newPath !== null) {
                Storage::disk('local')->delete($newPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('evidences.index')
            ->with('success', 'Evidence updated and file versions preserved successfully.');
    }

    /**
     * Verify the SHA-256 integrity of an evidence version.
     */
    public function verifyVersion(Evidence $evidence, EvidenceVersion $version)
    {
        $this->authorizeEvidence($evidence);

        abort_unless($version->evidence_id === $evidence->id, 404);

        $disk = Storage::disk('local');

        if (!$disk->exists($version->file_path)) {
            $status = 'missing';
            $message = 'The stored evidence file is missing.';
        } else {
            $fullPath = $disk->path($version->file_path);
            $currentHash = hash_file('sha256', $fullPath);

            if ($currentHash === false) {
                $status = 'error';
                $message = 'Could not calculate the file hash.';
            } elseif (hash_equals($version->sha256, $currentHash)) {
                $status = 'valid';
                $message = 'Integrity verified: the file matches its recorded SHA-256 hash.';
            } else {
                $status = 'mismatch';
                $message = 'Integrity warning: the file does not match its recorded SHA-256 hash.';
            }
        }

        $this->recordAudit(
            $evidence,
            'integrity_verification',
            'Version ' . $version->version_number . ': ' . $status
        );

        return redirect()
            ->route('evidences.show', $evidence)
            ->with('verification', [
                'version' => $version->version_number,
                'status' => $status,
                'message' => $message,
            ]);
    }

    private function createVersion(
        Evidence $evidence,
        string $path,
        string $originalName,
        ?string $mimeType,
        int $fileSize,
        int $versionNumber
    ): void {
        $fullPath = Storage::disk('local')->path($path);
        $hash = hash_file('sha256', $fullPath);

        if ($hash === false) {
            throw new \RuntimeException('Unable to calculate the evidence SHA-256 hash.');
        }

        EvidenceVersion::create([
            'evidence_id' => $evidence->id,
            'version_number' => $versionNumber,
            'original_name' => $originalName,
            'file_path' => $path,
            'mime_type' => $mimeType,
            'file_size' => $fileSize,
            'sha256' => $hash,
            'uploaded_by' => auth()->id(),
        ]);
    }

    private function registerExistingVersion(Evidence $evidence): void
    {
        $hasVersions = EvidenceVersion::where('evidence_id', $evidence->id)
            ->exists();

        if ($hasVersions) {
            return;
        }

        $disk = Storage::disk('local');

        if (!$disk->exists($evidence->file_path)) {
            return;
        }

        $fullPath = $disk->path($evidence->file_path);
        $hash = hash_file('sha256', $fullPath);

        if ($hash === false) {
            throw new \RuntimeException('Unable to calculate the existing evidence SHA-256 hash.');
        }

        EvidenceVersion::create([
            'evidence_id' => $evidence->id,
            'version_number' => 1,
            'original_name' => basename($evidence->file_path),
            'file_path' => $evidence->file_path,
            'mime_type' => $disk->mimeType($evidence->file_path),
            'file_size' => $disk->size($evidence->file_path),
            'sha256' => $hash,
            'uploaded_by' => $evidence->uploaded_by,
        ]);
    }

    public function destroy(Evidence $evidence)
    {
        $this->authorizeEvidence($evidence);

        $this->recordAudit(
            $evidence,
            'deletion_attempt_blocked',
            'Permanent deletion was blocked to preserve forensic evidence.'
        );

        return redirect()
            ->route('evidences.index')
            ->with('error', 'Evidence cannot be permanently deleted because forensic files and their history must be preserved.');
    }

    private function authorizeEvidence(Evidence $evidence): void
    {
        abort_unless(
            $evidence->incident()
                ->where('user_id', auth()->id())
                ->exists(),
            403
        );
    }
}
