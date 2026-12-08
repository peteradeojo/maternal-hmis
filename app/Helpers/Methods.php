<?php

use App\Enums\AncCategory;
use App\Enums\Roles;
use App\Models\User;
use App\Services\Comms;

const T1 = 0.3;

if (! defined('DAMA_SIGNATURES_DIR')) {
    define('DAMA_SIGNATURES_DIR', 'app/public/dama_signatures/');
}

function getRouteMap()
{
    $routeMap = [
        [
            'role' => 'doctor',
            'label' => ['Consulting', 'fa-stethoscope'],
            'routes' => [
                'Waiting Patients' => [route('doctor.waiting-patients'), 'fa-person', null],
                'History' => [route('doctor.history'), 'fa-clock', null],
                'Wards' => [route('doctor.admissions'), 'fa-bed', null],
                'Antenatal Appointments' => [route('doctor.anc-bookings'), 'fa-book', null],
            ],
        ],
        [
            'role' => ['nurse', Roles::RegisteredNurse->value],
            'label' => ['Nursing', 'fa-user-nurse'],
            'routes' => [
                'Vitals' => [route('nurses.vitals'), 'fa-thermometer', null],
                'Admissions' => [route('nurses.admissions.get'), 'fa-bed', null],
                'Antenatal Bookings' => [route('nurses.anc-bookings'), 'fa-female', null],
            ],
        ],
        [
            'role' => 'record',
            'label' => ['Records', 'fa-folder-open'],
            'routes' => [
                'Patients' => [route('records.patients'), 'fa-person', null],
                'History' => [route('records.history'), 'fa-check', null],
                'Admissions' => [route('records.admissions'), 'fa-bed', null],
                'Appointments' => [route('records.appointments'), 'fa-clock', null],
            ],
        ],
        [
            'role' => 'admin',
            'label' => ['Administration', 'fa-user-tie'],
            'routes' => [
                'Staff' => [route('it.staff'), 'fa-people', null],
                'History' => [route('doctor.history'), 'fa-clock', null],
                'Wards' => [route('it.wards'), 'fa-bed', null],
                'Products' => [route('it.products'), 'fa-item', null],
                'CRM' => [route('it.crm-index'), 'fa-list', null],
                'IAM' => [route('iam.index'), 'fa-shield-halved', null],
            ],
        ],
        [
            'role' => 'lab',
            'label' => ['Laboratory', 'fa-flask'],
            'routes' => [
                'History' => [route('lab.history'), 'fa-clock', null],
                'Admissions' => [route('lab.admissions'), 'fa-bed', null],
                'Antenatal Registration' => [route('lab.antenatals'), 'fa-heart', null],
            ],
        ],
        [
            'role' => 'radiology',
            'label' => ['Radiology', 'fa-x-ray'],
            'routes' => [
                'Scans' => [route('rad.scans'), 'fa-x-ray', null],
                'History' => [route('rad.history'), 'fa-clock', null],
            ],
        ],
        [
            'role' => 'pharmacy',
            'label' => ['Pharmacy', 'fa-pills'],
            'routes' => [
                'Prescriptions' => [route('phm.prescriptions'), 'fa-prescription', null],
                'Inventory' => [route('phm.inventory.index'), 'fa-warehouse', null],
                'Wards' => [route('phm.admissions'), 'fa-bed', null],
                'Reports' => [route('phm.reports.index'), 'fa-book', null],
            ],
        ],
        [
            'role' => ['record', 'billing'],
            'label' => ['Billing & NHI', 'fa-file-invoice-dollar'],
            'routes' => [
                'Billing' => [route('billing.index'), 'fa-money-bill-wave', null],
                'Patients' => [route('nhi.index'), 'fa-person', null],
                'Encounters' => [route('nhi.encounters'), 'fa-walk', null],
                // 'HMOs' => [route('nhi.orgs.index'), 'fa-walk', null],
            ],
        ],
        [
            'role' => ['insurance', 'record'],
            'label' => ['Insurance Management', 'fa-file-invoice-dollar'],
            'routes' => [
                'Encounters' => [route('nhi.encounters'), 'fa-walk', null],
                'HMOs' => [route('nhi.orgs.index'), 'fa-walk', null],
            ],
        ],
        [
            'role' => 'media',
            'label' => ['Media/CRM', 'fa-photo-video'],
            'routes' => [
                'CRM' => [route('it.crm-index'), 'fa-list', null],
            ],
        ],
        [
            'role' => 'support',
            'label' => ['Support', 'fa-headset'],
            'routes' => [
                'Staff' => [route('it.staff'), 'fa-person'],
                'Wards' => [route('it.wards'), 'fa-bed'],
                'Products' => [route('it.products'), 'fa-item'],
            ],
        ],
        [
            'role' => Roles::Finance->value,
            'label' => ['Finance', 'fa-file-invoice'],
            'routes' => [
                'Payment Reports' => [route('finance'), 'fa-money'],
            ],
        ],
        [
            'role' => array_map(fn ($r) => $r, Roles::cases()),
            'label' => ['Reports', ''],
            'routes' => [
                'Diagnosis Reports' => [route('reports.diagnoses')],
                'Insurance Reports' => [route('reports.insurance')],
            ],
        ],
    ];

    return $routeMap;
}

function authorizedRoutes()
{
    $routeMap = getRouteMap();

    $user = auth()->user();
    $routes = [];

    foreach ($routeMap as $map) {
        $roles = [];
        if (is_string($map['role'])) {
            $roles[] = $map['role'];
        } else {
            array_push($roles, ...$map['role']);
        }

        if ($user->hasAnyRole('superadmin', ...$roles)) {

            unset($map['role']);

            if ($match = array_filter($routes, fn ($r) => $r['label'][0] == $map['label'][0])) {
                $key = (array_keys($match))[0] ?? null;
                if ($key === null) {
                    continue;
                }

                $map['routes'] = array_merge($map['routes'], $match[$key]['routes']);
                $routes[$key] = $map;
            } else {
                $routes[] = $map;
            }
        }
    }

    return $routes;
}

function ancCardType(int $value)
{
    return AncCategory::tryFrom($value)?->name ?? 'Unknown';
}

function unslug($str, $process = null)
{
    if ($process) {
        return $process(str_replace(['_'], ' ', $str));
    }

    return str_replace(['_'], ' ', $str);
}

function unslug_separator($str, $separator = '', $process = null)
{
    if ($separator) {
        $f = explode($separator, $str);
        $str = $f[count($f) - 1];
    }

    if ($process) {
        return $process(str_replace(['_'], ' ', $str));
    }

    return str_replace(['_'], ' ', $str);
}

function resolve_render($value, $mode = null)
{
    if (! $mode) {
        return $value;
    }

    switch ($mode) {
        case 'datetime':
            return $value->format('Y-m-d h:i A');
    }
}

function notifyUserSuccess(string $message, User|int $user, $options = [])
{
    return Comms::notifyUserSuccess($message, $user, $options);
}

function notifyUserError(string $message, User|int $user, $options = [])
{
    return Comms::notifyUserError($message, $user, $options);
}

function notifyDepartment($departmentId, $message, $options = [])
{
    Comms::notifyDepartment($departmentId, $message, $options);
}

function clean_data_image($data)
{
    $signature = str_replace('data:image/png;base64,', '', $data);

    return base64_decode($signature);
}

function save_signature_to_local($filename, $data)
{
    $file = DAMA_SIGNATURES_DIR."/$filename";
    $f = file_put_contents(storage_path($file), clean_data_image($data));

    if ($f !== false) {
        $savedFilename = basename(DAMA_SIGNATURES_DIR).'/'.$filename;

        return $savedFilename;
    }

    return null;
}
