@extends('backend.layouts.app')

@section('title')
{{ __('Gift Card Details') }}
@endsection

@section('content')
<div class="main-content">
    <div class="page-title">
        <div class="container-fluid">
            <div class="row">
                <div class="col">
                    <div class="title-content">
                        <h2 class="title">{{ __('Gift Card Details') }}</h2>
                    </div>
                </div>
                <div class="col text-end">
                    <a href="{{ route('admin.giftcard.index') }}" class="site-btn-sm secondary-btn">
                        <i data-lucide="arrow-left"></i> {{ __('Back to List') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Gift Card Info -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="site-card">
                    <div class="site-card-header">
                        <h4 class="title">{{ __('Gift Card Information') }}</h4>
                    </div>
                    <div class="site-card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <p><strong>{{ __('Code:') }}</strong> {{ $giftcard->code }}</p>
                                <p><strong>{{ __('Currency:') }}</strong> {{ $giftcard->currency->code ?? $giftcard->currency }}</p>
                                <p><strong>{{ __('Value:') }}</strong> {{ number_format($giftcard->value, 2) }}</p>
                            </div>
                            <div class="col-md-4">
                                <p><strong>{{ __('Max Uses:') }}</strong> {{ $giftcard->max_uses }}</p>
                                <p><strong>{{ __('Times Used:') }}</strong> {{ $giftcard->times_used }}</p>
                                <p><strong>{{ __('Status:') }}</strong>
                                    @if ($giftcard->status === 'active')
                                    <span class="site-badge success">{{ __('Active') }}</span>
                                    @elseif ($giftcard->status === 'used')
                                    <span class="site-badge danger">{{ __('Used') }}</span>
                                    @elseif ($giftcard->status === 'expired')
                                    <span class="site-badge warning">{{ __('Expired') }}</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-4">
                                <p><strong>{{ __('Created At:') }}</strong> {{ $giftcard->created_at->format('j, M, Y H:i a') }}</p>
                                <p><strong>{{ __('Expires At:') }}</strong> {{ $giftcard->expires_at ? $giftcard->expires_at->format('Y-m-d H:i') : '-' }}</p>
                                <p><strong>{{ __('Batch ID:') }}</strong> {{ $giftcard->batch_id ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gift Card Usages -->
        <div class="row mt-4">
            <div class="col-xl-12">
                <div class="site-card">
                    <div class="site-card-header">
                        <h4 class="title">{{ __('Usage History') }}</h4>
                    </div>
                    <div class="site-card-body">
                        <div class="site-table table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>{{ __('User') }}</th>
                                        <th>{{ __('Amount') }}</th>
                                        <th>{{ __('Used At') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($giftcard->usages as $usage)
                                    <tr>
                                        <td>{{ $usage->user->first_name ?? __('Unknown User') }} {{ $usage->user->last_name ?? __('Unknown User') }}</td>
                                        <td>{{ number_format($usage->amount, 2) }}</td>
                                        <td>{{ $usage->used_at }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center">{{ __('No usage history found!') }}</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection