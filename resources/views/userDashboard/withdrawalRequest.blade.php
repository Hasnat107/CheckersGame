@extends('userDashboard.layouts.main')

@section('content')
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <!-- start page title -->
            <div class="row">
                <h3>In Order to withdraw funds you need to have a PayPal account</h3>
                <p>Your Current Balance is ${{ $user->balance }}</p>

                <div class="row my-4">
                    <div>
                        <h5 class="font-size-16 mb-4">Previous Withdrawal Requests</h5>
                        <div class="table-responsive">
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
                                        <td>
                                            @if($withdrawl->status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                            @elseif($withdrawl->status === 'completed')
                                            <span class="badge bg-success">Completed</span>
                                            @elseif($withdrawl->status === 'failed')
                                            <span class="badge bg-danger">Failed</span>
                                            @else
                                            <span class="badge bg-secondary">{{ ucfirst($withdrawl->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('user.withdrawalRequestDelete', $withdrawl->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete and clear this request?');">
                                                @csrf
                                                @method('DELETE') <!-- Ensure DELETE method is used -->
                                                <button type="submit" class="btn btn-danger">Delete & Clear</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <form method="POST" action="{{ route('user.withdrawalRequestPost') }}" id="web-form" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="exampleInputEmail1">Withdraw Amount</label>
                            <input type="text" value="" name="amount" class="form-control" placeholder="Enter Withdraw Amount">
                            @error('amount')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="exampleInputEmail1">Paypal Email</label>
                            <input type="text" name="paypal_email" class="form-control" placeholder="Enter PayPal Email">
                            @error('paypal_email')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="fee-acknowledgment" name="fee_acknowledgment" required>
                                <label class="form-check-label text-danger" for="fee-acknowledgment">
                                    Due to PayPal required fees I acknowledge there will be a very slight reduced amount of my earnings.
                                </label>
                            </div>
                            @error('fee_acknowledgment')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="continue-btn mt-4">
                            <a href="javascript:void(0)" class="btn btn-danger" id="sub-btn">Withdraw</a>
                        </div>
                    </form>
                </div>
            </div>
            <!-- end page title -->
        </div> <!-- container-fluid -->
    </div>
</div>
@endsection

@push('js')
<script>
    $(document).ready(function() {
        @if(session('success'))
        $('#success-message').removeClass('d-none').fadeIn().delay(3000).fadeOut();
        @endif

        @if(session('error'))
        $('#error-message').removeClass('d-none').fadeIn().delay(3000).fadeOut();
        @endif

        $('#sub-btn').click(function(event) {
            var withdrawlAmount = $('[name="amount"]').val();
            var userBalance = {
                {
                    auth() - > user() - > balance
                }
            };
            var paypalEmail = $('[name="paypal_email"]').val();
            var feeAcknowledgment = $('#fee-acknowledgment').is(':checked');

            if (!withdrawlAmount || withdrawlAmount <= 0) {
                alert('Please enter a valid withdrawal amount!');
                event.preventDefault();
                return false;
            }

            if (!paypalEmail) {
                alert('Please enter your PayPal email!');
                event.preventDefault();
                return false;
            }

            if (!feeAcknowledgment) {
                alert('Please acknowledge the PayPal fee terms!');
                event.preventDefault();
                return false;
            }

            if (parseFloat(withdrawlAmount) > userBalance) {
                alert('Insufficient balance! Your current balance is $' + userBalance.toFixed(2));
                event.preventDefault();
                return false;
            }

            $('#web-form').submit();
        });
    });
</script>
@endpush