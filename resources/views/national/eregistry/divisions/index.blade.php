@extends('layouts.app')

@section('content')

@if (session()->has('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                titleText: @js(session('success')),
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: false
            });
        });
    </script>
@endif
@if (session()->has('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'error',
                title: 'Action failed',
                text: @js(session('error')),
                confirmButtonColor: '#0891b2',
                width: 320
            });
        });
    </script>
@endif

<div class="container mx-auto px-4 py-8 max-w-screen-2xl mx-auto px-3 sm:px-6 lg:px-8 mt-3 rounded-md min-h-screen ">
    <div class="mb-4 flex items-start justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-wide">Divisions</h1>
            <p class="mt-1 text-base text-gray-500">
                View and manage all divisions in your organisation.
            </p>
        </div>

        <a href="{{ route('registry.divisions.create') }}"
            class="inline-flex items-center justify-center gap-2
                            min-h-[60px] border px-5 py-3 rounded-lg
                            bg-white text-cyan-700 text-sm font-semibold
                            shadow-sm hover:bg-cyan-700 transition duration-200">

                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
            Create New Division
        </a>

        {{-- <a href="{{ route('registry.hod-appointments.create') }}"
            class="mt-4 inline-flex items-center gap-2 rounded-md bg-cyan-600 px-4 py-2 text-sm text-white transition hover:bg-cyan-700">
            Assign Temporary HOD
        </a> --}}
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-2">
        <table id="divisionsTable" class="bg-gray-50 text-gray-800 divide-y text-sm divide-gray-200 stripe">
            <thead>
                <tr>
                    <th class="uppercase">Uuid</th>
                    <th class="uppercase">Organisation</th>
                    <th class="uppercase">Name</th>
                    <th class="uppercase">Head of Division</th>
                    {{-- <th class="uppercase">Created At</th> --}}
                    <th class="uppercase">Updated At</th>
                    <th class="uppercase no-export">Actions</th>
                </tr>
            </thead>
            <tbody></tbody> <!-- DataTable will populate this -->
        </table>
    </div>
</div>

@endsection

@push('styles')
  <style>
        /* Table Styles */
        table.dataTable {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            border: 0.5px solid #d3d3d8;
            border-radius: 8px;
            overflow: hidden;
        }

        /* Header */
        #divisionsTable thead {
            background-color: #e9edee;
            color: #5c5d5f;
            font-size: 12px;
        }

        #divisionsTable thead th {
            padding: 8px 10px;
            font-weight: 600;
            
        }

        /* Cells */
        #divisionsTable td {
            padding: 12px 14px;
            white-space: normal !important;
            border-bottom: 1px solid #cfd4d7;
        }

        /* Row divider */
        #divisionsTable tbody tr {
            border-bottom: 1.5px solid #6b6969;
            border-top: 1.5px solid #6b6969;
            background-color: #ffffff;
        }

        /* Hover effect */
        #divisionsTable tbody tr:hover {
            background-color: #f9fafb;
        }

        .dataTables_filter input {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 6px 10px;
            outline: none;
        }

        .dataTables_filter input:focus {
            ring: 2px solid #93c5fd;
        }

        .dataTables_length select {
            border-radius: 8px;
            padding: 4px 8px;
            padding-right: 30px; /* space for arrow */
            border: 1px solid #d1d5db;
        }

        /* Action Button Styles */ 
        /* .action-btn {
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            transition: background-color 0.3s, transform 0.2s;
        }

        .action-btn:hover {
            background-color: #e5e7eb;
        } */

        /* Dropdown Menu Styles */
        .dropdown-menu {
            position: absolute;
            background-color: white;
            /* border-radius: 9999px; */
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
            min-width: 160px;
            z-index: 1000;
        }

        .dropdown-item {
            display: block;
            padding: 0.5rem 1rem;
            color: #212529;
        }

        .dropdown-item:hover {
            background-color: #f3f4f6; 
        }


    
        .dataTables_filter input {
            padding: 0.375rem 0.75rem !important;
            border-radius: 0.375rem !important;
            border: 1px solid #ced4da !important;
            font-size: 0.8rem !important;
            margin-top: 1rem !important; 
            font-family: 'Poppins', sans-serif !important;
        }

        .dataTables_info {
            font-size: 0.85rem !important;
            font-family: 'Poppins', sans-serif !important;
            color: #4b5563 !important; /* Tailwind gray-700 */
        }

        .dataTables_paginate {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .dataTables_paginate .paginate_button {
            padding: 6px 10px;
            border-radius: 6px;
            background: #f3f4f6;
            cursor: pointer;
        }

        .dataTables_paginate .current {
            background: #4f46e5 !important;
            color: white !important;
        }


                /* Force green Excel button */
                .excel-export-btn {
                    border: none !important;       /* Ensures no border, overrides any border below */
                    border-radius: 6px !important;
                    background-color: rgba(234, 236, 241, 0.76) !important;
                    color: #000000;
                    padding: 0.25rem 0.75rem !important;   /* smaller padding */
                    box-shadow: none !important;          /* removes inner or outer shadow */
                    background-image: none !important;    /* removes gradient */
                    /* padding: 0.5rem 2rem; */
                    font-size: 0.7rem !important;
                    display: inline-flex;
                    align-items: center;
                }

                .excel-export-btn:hover {
                    background-color: #f3f4f6;  
                    transform: translateY(-1px);
                    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
                }

                .pdf-export-btn {
                    border: none !important;       /* Ensures no border, overrides any border below */
                    border-radius: 6px !important;
                    background-color:  rgba(234, 236, 241, 0.76) !important;
                    color: #000000;
                    padding: 0.25rem 0.75rem !important;   /* smaller padding */
                    box-shadow: none !important;          /* removes inner or outer shadow */
                    background-image: none !important;    /* removes gradient */
                    /* padding: 0.5rem 2rem; */
                    font-size: 0.7rem !important;
                    display: inline-flex !important;
                    align-items: center;
                }

                .pdf-export-btn:hover {
                    background-color: #f3f4f6;  
                    transform: translateY(-1px);
                    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
                }


    </style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.5/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.2.0/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.5/js/buttons.html5.min.js"></script>

<script>

$(document).ready(function() {
    let activeDropdown = null;

    // Close dropdown when clicking outside
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.action-dropdown').length) {
            closeAllDropdowns();
        }
    });

    function closeAllDropdowns() {
        $('.dropdown-menu').remove();
        if (activeDropdown) {
            activeDropdown.removeClass('active');
            activeDropdown = null; 
        }
    }

    // Initialize DataTable
    $('#divisionsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('registry.divisions.datatables') }}",  // Updated route
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
            }
        },
        columns: [
            { data: 'uuid', name: 'divisions.uuid', visible: false },
            { data: 'org.code', name: 'organisations.code' },
            { data: 'division_name', name: 'divisions.name' },
            { data: 'hod_name', defaultContent: '-' },
            { data: 'updated_at', 
                render(data) {
                    return new Date(data).toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric'
                    });
                }
            },
            {
                data: null,
                name: 'actions',
                orderable: false,
                searchable: false,
                render(data, type, row) {

                    let actions = `
                        <a href="/registry/divisions/${row.uuid}"
                            class="inline-flex items-center px-3 py-1.5 text-xs font-medium
                                text-gray-700 bg-gray-100 hover:bg-gray-200
                                rounded-md transition">
                            View
                        </a>

                        <a href="/registry/divisions/${row.uuid}/edit"
                            class="inline-flex items-center px-3 py-1.5 text-xs font-medium
                                text-blue-700 bg-blue-100 hover:bg-blue-200
                                rounded-md transition ms-1">
                            Edit
                        </a>

                        <a href="/registry/divisions/${row.uuid}/assign-hod"
                            class="inline-flex items-center px-3 py-1.5 text-xs font-medium
                                text-green-700 bg-green-100 hover:bg-green-200
                                rounded-md transition ms-1">
                            Assign HOD
                        </a>
                    `;

                    if (row.can_delete) {
                        actions += `
                            <button class="inline-flex items-center justify-center hover:text-red-600 transition ms-3 delete-action" 
                                    data-id="${row.uuid}" 
                                    title="Delete">
                                <i class="fa fa-trash text-sm"></i>
                            </button>
                        `;
                    }

                    return actions;
                }
            }
        ],
        pageLength: 10,
        responsive: true,
        pageLength: 10,
        pagingType: "simple_numbers",
        order: [[0, 'desc']],
        dom: "<'row mb-3'<'col-md-6 d-flex align-items-center'B><'col-12 col-md-6 text-md-end text-start'f>>" +
             "<'row'<'col-sm-12'tr>>" +
            "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>",
        language: {
            paginate: {
                previous: "←",
                next: "→"
            }
        },
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="fas fa-file-excel me-1"></i> Excel',
                className: 'excel-export-btn',
                title: 'DMS Divisions',
                exportOptions: {
                    columns: ':visible:not(.no-export)'
                }
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="fas fa-file-pdf me-1"></i> PDF',
                className: 'pdf-export-btn',
                title: 'DMS Divisions',
                exportOptions: {
                    columns: ':visible:not(.no-export)'
                }
            }
        ]
    });


    // Handle delete action
    $(document).on('click', '.delete-action', function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        
        if (confirm('Are you sure you want to delete this division?')) {
            $.ajax({
                url: route('registry.divisions.destroy', id),
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
                },
                success(response) {
                    $('#divisionsTable').DataTable().ajax.reload();
                    alert('Division deleted successfully');
                },
                error(xhr) {
                    alert('Error deleting division');
                }
            });
        }
        closeAllDropdowns(); 
    });

    function route(name, id) {
        return {
            'registry.divisions.show': "{{ route('registry.divisions.show', ':id') }}".replace(':id', id),
            'registry.divisions.edit': "{{ route('registry.divisions.edit', ':id') }}".replace(':id', id),
            'registry.divisions.destroy': "{{ route('registry.divisions.destroy', ':id') }}".replace(':id', id)
        }[name];
    }

    // Open PDF Viewer Modal
    $(document).on('click', '.view-btn', function(e) {
        const filePath = $(this).closest('tr').find('td').eq(8).text().trim(); // Extract file path from table
        
        // Update PDF Embed Source
        $('#pdfEmbed').attr('src', '{{ asset('storage') }}/' + filePath);
        $('#pdfViewerModal').fadeIn();
    });

    // Close PDF Viewer Modal
    $('#closePdfModal').on('click', function() {
        $('#pdfViewerModal').fadeOut();
    });
});

</script>
@endpush
