<?php

namespace App\Http\Controllers;

use App\Models\AttestationTemplate;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class AttestationTemplateController extends Controller
{
    public function index()
    {
        $templates = AttestationTemplate::with('department', 'uploadedBy')
            ->orderBy('year', 'desc')
            ->orderBy('department_id')
            ->paginate(15);

        return view('admin.attestation-templates.index', ['templates' => $templates]);
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        $currentYear = date('Y');

        return view('admin.attestation-templates.create', [
            'departments' => $departments,
            'currentYear' => $currentYear,
        ]);
    }

    public function show(AttestationTemplate $attestation_template)
    {
        return view('admin.attestation-templates.show', [
            'template' => $attestation_template,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'year' => [
                'required',
                'integer',
                'min:2020',
                'max:2100',
                Rule::unique('attestation_templates')
                    ->where(fn ($query) => $query->where('department_id', $request->input('department_id'))),
            ],
            'hazards_risks' => ['required', 'json'],
            'attestation_statement' => ['required', 'string'],
            'hazards_file' => ['nullable', 'file', 'mimes:csv,txt,xls,xlsx,pdf,doc,docx', 'max:10240'],
        ], [
            'year.unique' => 'A template for this department and year already exists.',
        ]);

        // If a file was uploaded, store it and try to parse CSV
        if ($request->hasFile('hazards_file')) {
            $file = $request->file('hazards_file');

            // Ensure the file is valid and has content
            if ($file->isValid() && $file->getSize() > 0) {
                $extension = strtolower($file->getClientOriginalExtension());

                // Generate a unique filename
                $filename = uniqid().'_'.time().'.'.$extension;
                $destinationPath = storage_path('app/public/hazards-files');

                // Ensure the directory exists
                if (! file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }

                // Parse CSV before moving (since moving will delete the temp file)
                $parsedHazards = [];
                if (in_array($extension, ['csv', 'txt'])) {
                    $parsedHazards = $this->parseCsvFile($file);
                }

                // Move the file to storage
                $file->move($destinationPath, $filename);
                $validated['hazards_file_path'] = 'hazards-files/'.$filename;

                // Apply parsed hazards if any
                if (! empty($parsedHazards)) {
                    $validated['hazards_risks'] = $parsedHazards;
                }
            }
        }

        // Remove hazards_file from validated data as it's the uploaded file object
        unset($validated['hazards_file']);

        // Decode hazards_risks JSON string to array (model cast will re-encode it)
        if (is_string($validated['hazards_risks'])) {
            $validated['hazards_risks'] = json_decode($validated['hazards_risks'], true);
        }

        $validated['uploaded_by'] = auth()->id();

        AttestationTemplate::create($validated);

        return redirect()
            ->route('admin.attestation-templates.index')
            ->with('success', 'Attestation template created successfully!');
    }

    public function edit(AttestationTemplate $attestation_template)
    {
        $departments = Department::orderBy('name')->get();

        return view('admin.attestation-templates.edit', [
            'template' => $attestation_template,
            'departments' => $departments,
        ]);
    }

    public function update(Request $request, AttestationTemplate $attestation_template)
    {
        $validated = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'year' => [
                'required',
                'integer',
                'min:2020',
                'max:2100',
                Rule::unique('attestation_templates')
                    ->ignore($attestation_template->id)
                    ->where(fn ($query) => $query->where('department_id', $request->input('department_id'))),
            ],
            'hazards_risks' => ['required', 'json'],
            'attestation_statement' => ['required', 'string'],
            'hazards_file' => ['nullable', 'file', 'mimes:csv,txt,xls,xlsx,pdf,doc,docx', 'max:10240'],
        ], [
            'year.unique' => 'A template for this department and year already exists.',
        ]);

        // If a new file was uploaded, store it and try to parse CSV
        if ($request->hasFile('hazards_file')) {
            $file = $request->file('hazards_file');

            // Ensure the file is valid and has content
            if ($file->isValid() && $file->getSize() > 0) {
                $extension = strtolower($file->getClientOriginalExtension());

                // Generate a unique filename
                $filename = uniqid().'_'.time().'.'.$extension;
                $destinationPath = storage_path('app/public/hazards-files');

                // Ensure the directory exists
                if (! file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }

                // Parse CSV before moving (since moving will delete the temp file)
                $parsedHazards = [];
                if (in_array($extension, ['csv', 'txt'])) {
                    $parsedHazards = $this->parseCsvFile($file);
                }

                // Move the file to storage
                $file->move($destinationPath, $filename);
                $validated['hazards_file_path'] = 'hazards-files/'.$filename;

                // Apply parsed hazards if any
                if (! empty($parsedHazards)) {
                    $validated['hazards_risks'] = $parsedHazards;
                }
            }
        }

        // Remove hazards_file from validated data as it's the uploaded file object
        unset($validated['hazards_file']);

        // Decode hazards_risks JSON string to array (model cast will re-encode it)
        if (is_string($validated['hazards_risks'])) {
            $validated['hazards_risks'] = json_decode($validated['hazards_risks'], true);
        }

        $attestation_template->update($validated);

        return redirect()
            ->route('admin.attestation-templates.index')
            ->with('success', 'Attestation template updated successfully!');
    }

    public function destroy(AttestationTemplate $attestation_template)
    {
        $attestation_template->delete();

        return redirect()
            ->route('admin.attestation-templates.index')
            ->with('success', 'Attestation template deleted successfully!');
    }

    /**
     * Parse a CSV/TSV file and extract hazards data.
     */
    private function parseCsvFile($file): array
    {
        $hazards = [];

        try {
            $content = file_get_contents($file->getRealPath());
            if ($content === false) {
                return [];
            }

            // Detect delimiter: tab or comma
            $firstLine = strtok($content, "\n");
            $delimiter = (substr_count($firstLine, "\t") >= 3) ? "\t" : ',';

            $handle = fopen($file->getRealPath(), 'r');
            if ($handle === false) {
                return [];
            }

            $headerSkipped = false;
            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                // Skip header row
                if (! $headerSkipped) {
                    $firstCol = strtolower(trim($row[0] ?? ''));
                    if (str_contains($firstCol, 'nature') || str_contains($firstCol, 'hazard') ||
                        $firstCol === 's/n' || $firstCol === '#' || $firstCol === 'no') {
                        $headerSkipped = true;

                        continue;
                    }
                    $headerSkipped = true;
                }

                // Only add rows that have actual content
                $nature = trim($row[0] ?? '');
                if (empty($nature)) {
                    continue;
                }

                $hazards[] = [
                    'nature' => $nature,
                    'source' => trim($row[1] ?? ''),
                    'risk_level' => $this->parseRiskLevel($row[2] ?? ''),
                    'control' => trim($row[3] ?? ''),
                ];
            }
            fclose($handle);
        } catch (\Exception $e) {
            Log::warning('Failed to parse CSV file: '.$e->getMessage());
        }

        return $hazards;
    }

    /**
     * Parse risk level from text.
     */
    private function parseRiskLevel(string $text): string
    {
        $lower = strtolower(trim($text));
        if (str_contains($lower, 'high') || $lower === 'h') {
            return 'High';
        }
        if (str_contains($lower, 'medium') || $lower === 'm' || str_contains($lower, 'med')) {
            return 'Medium';
        }
        if (str_contains($lower, 'low') || $lower === 'l') {
            return 'Low';
        }

        return '';
    }
}
