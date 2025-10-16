@extends('admin.layouts.main')

@section('content')
@push('css')
<style>
    .dropdown-menu {
        top: -100% !important;
        /* Move above the toggle */
        left: auto !important;
        /* Reset left alignment */
        right: 0 !important;
        /* Align to the right of the toggle */
        transform: translateY(-10px) !important;
        /* Fine-tune vertical position */
        min-width: 5rem !important;
    }

    .dropdown .dropdown-toggle {
        display: inline-block;
        /* Ensure proper inline behavior */
        padding: 0.25rem 0.5rem;
        /* Adjust padding for better click area */
        min-width: 5rem !important;
    }

    .dropdown-menu .dropdown-item {
        padding: 0.25rem 1rem;
        /* Ensure consistent padding in dropdown items */
        font-size: 6px !important;
        min-width: 5rem !important;
    }

    .dropdown-menu .btn {
        text-align: left;
        /* Align text to left for consistency */
        font-size: 6px !important;
    }
</style>
@endpush

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">Withdrawal Requests Section</h4>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row mb-4">
                <div class="col-xl-12">
                    <div class="card mb-0">
                        <!-- Nav tabs -->
                        <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#about" role="tab">
                                    <i class="bx bx-user-circle font-size-20"></i>
                                    <span class="d-none d-sm-block">Withdrawal Requests</span>
                                </a>
                            </li>
                        </ul>
                        <!-- Tab content -->
                        <div class="tab-content p-4">
                            <div class="tab-pane active" id="about" role="tabpanel">
                                <div class="row">
                                    <div>
                                        <h5 class="font-size-16 mb-4">Requests</h5>
                                        <div class="table-responsive overflow-visible">
                                            <table class="table table-nowrap table-hover mb-0">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">#</th>
                                                        <th scope="col">User</th>
                                                        <th scope="col">Paypal Email</th>
                                                        <th scope="col">Requested Amount</th>
                                                        <th scope="col">Status</th>
                                                        <th scope="col" style="width: 120px;">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @php
                                                    $i = 1; // Start from 1 to show row number starting from 1
                                                    @endphp
                                                    @foreach($withdrawls as $withdrawl)
                                                    <tr>
                                                        <th scope="row">{{ $i++ }}</th>
                                                        <td>{{ isset($withdrawl->user) ? $withdrawl->user->name : '' }}</td>
                                                        <td>{{ $withdrawl->paypal_email ?? '' }}</td>
                                                        <td>{{ $withdrawl->amount ?? '' }}</td>
                                                        <td>{{ $withdrawl->status ?? '' }}</td>
                                                        <td>
                                                            <div class="btn-group dropup">
                                                                <a class="text-muted dropdown-toggle px-2" href="#" role="button" data-bs-toggle="dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    <i class="bx bx-dots-vertical-rounded"></i>
                                                                </a>
                                                                <div class="dropdown-menu dropdown-menu-end">
                                                                    <!-- Accept Action -->
                                                                    @if($withdrawl->status === 'pending')
                                                                    <form action="{{ route('admin.withdrawalRequestAccept', $withdrawl->id) }}" method="POST" style="display:inline;" class="accept-form">
                                                                        @csrf
                                                                        @method('POST')
                                                                        <button type="submit" class="dropdown-item btn btn-success font-size-12 accept-btn">Accept</button>
                                                                    </form>
                                                                    @else
                                                                    <button type="button" class="dropdown-item btn btn-secondary font-size-12" disabled>
                                                                        {{ ucfirst($withdrawl->status) }}
                                                                    </button>
                                                                    @endif

                                                                    <!-- Edit Action -->
                                                                    <button type="button" class="dropdown-item btn btn-primary font-size-12" data-bs-toggle="modal" data-bs-target="#editModal-{{ $withdrawl->id }}">
                                                                        Edit
                                                                    </button>

                                                                    <!-- Delete Action -->
                                                                    <form action="{{ route('admin.withdrawalRequestDelete', $withdrawl->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this request?');">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="dropdown-item btn btn-danger font-size-12">Delete</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <!-- Modal for editing withdrawal status -->
                                                    <div class="modal fade" id="editModal-{{ $withdrawl->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalLabel">Edit Withdrawal Status</h5>
                                                                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">&times;</span>
                                                                    </button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <form action="{{ route('admin.withdrawalRequestUpdate', $withdrawl->id) }}" method="POST" id="editForm-{{ $withdrawl->id }}">
                                                                        @csrf
                                                                        <select class="form-control" name="status">
                                                                            <option value="pending" {{ $withdrawl->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                            <option value="completed" {{ $withdrawl->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                                                            <option value="failed" {{ $withdrawl->status == 'failed' ? 'selected' : '' }}>Failed</option>
                                                                        </select>
                                                                    </form>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                    <button type="submit" form="editForm-{{ $withdrawl->id }}" class="btn btn-primary">Save changes</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- end row -->
    </div> <!-- container-fluid -->
</div>
<!-- End Page-content -->
<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <script>
                    document.write(new Date().getFullYear())
                </script>2024 © C4Checkers.
            </div>
        </div>
    </div>
</footer>
</div>
@push('js')
<script>
    $(document).ready(function() {
        // Prevent multiple form submissions
        $('.accept-form').on('submit', function(e) {
            var $form = $(this);
            var $btn = $form.find('.accept-btn');

            // Check if already submitting
            if ($form.data('submitting') === true) {
                e.preventDefault();
                return false;
            }

            // Mark as submitting
            $form.data('submitting', true);

            // Disable button and change text
            $btn.prop('disabled', true);
            $btn.html('<i class="bx bx-loader bx-spin"></i> Processing...');

            return true;
        });
    });
</script>
@endpush
@endsection