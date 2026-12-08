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

    <div class="container mx-auto px-4 py-8 max-w-screen-2xl mx-auto px-3 sm:px-6 lg:px-8 rounded-md min-h-screen">
        <div class="mb-6 flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

            {{-- Page Header --}}
            <div class="shrink-0">
                <h1 class="text-2xl font-bold tracking-tight text-gray-800">
                    Files
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Manage all incoming, outgoing and internal files
                </p>
            </div>

            {{-- Actions --}}
            <div class="flex flex-wrap items-center gap-3">

                {{-- Current Reviewer --}}
                @role('registry')
                    <a href="{{ route('registry.users.edit-review-officer') }}"
                        class="group inline-flex items-center gap-3 min-h-[60px]
                            px-4 py-2.5 border rounded-lg shadow-sm transition
                            {{ $reviewOfficer
                                    ? 'bg-white border-gray-200 hover:border-cyan-400 hover:bg-cyan-50'
                                    : 'bg-red-50 border-red-200 hover:border-red-400' }}">
                @else
                    <div class="inline-flex items-center gap-3 min-h-[60px]
                                px-4 py-2.5 border rounded-lg
                                {{ $reviewOfficer
                                    ? 'bg-gray-50 border-gray-200'
                                    : 'bg-red-50 border-red-200' }}">
                @endrole

                    <span class="flex shrink-0 items-center justify-center w-9 h-9 rounded-full
                                {{ $reviewOfficer
                                    ? 'bg-cyan-100 text-cyan-700'
                                    : 'bg-red-100 text-red-600' }}">

                        <i aria-hidden="true"
                            class="fa-solid {{ $reviewOfficer
                                ? 'fa-user-check'
                                : 'fa-circle-exclamation' }}"></i>
                    </span>

                    <div>
                        <p class="text-xs font-medium text-gray-500">
                            Current Reviewer
                        </p>

                        <p class="mt-0.5 text-sm font-semibold
                                {{ $reviewOfficer ? 'text-gray-800' : 'text-red-700' }}">
                            {{ $reviewOfficer?->name ?? 'Not assigned' }}
                        </p>
                    </div>

                    @role('registry')
                        <i aria-hidden="true"
                            class="fa-solid fa-pen-to-square ml-2 text-xs text-gray-400
                                group-hover:text-cyan-600 transition"></i>
                    @endrole

                @role('registry')
                    </a>
                @else
                    </div>
                @endrole


                {{-- Secretary / SRO --}}
                @role('registry|system-admin')
                    <a href="{{ route('registry.users.edit-secretary') }}"
                        class="group inline-flex items-center gap-3 min-h-[60px]
                            px-4 py-2.5 border rounded-lg shadow-sm transition
                            {{ $sro
                                    ? 'bg-white border-gray-200 hover:border-cyan-400 hover:bg-cyan-50'
                                    : 'bg-red-50 border-red-200 hover:border-red-400' }}">

                        <span class="flex shrink-0 items-center justify-center w-9 h-9 rounded-full
                                    {{ $sro
                                        ? 'bg-cyan-100 text-cyan-700'
                                        : 'bg-red-100 text-red-600' }}">

                            <i aria-hidden="true"
                                class="fa-solid {{ $sro
                                    ? 'fa-user-tie'
                                    : 'fa-circle-exclamation' }}"></i>
                        </span>

                        <div>
                            <p class="text-xs font-medium text-gray-500">
                                {{ $organisation->reviewer_title ?? 'Reviewer title not set' }}
                            </p>

                            <p class="mt-0.5 text-sm font-semibold
                                    {{ $sro ? 'text-gray-800' : 'text-red-700' }}">
                                {{ $sro?->name ?? 'Not assigned' }}
                            </p>

                            @unless($organisation->reviewer_title ?? null)
                                <p class="text-xs text-red-600">
                                    Contact System Administrator
                                </p>
                            @endunless
                        </div>

                        <i aria-hidden="true"
                            class="fa-solid fa-pen-to-square ml-2 text-xs text-gray-400
                                group-hover:text-cyan-600 transition"></i>
                    </a>
                @endrole

                
                {{-- Create File --}}
                @role('registry')
                    <a href="{{ route('registry.files.create') }}"
                        class="inline-flex items-center justify-center gap-2
                            min-h-[60px] border px-5 py-3 rounded-lg
                            bg-white text-sm font-semibold
                            shadow-sm hover:bg-cyan-700 transition duration-200">

                        <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        Create File
                    </a>
                @endrole


            </div>
        </div>

        <!-- Active & Closed Tabs -->
        <div class=" border-b border-gray-200">
            <nav class="flex space-x-8">
                <!-- Active -->
                <a href="{{ route('registry.files.index', ['type' => 'active']) }}"
                    class="pb-3 text-sm font-semibold border-b-2 transition
                    {{ request('type', 'active') === 'active'
                        ? 'border-cyan-600 text-cyan-700'
                        : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    Active Files
                </a>

                @if(Auth::user()->hasRole(['registry', 'sro']))
                    <!-- Closed -->
                    <a href="{{ route('registry.files.index', ['type' => 'closed']) }}"
                        class="pb-3 text-sm font-semibold border-b-2 transition
                        {{ request('type') === 'closed'
                            ? 'border-cyan-600 text-cyan-700'
                            : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                        Closed Files
                    </a>
                @endif
            </nav>
        </div>
        
        {{-- @if(Auth::user()->hasRole(['registry']))
            @if(request('type') === 'closed')
                <div class="bg-gray-50 p-3 mb-6 mt-4 border-gray-200 rounded-md">
                    <div class="grid grid-cols-2 md:grid-cols-6 gap-2 text-sm">
                        <div>
                            <label class="block mb-1 font-semibold">Type</label>
                            <select id="initialtypeFilter"
                                            class="w-full text-md border-gray-300 focus:ring-cyan-500 focus:border-cyan-500">
                                <option value="all">All</option>
                                <option value="dispatch">Dispatched</option>
                                <option value="received">Received</option>
                                <option value="internal">Internal</option>
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1 font-semibold">Registered Organisation</label>
                            <select id="organisationFilter"
                                    name="organisation"
                                    class="w-full text-md border-gray-300 focus:ring-cyan-500 focus:border-cyan-500">
                                <option value="">All</option>
                                @foreach ($organisations as $org)
                                    <option value="{{ $org->id }}">{{ $org->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1 font-semibold">External Partners</label>
                            <select id="partnerFilter"
                                    name="partner"
                                    class="w-full text-md border-gray-300 focus:ring-cyan-500 focus:border-cyan-500">
                                <option value="">All</option>
                                @foreach ($externalPartners as $par)
                                    <option value="{{ $par->id }}">{{ $par->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1 font-semibold">File Type</label>
                            <select id="fileType"
                                    name="organisation"
                                    class="w-full text-md border-gray-300 focus:ring-cyan-500 focus:border-cyan-500">
                                <option value="">All</option>
                                @foreach ($file_types as $fileType)
                                    <option value="{{ $fileType->id }}">{{ $fileType->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1 font-semibold">Category</label>
                            <select id="category"
                                    name="organisation"
                                    class="w-full text-md border-gray-300 focus:ring-cyan-500 focus:border-cyan-500">
                                <option value="">All</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1 font-semibold">From Date</label>
                            <input type="date" id="dateFrom"
                                   class="w-full text-md border-gray-300 focus:ring-cyan-500 focus:border-cyan-500">
                        </div>

                        <div>
                            <label class="block mb-1 font-semibold">To Date</label>
                            <input type="date" id="dateTo"
                                    class="w-full text-md border-gray-300 focus:ring-cyan-500 focus:border-cyan-500">
                        </div>

                        <div class="flex items-end">
                            <button id="reset-filters"
                                class=" text-md font-semibold px-4 text-white rounded-md py-2.5 bg-cyan-500 hover:bg-cyan-600">
                                Reset
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        @endif --}}

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-2">        
            <table id="filesTable" class="bg-gray-50 text-gray-800 text-sm divide-y divide-gray-200 stripe">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>UUID</th>
                        <th>Circulation ID</th>
                        <th class="uppercase">Reference No</th>
                        <th class="uppercase">Name/Subject</th>
                        <th class="uppercase">File Type</th>
                        <th class="uppercase">Dispatch Date</th>
                        <th class="uppercase">Received Date</th>
                        <th class="uppercase">Status</th>  
                        <th class="uppercase">Circulation Status</th>
                        <th class="uppercase">Review Comment</th>
                        <th class="w-28 no-export">ACTIONS</th>
                    </tr>
                </thead>
                <tbody class="divide-y"></tbody> <!-- DataTable will populate this -->
            </table>
        </div>
    </div>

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
            #filesTable thead {
                background-color: #edf0f1;
                color: #5f6163;
                font-size: 12px;
            }

            #filesTable thead th {
                padding: 8px 10px;
                font-weight: 600;
                
            }

            /* Cells */
            #filesTable td {
                padding: 12px 14px;
                white-space: normal !important;
                border-bottom: 1px solid #cfd4d7;
            }

            /* Row divider */
            #filesTable tbody tr {
                border-bottom: 1.5px solid #6b6969;
                border-top: 1.5px solid #6b6969;
                background-color: #ffffff;
            }

            /* Hover effect */
            #filesTable tbody tr:hover {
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

                const isReviewOfficer = @json(Auth::user()->hasRole('review-officer'));
                const isUser = @json(Auth::user()->hasRole('user'));
                const isRegistry = @json(Auth::user()->hasRole('registry'));

                // Initialize DataTable
                let table = $('#filesTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('registry.files.datatables') }}",  // Updated route
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
                        },
                        data: function (d) {
                            d.type = "{{ request('type', 'active') }}";

                        }
                    },
                    columns: [
                        { data: 'id', name: 'files.id', visible: false},
                        { data: 'uuid', visible: false},
                        { data: 'circulation_id', name: 'fc.id', visible: false},
                        { data: 'reference_no', name: 'files.reference_no' },
                        { data: 'file_subject', name: 'files.subject' },
                        { data: 'file_type', name: 'file_types.name' },
                        {
                            data: 'dispatch_date',
                            name: 'dispatches.dispatch_date',
                            render: function (data) {
                                if (!data) return '-';
                                const date = new Date(data);
                                return date.toLocaleString('en-US', {
                                    year: 'numeric',
                                    month: 'short',
                                    day: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    hour12: true
                                });
                            }
                        },
                        {
                            data: 'received_at',
                            name: 'fc.received_at',

                            render: function (data, type, row) {
                                if (!data) return '-';

                                const date = new Date(data);

                                const formattedDate = date.toLocaleString('en-US', {
                                    year: 'numeric',
                                    month: 'short',
                                    day: 'numeric',
                                    hour: '2-digit',
                                    minute: '2-digit',
                                    hour12: true
                                });
                                
                                return `
                                    <div>
                                        <div>${formattedDate}</div>
                                        <div class="mt-1 text-xs text-gray-500">
                                            By: ${row.received_by ?? '-'}
                                        </div>
                                    </div>
                                `;
                            }
                        },
                        { 
                            data: 'file_status', name: 'files.status',
                            render: function(data, type, row) {
                                let badgeClass = '';

                                if (data === 'Pending Action') {
                                    badgeClass = 'bg-red-300 text-xs text-slate-700 px-2 py-1 rounded-full font-semibold';
                                } else if (data === 'Pending Signature') {
                                    badgeClass = 'bg-red-300 text-xs text-slate-700 px-2 py-1 rounded-full font-semibold';
                                } else if (data === 'Pending Receipt') {
                                    badgeClass = 'bg-red-300 text-xs text-slate-700 px-2 py-1 rounded-full font-semibold';
                                } else if (data === 'Dispatched') {
                                    badgeClass = 'bg-cyan-300 text-xs text-slate-700 px-2 py-1 rounded-full font-semibold';
                                } else if (data === 'Pending Review') {
                                    badgeClass = 'bg-yellow-200 text-xs text-slate-700 px-2 py-1 rounded-full font-semibold';
                                } else if (data === 'Pending SRO Review') {
                                    badgeClass = 'bg-yellow-200 text-xs text-slate-700 px-2 py-1 rounded-full font-semibold';
                                } else if (data === 'Reviewed') {
                                    badgeClass = 'bg-green-300 text-xs text-slate-700 px-2 py-1 rounded-full font-semibold';
                                } else if (data === 'Complete') {
                                    badgeClass = 'bg-green-300 text-xs text-slate-700 px-2 py-1 rounded-full font-semibold';
                                } else if (data === 'Received') {
                                    badgeClass = 'bg-blue-300 text-xs text-slate-700 px-2 py-1 rounded-full font-semibold';
                                } else if (data === 'Cancelled') {
                                    badgeClass = 'bg-red-300 text-xs text-slate-700 px-2 py-1 rounded-full font-semibold';
                                } else {
                                    badgeClass = 'bg-gray-300 text-xs text-slate-700 px-2 py-1 rounded-full font-semibold';
                                }
                                return `<span class="${badgeClass}">${data}</span>`;
                            }
                        },
                        { data: 'circulation_status', name: 'fc.status', visible: false},
                        { data: 'review_comment', name: 'fc.review_comment'},
                        {
                            data: null,
                            name: 'actions',
                            orderable: false,
                            searchable: false,
                            render: function (data, type, row) {
                                let buttons = `
                                        <a href="/registry/files/${row.uuid}"
                                            class="inline-flex items-center border justify-center gap-2 rounded-md px-4 py-2 text-xs font-medium shadow-sm transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2"
                                        >
                                            View
                                        </a>
                                    `;

                                if (row.file_status === 'Closed') {
                                    buttons += `
                                        <button
                                            type="button"
                                            class="file-document-btn mt-1 inline-flex items-center shadow-sm gap-2 rounded-md border px-3 py-2 text-xs font-medium"
                                            data-file-id="${row.id}"
                                            data-file-uuid="${row.uuid}"
                                            data-file-reference="${row.reference_no ?? ''}"
                                            data-file-subject="${row.subject ?? ''}"
                                            title="File document">
                                            File
                                        </button>
                                    `;
                                }

                                return buttons;
                            }
                        }
                    ],
                    pageLength: 10,
                    pagingType: "simple_numbers",
                    responsive: true,
                    searching: true,
                    order: [[0, 'desc']],
                    dom:   "<'row mb-3'<'col-md-6 d-flex align-items-center'B><'col-12 col-md-6 text-md-end text-start'f>>" +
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
                            text: '<i class="fas fa-download"></i> EXCEL',
                            className: 'excel-export-btn',
                            title: 'Document Management System (DMS) Files',
                            exportOptions: {
                                columns: ':visible:not(.no-export)'
                            }
                        },
                        {
                            extend: 'pdfHtml5',
                            text: '<i class="fas fa-download"></i> PDF',
                            className: 'pdf-export-btn',
                            title: 'Document Management System (DMS) Files',
                            exportOptions: {
                                columns: ':visible:not(.no-export)'
                            }
                        }
                    ]
                })

                  // Reload table when initial type changes
                $('#initialtypeFilter').on('change', function() {
                    table.ajax.reload();
                }); 

                $('#partnerFilter').on('change', function() {
                    table.ajax.reload();
                });

                // Reload table when organisation changes
                $('#organisationFilter').on('change', function() {
                    table.ajax.reload();
                });

                $('#category').on('change', function() {
                    table.ajax.reload();
                });

                $('#fileType').on('change', function() {
                    table.ajax.reload();
                });

                // Reload table when date range changes
                $('#dateFrom, #dateTo').on('change', function() {
                    table.ajax.reload();
                });


            });

                // Handle delete action
            $(document).on('click', '.delete-action', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                    
                if (confirm('Are you sure you want to delete this file?')) {
                    $.ajax({
                        url: "{{ route('registry.files.destroy', ':id') }}".replace(':id', id),
                        type: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') 
                        },
                        success(response) {
                            $('#filesTable').DataTable().ajax.reload();
                            alert('File deleted successfully');
                        },
                        error(xhr) {
                            alert('Error deleting file');
                        }
                    });
                }
            });

            function route(name, id) {
                return {
                    'registry.files.show': "{{ route('registry.files.show', ':uuid') }}".replace(':uuid', id),
                    'registry.files.edit': "{{ route('registry.files.edit', ':uuid') }}".replace(':uuid', id),
                    'registry.file-circulations.edit': "{{ route('registry.file-circulations.edit', ':circulation_id') }}".replace(':circulation_id', circulation_id),
                    'registry.files.destroy': "{{ route('registry.files.destroy', ':uuid') }}".replace(':uuid', id),
                }[name];
            }

            document.addEventListener('DOMContentLoaded', function () {

                    const modal = document.getElementById('folderDestinationModal');
                    const closeButton = document.getElementById('close-folder-modal');
                    const cancelButton = document.getElementById('cancel-folder-modal');
                    const submitButton = document.getElementById('file-to-folder-button');

                    const referenceText = document.getElementById('modal-file-reference');
                    const subjectText = document.getElementById('modal-file-subject');

                    const selectedFolderContainer = document.getElementById('selected-folder-container');

                    const selectedFolderName = document.getElementById('selected-folder-name');

                    const folderChildrenRoute = @json(route('registry.folders.children', 
                        [
                            'folder' => '__FOLDER__'
                        ])
                    );

                    let selectedFileId = null;
                    let selectedFileUuid = null;
                    let selectedFolderId = null;


                    /*
                    |--------------------------------------------------------------------------
                    | Open modal
                    |--------------------------------------------------------------------------
                    */

                    document.addEventListener('click', function (event) {
                        const button = event.target.closest('.file-document-btn');
                        if (!button) {
                            return;
                        }
                        selectedFileId = button.dataset.fileId;
                        selectedFileUuid = button.dataset.fileUuid;
                        selectedFolderId = null;

                        referenceText.textContent = button.dataset.fileReference;

                        subjectText.textContent = button.dataset.fileSubject;

                        selectedFolderContainer.classList.add('hidden');

                        submitButton.disabled = true;

                        document.querySelectorAll('.folder-option')
                            .forEach(folder => {
                                folder.classList.remove('bg-cyan-50');
                            });

                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                    });


                    /*
                    |--------------------------------------------------------------------------
                    | Select folder and load its subfolders
                    |--------------------------------------------------------------------------
                    */

                    document.addEventListener('click', function (event) {
                        
                        const folder = event.target.closest('.folder-option');

                        // Only handle folders inside this modal.
                        if (!folder || !modal.contains(folder)) {
                            return;
                        }

                        document.querySelectorAll('#folderDestinationModal .folder-option')
                            .forEach(item => {
                                item.classList.remove('bg-cyan-50');
                            });

                        folder.classList.add('bg-cyan-50');

                        selectedFolderId = folder.dataset.folderId;
                        selectedFolderName.textContent = folder.dataset.folderName;

                        selectedFolderContainer.classList.remove('hidden');
                        submitButton.disabled = false;

                        const folderUuid = folder.dataset.folderUuid;

                        console.log('Selected folder UUID:', folderUuid);

                        if (!folderUuid) {
                            console.error('Missing data-folder-uuid on folder:', folder);
                            return;
                        }


                        loadFolder(folderUuid, folder.dataset.folderName);
                    });

                    //load subfolders
                    async function loadFolder(folderUuid, folderName) {

                        const folderList = document.getElementById('folder-list');

                        console.log('Folder list element:', folderList);

                        if (!folderList) {
                            console.error('Element #folder-list does not exist.');
                            return;
                        }

                        folderList.innerHTML = `
                            <div class="p-5 text-center text-sm text-gray-500">
                                Loading...
                            </div>
                        `;

                        const url = folderChildrenRoute.replace(
                            '__FOLDER__',
                            encodeURIComponent(folderUuid)
                        );

                        console.log('Request URL:', url);

                        try {
                            const response = await fetch(url, {
                                method: 'GET',
                                headers: {
                                    'Accept': 'application/json'
                                }
                            });

                            console.log('HTTP status:', response.status);

                            if (!response.ok) {
                                throw new Error(
                                    `Unable to load subfolders. HTTP ${response.status}`
                                );
                            }

                            const result = await response.json();

                            console.log('Controller response:', result);

                            if (!Array.isArray(result.folders)) {
                                throw new Error('Expected a folders array in the response.');
                            }

                            renderFolders(result.folders);

                        } catch (error) {
                            console.error('Error loading subfolders:', error);

                            folderList.textContent = error.message;
                        }
                    }

                    function renderFolders(folders) {
                        const folderList = document.getElementById('folder-list');

                        folderList.replaceChildren();

                        if (!folders.length) {
                            const message = document.createElement('div');

                            message.className = 'p-5 text-center text-sm text-gray-500';
                            message.textContent = 'No subfolders.';

                            folderList.appendChild(message);
                            return;
                        }

                        folders.forEach(folder => {
                            const button = document.createElement('button');

                            button.type = 'button';
                            button.className = `
                                folder-option flex w-full min-w-0 items-center
                                justify-between gap-3 border-b px-4 py-3
                                text-left hover:bg-gray-50
                            `;

                            button.dataset.folderId = folder.id;
                            button.dataset.folderUuid = folder.uuid;
                            button.dataset.folderName = folder.name;

                            button.innerHTML = `
                                <div class="flex min-w-0 flex-1 items-start gap-3">
                                    <span class="shrink-0" aria-hidden="true">📁</span>

                                    <span
                                        class="folder-label min-w-0 whitespace-normal
                                            [overflow-wrap:anywhere] text-sm font-medium"
                                    ></span>
                                </div>

                                <span class="shrink-0 text-gray-400" aria-hidden="true">
                                    &rsaquo;
                                </span>
                            `;

                            button.querySelector('.folder-label').textContent = folder.name;

                            folderList.appendChild(button);
                        });

                        folderList.scrollIntoView({
                            block: 'nearest'
                        });
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | File document
                    |--------------------------------------------------------------------------
                    */

                    submitButton.addEventListener('click', async function () {
                        if (!selectedFileUuid ||
                            selectedFileUuid === 'null' ||
                            selectedFileUuid === 'undefined' ||
                            !selectedFolderId) {
                            alert('Select a valid document and destination folder.');
                            return;
                        }

                        submitButton.disabled = true;
                        submitButton.textContent = 'Filing...';

                        try {
                            const routeTemplate = @json(
                                route('registry.files.file-to-folder', ['file' => '__FILE__'])
                            );

                            const url = routeTemplate.replace(
                                '__FILE__',
                                encodeURIComponent(selectedFileUuid)
                            );

                            const response = await fetch(url, {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document
                                        .querySelector('meta[name="csrf-token"]')
                                        .content
                                },
                                body: JSON.stringify({
                                    folder_id: selectedFolderId
                                })
                            });

                            const responseText = await response.text();

                            let result;

                            try {
                                result = JSON.parse(responseText);
                            } catch {
                                console.error('Filing response:', {
                                    status: response.status,
                                    url: response.url,
                                    redirected: response.redirected,
                                    body: responseText
                                });

                                throw new Error(
                                    `Server returned HTML instead of JSON (status ${response.status}). Check the browser Console.`
                                );
                            }

                            if (!response.ok) {
                                throw new Error(
                                    result.message ?? 'Unable to file document.'
                                );
                            }

                            closeModal();

                            alert(result.message ?? 'Document filed successfully.');

                            $('#filesTable').DataTable().ajax.reload(null, false);

                        } catch (error) {
                            alert(error.message);

                        } finally {
                            submitButton.disabled = !selectedFileUuid || !selectedFolderId;
                            submitButton.textContent = 'File Here';
                        }
                    });

                    
                    /*
                    |--------------------------------------------------------------------------
                    | Close
                    |--------------------------------------------------------------------------
                    */

                    function closeModal() {

                        modal.classList.add('hidden');
                        modal.classList.remove('flex');

                        selectedFileId = null;
                        selectedFolderId = null;
                    }

                    closeButton.addEventListener('click', closeModal);
                    cancelButton.addEventListener('click', closeModal);
            });
            
        </script>

    @endpush

    <div id="folderDestinationModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-3 sm:p-4"
         role="dialog" aria-modal="true" aria-labelledby="folder-modal-title">
        <div class="flex min-h-0 w-full max-w-xl flex-col overflow-hidden rounded-lg bg-white shadow-xl" style="max-height: calc(100dvh - 2rem);">
            {{-- Header --}}
            <div class="flex shrink-0 items-start justify-between gap-3
                        border-b px-4 py-4 sm:px-6">
                <div class="min-w-0 flex-1">
                    <h2 id="folder-modal-title" class="text-lg font-semibold">
                        File Document
                    </h2>

                    <p id="modal-file-reference" class="mt-1 break-words text-sm font-medium text-gray-700">
                    </p>

                    <p
                        id="modal-file-subject"
                        class="break-words text-sm text-gray-500"
                    ></p>
                </div>

                <button
                    type="button"
                    id="close-folder-modal"
                    class="shrink-0 text-2xl leading-none text-gray-400
                        hover:text-gray-600"
                    aria-label="Close"
                >
                    &times;
                </button>
            </div>

            {{-- Scrollable body --}}
            <div class="min-h-0 flex-1 overflow-y-auto px-4 py-5 sm:px-6">
                <p class="mb-2 text-sm font-medium">
                    Select Destination Folder
                </p>

                <div id="folder-list" class="min-w-0 rounded-md border">
                    @foreach ($folders as $folder)
                        <button
                            type="button"
                            class="folder-option flex w-full min-w-0 items-center
                                justify-between gap-3 border-b px-4 py-3
                                text-left last:border-b-0 hover:bg-gray-50"
                            data-folder-id="{{ $folder->id }}"
                            data-folder-uuid="{{ $folder->uuid }}"
                            data-folder-name="{{ $folder->name }}"
                        >
                            <span class="flex min-w-0 flex-1 items-start gap-3">
                                <span class="shrink-0" aria-hidden="true">📁</span>

                                <span
                                    class="min-w-0 whitespace-normal text-sm
                                        font-medium [overflow-wrap:anywhere]"
                                >
                                    {{ $folder->name }}
                                </span>
                            </span>

                            <span
                                class="shrink-0 text-gray-400"
                                aria-hidden="true"
                            >
                                &rsaquo;
                            </span>
                        </button>
                    @endforeach
                </div>

                <div
                    id="selected-folder-container"
                    class="mt-4 hidden rounded-md bg-gray-50 p-3"
                >
                    <span class="text-xs text-gray-500">
                        Destination
                    </span>

                    <div
                        id="selected-folder-name"
                        class="text-sm font-semibold [overflow-wrap:anywhere]"
                    ></div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="flex shrink-0 flex-wrap justify-end gap-3
                        border-t px-4 py-4 sm:px-6">
                <button
                    type="button"
                    id="cancel-folder-modal"
                    class="rounded-md border px-4 py-2 text-sm"
                >
                    Cancel
                </button>

                <button
                    type="button"
                    id="file-to-folder-button"
                    disabled
                    class="rounded-md bg-cyan-600 px-4 py-2 text-sm
                        font-medium text-white disabled:cursor-not-allowed
                        disabled:opacity-50"
                >
                    File Here
                </button>
            </div>
        </div>
    </div>
@endsection