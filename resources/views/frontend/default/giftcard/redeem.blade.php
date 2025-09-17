@extends('frontend::layouts.user')

@section('title')
{{ __('Redeem Gift Card') }}
@endsection

@section('content')
<div class="row">
    <div class="col-xl-12 col-lg-12 col-md-12 col-12">
        <div class="site-card">
            <div class="site-card-header">
                <div class="title">{{ __('Redeem Gift Card') }}</div>
                <div class="card-header-links">
                    <a href="javascript:void(0)" class="card-header-link">
                        <i data-lucide="gift"></i>{{ __('Fund your wallet with a gift card') }}
                    </a>
                </div>
            </div>

            <form action="{{ route('user.giftcard.redeem.post') }}" method="POST">
                @csrf
                <div class="site-card-body">
                    <div class="step-details-form">
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="inputs">
                                    <label for="code" class="input-label">
                                        {{ __('Gift Card Code') }}
                                        <span class="required">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="code" name="code"
                                            placeholder="{{ __('Enter your gift card code') }}" required>
                                    </div>
                                    <div class="input-info-text">
                                        {{ __('Enter the gift card code you received to fund your wallet.') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button
                        @if (auth()->user()->passcode !== null && setting('fund_transfer_passcode_status'))
                        type="button" data-bs-toggle="modal" data-bs-target="#passcode"
                        @else
                        type="submit"
                        @endif
                        class="site-btn polis-btn">
                        <i data-lucide="check-circle"></i> {{ __('Redeem Gift Card') }}
                    </button>
                </div>

                {{-- Passcode confirmation modal --}}
                @if (auth()->user()->passcode !== null && setting('fund_transfer_passcode_status'))
                <div class="modal fade" id="passcode" tabindex="-1" aria-labelledby="passcodeModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-centered">
                        <div class="modal-content site-table-modal">
                            <div class="modal-body popup-body">
                                <button type="button" class="modal-btn-close" data-bs-dismiss="modal"
                                    aria-label="Close">
                                    <i data-lucide="x"></i>
                                </button>
                                <div class="popup-body-text">
                                    <div class="title">{{ __('Confirm Your Passcode') }}</div>
                                    <div class="step-details-form">
                                        <div class="row">
                                            <div class="col-xl-12 col-lg-12 col-md-12">
                                                <div class="inputs">
                                                    <label for="passcode" class="input-label">
                                                        {{ __('Passcode') }}<span class="required">*</span>
                                                    </label>
                                                    <input type="password" class="box-input" name="passcode" required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="action-btns">
                                        <button type="submit" class="site-btn-sm primary-btn me-2">
                                            <i data-lucide="check"></i>
                                            {{ __('Confirm') }}
                                        </button>
                                        <button type="button" class="site-btn-sm red-btn" data-bs-dismiss="modal"
                                            aria-label="Close">
                                            <i data-lucide="x"></i>
                                            {{ __('Close') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection