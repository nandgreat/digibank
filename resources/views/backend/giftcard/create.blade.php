@extends('backend.layouts.app')

@section('title')
{{ __('Create Gift Cards') }}
@endsection

@section('content')
<div class="main-content">
    <div class="page-title">
        <div class="container-fluid">
            <div class="row">
                <div class="col">
                    <div class="title-content">
                        <h2 class="title">{{ __('Create Gift Cards') }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <form action="{{ route('admin.giftcard.store') }}" method="post">
                    @csrf
                    <div class="site-card">
                        <div class="site-card-header">
                            <h4 class="title">{{ __('Gift Card Details') }}</h4>
                        </div>
                        <div class="site-card-body">
                            <div class="row">
                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
                                    <div class="site-input-groups">
                                        <label class="box-input-label">{{ __('Number of Cards') }}</label>
                                        <input type="number" name="count" class="box-input mb-0" value="{{ old('count', 1) }}" min="1" required />
                                    </div>
                                </div>

                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
                                    <div class="site-input-groups">
                                        <label class="box-input-label">{{ __('Value') }}</label>
                                        <input type="number" name="value" class="box-input mb-0" value="{{ old('value') }}" min="1" step="0.01" required />
                                    </div>
                                </div>

                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
                                    <div class="site-input-groups">
                                        <label class="box-input-label">{{ __('Currency') }}</label>
                                        <select name="currency" class="form-control form-select" required>
                                            <option value="" disabled selected>{{ __('Select Currency') }}</option>
                                            @foreach($currencies as $currency)
                                            <option value="{{ $currency->code }}" @selected(old('currency')==$currency->code)>{{ $currency->code }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
                                    <div class="site-input-groups">
                                        <label class="box-input-label">{{ __('Maximum Uses') }}</label>
                                        <input type="number" name="max_uses" class="box-input mb-0" value="{{ old('max_uses', 1) }}" min="1" />
                                    </div>
                                </div>

                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
                                    <div class="site-input-groups">
                                        <label class="box-input-label">{{ __('Code Length') }}</label>
                                        <input type="number" name="code_length" class="box-input mb-0" value="{{ old('code_length', 8) }}" min="4" max="32" />
                                    </div>
                                </div>

                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
                                    <div class="site-input-groups">
                                        <label class="box-input-label">{{ __('Character Type') }}</label>
                                        <select name="character_type" class="form-control form-select">
                                            <option value="" disabled selected>{{ __('Select Type') }}</option>
                                            <option value="alpha" @selected(old('character_type')=='alpha' )>{{ __('Alphabets Only') }}</option>
                                            <option value="numeric" @selected(old('character_type')=='numeric' )>{{ __('Numbers Only') }}</option>
                                            <option value="alphanumeric" @selected(old('character_type')=='alphanumeric' )>{{ __('Alphanumeric') }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-xl-4 col-lg-6 col-md-6 col-sm-6">
                                    <div class="site-input-groups">
                                        <label class="box-input-label">{{ __('Expiry Date') }}</label>
                                        <input type="date" name="expires_at" class="box-input mb-0" value="{{ old('expires_at') }}" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="action-btns">
                        <button type="submit" class="site-btn-sm primary-btn me-2">
                            <i data-lucide="gift"></i>
                            {{ __('Generate Gift Cards') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection