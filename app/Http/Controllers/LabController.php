<?php

namespace App\Http\Controllers;

use App\Enums\AppNotifications;
use App\Enums\Department as EnumsDepartment;
use App\Enums\Status;
use App\Models\Admission;
use App\Models\AncVisit;
use App\Models\AntenatalProfile;
use App\Models\DocumentationTest;
use App\Models\GeneralVisit;
use App\Models\Patient;
use App\Models\Visit;
use Dompdf\Dompdf;
use Illuminate\Http\Request;

class LabController extends Controller
{
    public static $ancBookingTests = ['URINALYSIS', 'PCV', 'GENOTYPE', 'HIV STATUS', 'BLOOD GROUP', 'VDRL', 'RHESUS', 'Hepatitis'];

    /* public static $ancFollowupTests = ['URINALYSIS', 'PCV']; */
    public static $ancFollowupTests = ['URINALYSIS'];

    private function processTests(Request $request, $data, GeneralVisit|AncVisit $visit)
    {
        foreach ($visit->tests as $i => $test) {
            if (isset($data['result'][$i])) {
                $results = [];
                $resultData = $data['result'][$i] ?? [];
                $descriptionData = $data['description'][$i] ?? [];
                $unitData = $data['unit'][$i] ?? [];
                $referenceRangeData = $data['reference_range'][$i] ?? [];

                foreach ($resultData as $j => $result) {
                    $results[] = [
                        'result' => $result,
                        'description' => $descriptionData[$j],
                        'unit' => $unitData[$j],
                        'reference_range' => $referenceRangeData[$j],
                    ];
                }

                if (isset($data['completed'][$i])) {
                    $test->status = Status::completed->value;
                }

                $test->results = $results;
                $test->tested_by = $request->user()->id;
                $test->save();
            }
        }
    }

    public function viewPatientTests(Request $request, Patient $patient)
    {
        $this->authorize('view', $patient);
        $tests = DocumentationTest::accessibleBy($request->user())->where('patient_id', $patient->id)
            ->where('status', '!=', Status::cancelled->value)
            ->latest()->get();

        return view('lab.take-tests', compact('tests', 'patient'));
    }

    public function history(Request $request)
    {
        return view('lab.history');
    }

    public function getHistory(Request $request)
    {
        $this->authorize('viewAny', DocumentationTest::class);

        $Q = DocumentationTest::accessibleBy($request->user())
            ->selectRaw('testable_type, testable_id, patient_id, MAX(created_at) created_at')
            ->groupBy('testable_type', 'testable_id', 'patient_id', 'created_at')
            ->where(function ($q) {
                $q->where('status', Status::completed->value)->orWhere(function ($query) {
                    $query->whereNotNull('results');
                });
            })->with(['patient', 'testable.visit'])->latest();

        return $this->dataTable($request, $Q, [
            function (&$query, $search) {
                $query->whereHas('patient', function ($q) use ($search) {
                    $q->where('name', 'ilike', "{$search}%");
                });
            },
        ]);
    }

    public function getAncVisits(Request $request)
    {
        $this->authorize('viewAny', AntenatalProfile::class);
        $query = AntenatalProfile::accessibleBy($request->user())->with(['patient'])->whereHas('tests', function ($query) {
            $query->where('status', '=', Status::pending->value);
        })->latest();

        return $this->dataTable($request, $query);
    }

    public function ancBooking(Request $request, AntenatalProfile $profile)
    {
        $this->authorize('view', $profile);
        if ($request->method() !== 'POST') {
            $tests = AncVisit::testsList;

            return view('lab.anc-booking', compact('profile', 'tests'));
        }

        $request->validate([
            'tests' => 'required|array',
            'tests.*' => 'nullable|string',
            'completed' => 'nullable|in:1,on,true,yes',
        ]);

        $profile->tests = array_merge($profile->tests ?? [], $request->tests);
        if ($request->completed) {
            $profile->awaiting_lab = false;
        }
        $profile->save();

        return redirect()->route('lab.antenatals')->with('success', 'Tests booked successfully');
    }

    public function testReport(Request $request, Patient $patient)
    {
        $this->authorize('view', $patient);
        $tests = DocumentationTest::accessibleBy($request->user())
            ->with(['testable'])
            ->groupBy(['testable_type', 'testable_id', 'patient_id'])
            ->where('patient_id', $patient->id)
            ->selectRaw("patient_id, testable_type, testable_id,
                    MAX(created_at) created_at, MAX(updated_at) updated_at,
STRING_AGG(name, ', ') as tests_requested")
            ->latest()
            ->get();

        /* dd($tests); */

        return view('lab.testReport', compact('tests', 'patient'));
    }

    public function store(Request $request, Visit $visit)
    {
        $this->authorize('create', DocumentationTest::class);
        $request->validate([
            'test' => 'required|string',
        ]);

        $visit->visit->tests()->create([
            'name' => $request->test,
            'patient_id' => $visit->patient_id,
            'user_id' => $request->user()->id,
        ]);

        notifyDepartment(EnumsDepartment::LAB->value, [
            'title' => 'New Lab Test Requested',
            'message' => "New test requested for {$visit->patient->name}",
        ], [
            'mode' => AppNotifications::$BOTH,
        ]);

        return response()->json([
            'ok' => true,
        ]);
    }

    public function admissions()
    {
        $this->authorize('viewAny', Admission::class);

        return view('lab.admissions');
    }

    public function getAdmissions(Request $request)
    {
        $this->authorize('viewAny', Admission::class);
        $adm = Admission::accessibleBy($request->user())->with(['ward'])->latest();

        return $this->dataTable($request, $adm, [
            function ($query, $search) {
                $query->whereHas('patient', fn ($q) => $q->where('name', 'ilike', "%$search%"));
            },
        ]);
    }

    public function saveTest(Request $request, DocumentationTest $test)
    {
        $this->authorize('update', $test);
        $request->validate([
            'results' => 'nullable|array',
            'results.*' => 'array',
            'results.*.description' => 'string',
            'results.*.result' => 'string|nullable',
            'results.*.unit' => 'string|nullable',
            'results.*.reference_range' => 'string|nullable',
            'status' => 'integer|nullable',
        ]);

        $test->results = $request->input('results');
        $test->status = $request->input('status'); // == true ? Status::completed->value : Status::pending->value;
        $test->tested_by = auth()->user()->id;

        $test->save();

        return response()->json(['test' => $test]);
    }

    public function viewTests(Request $request, Visit $visit)
    {
        $this->authorize('view', $visit);

        return view('lab.tests', compact('visit'));
    }

    public function getTests(Request $request)
    {
        $this->authorize('viewAny', DocumentationTest::class);

        // $query = Visit::accessibleBy($request->user())->with(['patient.category', 'visit'])->where(function ($q) {
        //     $q->has('tests')->orWhereHas('visit', function ($query) {
        //         $query->has('tests');
        //     })->orWhereHas('admission', function ($q) {
        //         $q->has('tests');
        //     });
        // })->latest();

        $query = Visit::accessibleBy($request->user())->with(['patient.category', 'visit'])->latest();

        return $this->dataTable($request, $query, [
            function ($query, $search) {
                $query->whereHas('patient', function ($query) use ($search) {
                    $query->where('name', 'ilike', "%$search%")
                        ->orWhere('card_number', 'ilike', "$search%")
                        ->orWhere('phone', 'ilike', "$search%");
                });
            },
        ]);
    }

    public function testResults(Request $request, Visit $visit)
    {
        $html = view('exports.test-results', compact('visit'));

        // $dompdf = new Dompdf();
        // $dompdf->loadHtml($html);
        // $dompdf->setPaper('A4');

        // $dompdf->render();

        // return $dompdf->stream("document.pdf", ['Attachment' => false]);
        return $html;
    }

    public function viewAdmissionTests(Request $request, Admission $admission)
    {
        // dd($admission);
        return view('lab.admissions.tests', compact('admission'));
    }

    public function getTestReport(Request $request, Patient $patient, string $type, int $id)
    {
        $type = "App\\Models\\$type";
        if (class_exists($type) == false) {
            return abort(404);
        }

        $ent = $type::findOrFail($id);
        /* $tests = $ent->tests->toArray(); */
        /* dd($tests); */

        return view('exports.test-results', ['visit' => $ent]);
    }
}
