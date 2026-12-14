<?php

namespace App\Repositories\National\Eregistry;

use App\Models\National\Eregistry\HodAppointment;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;

class HodAppointmentRepository extends BaseRepository
{
    protected $auth;

    /**
     * Constructor to inject dependencies
     */
    public function __construct()
    {
        parent::__construct();
        $this->auth = Auth::user();
    }

    /**
     * Specify Model class name
     * 
     * @return string
     */
    public function model()
    {
        return HodAppointment::class;
    }

    /**
     * Create a new hod appointment record
     * 
     * @param array $input
     * @return 
     */
    public function create(array $input)
    {
        $data = [
            'name' => $input['name'],
            'email' => $input['email'] ?? null,
            'phone' => $input['phone'] ?? null,
            'organisation_type_id' => $input['organisation_type_id'] ?? null,
            'organisation_id' => $this->auth->organisation_id,
            'is_active' => $input['is_active'] ?? true,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ];

        return $this->model()::create($data);
    }

    /**
     * Update an existing global organisation record
     * 
     * @param ExternalPartner $model
     * @param array $input
     * @return bool
     */
    public function update(HodAppointment $model, array $input)
    {
        $data = [
            'name' => $input['name'],
            'code' => $input['code'],
            'description' => $input['description'],
            'is_active' => $input['is_active'] ?? $model->is_active,
            'updated_by' => Auth::id(),
        ];

        return $model->update($data);
    }

    /**
     * Get organisations for data table with search and sorting
     * 
     * @param string $search
     * @param string $order_by
     * @param string $sort
     * @param bool $trashed
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function getForDataTable($organisationId, $divisionId, $search = '', $order_by = 'id', $sort = 'asc')
    {
        $query = $this->model()::query()->select(['hod_appointments.id as id',
                                                  'hod_appointments.starts_at as start_date',
                                                  'hod_appointments.ends_at as end_date',
                                                 'hod_appointments.is_active as is_active',
                                                 DB::raw("CONCAT(users.first_name, ' ', users.last_name) as assigned_officer"),
                                                ])
                                                ->leftJoin('users', 'hod_appointments.officer_id', '=', 'users.id');                                               

        if (!empty($search)) {
            $search = '%' . strtolower($search) . '%';
            $query->where(function ($q) use ($search) {
                $q->whereRaw("LOWER(hod_appointments.id) LIKE ?", [$search])
                  ->whereRaw("LOWER(hod_appointments.starts_at) LIKE ?", [$search]);
            });
        }

        return $query->orderBy($order_by, $sort);
    }

    /**
     * Get a logged in user's organisation
     * 
     * @param string $column
     * @param string $key
     * @return \Illuminate\Support\Collection
     */
    public function pluck($column = 'name', $key = 'id')
    {
        return $this->model()::query()

            ->orderBy($column)
            ->pluck($column, $key);
    }

    /**
     * Get a full list of organisations for dropdowns
     * 
     * @param string $column
     * @param string $key
     * @return \Illuminate\Support\Collection
     */
    public function list($organisationId = null, $column = 'name')
    {
        return $this->model()::query()
            ->where('organisation_id', $organisationId)
            ->where('is_active', "1")
            ->orderBy('id')
            ->orderBy($column)
            ->get(['id', 'name']);
    }

    public function activeForOrganisation(int $organisationId): Collection
    {
        return HodAppointment::query()
            ->active()
            ->whereHas('division', function ($query) use ($organisationId) {
                $query->where('organisation_id', $organisationId);
            })
            ->get(['division_id', 'officer_id']);
    }


}
