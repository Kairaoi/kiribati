<?php

namespace App\Http\Controllers\National\Eregistry;

use App\Http\Controllers\Controller;
use App\Repositories\National\Eregistry\DivisionRepository;
use App\Repositories\National\Eregistry\OrganisationRepository;
use App\Repositories\National\Eregistry\UserRepository;
use App\Repositories\National\Eregistry\UnitRepository;
use App\Repositories\National\Eregistry\HodAppointmentRepository;
use Illuminate\Http\Request;
use App\Http\Requests\National\Eregistry\DivisionUpdateRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\National\Eregistry\HodAppointment;
use App\Models\National\Eregistry\Division;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use App\Notifications\ReviewOfficerHodNotification;
use App\Notifications\TemporaryHodNotification;


class HodAppointmentController extends Controller
{
    private $divisions;
    private $organisations;
    private $users;
    private $hodAppointments;

    public function __construct(DivisionRepository $divisions, 
                                OrganisationRepository $organisations,
                                UserRepository $users,
                                UnitRepository $units,
                                HodAppointmentRepository $hodAppointments)
    {
        $this->divisions = $divisions;
        $this->organisations = $organisations;
        $this->users = $users;
        $this->hodAppointments = $hodAppointments;

    }

        /**
     * Get files for DataTables.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function getDataTables(Request $request)
    {
        //  $this->authorize('viewAny', ExternalPartner::class);

        $organisationId = Auth::user()->organisation_id;
        $divisionId = Auth::user()->division_id;

        $search = $request->get('search');

        if (is_array($search)) {
            $search = $search['value'];
        }
        $query = $this->hodAppointments->getForDataTable($organisationId, $divisionId, $search);
        
        return DataTables::of($query)->make(true);
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $this->authorize('viewAny', ExternalPartner::class);

        return view('national.eregistry.hod_appointments.index');
    }


    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // $this->authorize('create', Division::class);

        $user = auth()->user();
        
        $isRegistry = auth()->user()->hasRole('registry');

        $divisions = $isRegistry
            ? $this->divisions->listWithOrganisation(auth()->user()->organisation_id)
            : collect();

        $users = User::query()
            ->withoutRole('hod')
            ->where('organisation_id', $user->organisation_id)
            ->where('is_active', true)
            ->whereNotNull('division_id')
            ->when(!$isRegistry, function ($query) use ($user) {
                $query->where('division_id', $user->division_id);
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $currentAppointment = HodAppointment::query()
            ->with(['division', 'officer'])
            // ->active()
            ->whereHas('division', function ($query) use ($user) {
                $query->where('organisation_id', $user->organisation_id)
                    ->whereKey($user->division_id)
                    ->where('hod_id', $user->id);
            })
            ->first();

        return view('national.eregistry.hod_appointments.create', compact('divisions',
                                                                   'isRegistry',
                                                                   'users',
                                                                   'user',
                                                                   'currentAppointment'));
    }



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = $request->user();
        $isRegistry = $user->hasRole('registry');

        abort_unless(
            $user->organisation_id && ($isRegistry || $user->hasRole('hod')),
            403
        );

        // dd($request);

        $validated = $request->validate([
            'division_id' => $isRegistry
                ? [
                    'bail',
                    'required',
                    'integer',
                    Rule::exists('divisions', 'id')
                        ->where('organisation_id', $user->organisation_id),
                ]
                : ['exclude'],

            'user_id' => ['required', 'integer'],
            'start_date' => ['bail', 'required', 'date_format:Y-m-d'],
            'end_date' => ['bail', 'required','date_format:Y-m-d','after_or_equal:start_date',],
        ]);

        $divisionId = $isRegistry
            ? $validated['division_id']
            : $user->division_id;

        if (!$isRegistry) {
            $headsDivision = Division::query()
                ->whereKey($divisionId)
                ->where('organisation_id', $user->organisation_id)
                ->where('hod_id', $user->id)
                ->exists();

            abort_unless($headsDivision, 403);
        }

        $hasOverlap = HodAppointment::query()
            ->where('division_id', $divisionId)
            ->whereNull('revoked_at')
            ->whereDate('starts_at', '<=', $validated['end_date'])
            ->whereDate('ends_at', '>=', $validated['start_date'])
            ->exists();

        if ($hasOverlap) {
            throw ValidationException::withMessages([
                'start_date' => 'The selected dates overlap an existing OIC HOD appointment for this division.',
            ]);
        }

        $officerIsEligible = User::query()
            ->whereKey($validated['user_id'])
            ->where('organisation_id', $user->organisation_id)
            ->where('division_id', $divisionId)
            ->where('is_active', true)
            ->withoutRole('hod')
            ->exists();

        if (!$officerIsEligible) {
            throw ValidationException::withMessages([
                'user_id' => 'Select an active officer in this division who does not hold the HOD role.',
            ]);
        }

        $hodAppointment = HodAppointment::create([
            'division_id' => $divisionId,
            'officer_id' => $validated['user_id'],
            'appointed_by' => $user->id,
            'starts_at' => Carbon::parse($validated['start_date'])->startOfDay(),
            'ends_at' => Carbon::parse($validated['end_date'])->endOfDay(),
        ]);

        //notify appointed officer - email
        $appointedOfficer = $hodAppointment->officer;

        $appointedOfficer->notify(
                new TemporaryHodNotification($hodAppointment)
        );

        //notify Review Officer - email
        // $reviewOfficer = User::role('review-officer')
        //     ->where('organisation_id', auth()->user()->organisation_id)
        //     ->where('is_active', true)
        //     ->whereNotNull('email');
        //     // ->find($validated['review_officer_id']);

        // if ($reviewOfficer) {
        //     $reviewOfficer->notify(
        //          new ReviewOfficerHodNotification($hodAppointment)
        //     );
        // }

        return redirect()->route('registry.hod-appointments.index')->with('success', 'Appointment created successfully.');

    }


    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Division $division)
    {

      
        return view('national.eregistry.divisions.show', compact('division', 'isRegistry', 'isSystemAdmin'));
    }




    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(HodAppointment $hod_appointment)
    {

        $appointment = $hod_appointment;
        $user = auth()->user();
        
        $isRegistry = auth()->user()->hasRole('registry');

        $divisions = $isRegistry
            ? $this->divisions->listWithOrganisation(auth()->user()->organisation_id)
            : collect();

        $users = User::query()
            ->withoutRole('hod')
            ->where('organisation_id', $user->organisation_id)
            ->where('is_active', true)
            ->whereNotNull('division_id')
            ->when(!$isRegistry, function ($query) use ($user) {
                $query->where('division_id', $user->division_id);
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return view('national.eregistry.hod_appointments.edit', compact('divisions',
                                                                   'isRegistry',
                                                                   'users',
                                                                   'user',
                                                                   'appointment'));
    }



    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, HodAppointment $hod_appointment)
    {
        $user = $request->user();
        $isRegistry = $user->hasRole('registry');

        // Check access to the appointment's current division before allowing a move.
        $canUpdate = $hod_appointment->division()
            ->where('organisation_id', $user->organisation_id)
            ->when(!$isRegistry, function ($query) use ($user) {
                $query->whereKey($user->division_id)
                    ->where('hod_id', $user->id);
            })
            ->exists();

        abort_unless($canUpdate, 403);

        $validated = $request->validate([
            'division_id' => $isRegistry
                ? [
                    'bail',
                    'required',
                    'integer',
                    Rule::exists('divisions', 'id')
                        ->where('organisation_id', $user->organisation_id),
                ]
                : ['exclude'],

            'user_id' => ['bail', 'required', 'integer'],
            'start_date' => ['bail', 'required', 'date_format:Y-m-d'],
            'end_date' => [
                'bail',
                'required',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],
        ]);

        $divisionId = $isRegistry
            ? $validated['division_id']
            : $user->division_id;

        $startsAt = Carbon::parse($validated['start_date'])->startOfDay();
        $endsAt = Carbon::parse($validated['end_date'])->endOfDay();

        DB::transaction(function () use (
            $hod_appointment, $user, $isRegistry, $validated, $divisionId, $startsAt, $endsAt
        ) {
            // Serialize appointment changes for the selected division.
            Division::query()
                ->where('organisation_id', $user->organisation_id)
                ->whereKey($divisionId)
                ->lockForUpdate()
                ->firstOrFail();

            $appointment = HodAppointment::query()
                ->whereKey($hod_appointment->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            // Recheck access in case another request moved the appointment.
            $canStillUpdate = $appointment->division()
                ->where('organisation_id', $user->organisation_id)
                ->when(!$isRegistry, function ($query) use ($user) {
                    $query->whereKey($user->division_id)
                        ->where('hod_id', $user->id);
                })
                ->exists();

            abort_unless($canStillUpdate, 403);

            $eligibleOfficer = User::query()
                ->withoutRole('hod')
                ->where('organisation_id', $user->organisation_id)
                ->where('division_id', $divisionId)
                ->where('is_active', true)
                ->whereKey($validated['user_id'])
                ->exists();

            if (!$eligibleOfficer) {
                throw ValidationException::withMessages([
                    'user_id' => 'Select an active officer from this division who is not a permanent HOD.',
                ]);
            }

            $hasOverlap = HodAppointment::query()
                ->where('division_id', $divisionId)
                ->whereKeyNot($appointment->getKey())
                ->whereNull('revoked_at')
                ->where('starts_at', '<=', $endsAt)
                ->where('ends_at', '>=', $startsAt)
                ->exists();

            if ($hasOverlap) {
                throw ValidationException::withMessages([
                    'start_date' => 'The selected dates overlap another HOD appointment for this division.',
                ]);
            }

            $appointment->division_id = $divisionId;
            $appointment->officer_id = $validated['user_id'];
            $appointment->starts_at = $startsAt;
            $appointment->ends_at = $endsAt;
            $appointment->save();
        }, 3);

        return redirect()->route('registry.hod-appointments.index')->with('success', 'HOD appointment updated successfully.');
    }


    public function revokeHod(HodAppointment $hod_appointment)
    {
        $hod_appointment->is_active = false;
        $hod_appointment->revoked_at ??= now();
        $hod_appointment->save();

        return response()->json([
            'message' => 'Appointment revoked successfully.'
        ]);
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(HodAppointment $hod_appointment)
    {
        // $this->authorize('delete', $fileType);

        $this->hodAppointments->deleteById($hod_appointment->id);

        return response()->json([
            'message' => 'Appointment deleted successfully.',
        ]);
    }
}
