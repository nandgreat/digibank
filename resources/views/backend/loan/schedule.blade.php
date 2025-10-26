@extends('backend.layouts.app')
@section('title')
{{ __('Loan Schedules') }}
@endsection
@section('content')
<div class="main-content">
    <div class="page-title">
        <div class="container-fluid">
            <div class="row">
                <div class="col">
                    <div class="title-content">
                        <h2 class="title">{{ __('Loan Schedules') }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-7" style="padding-left: 10px;">
        <div class="site-card-body">
            <form action="{{ route('admin.loan.schedule.update') }}" method="post">
                @csrf

                <div class="site-input-groups row">
                    @forelse($schedules as $schedule)
                    <div class="col-sm-4 col-label pt-0">{{ $schedule->name }}</div>
                    <div class="col-sm-8">
                        <div class="form-switch ps-0">
                            <div class="switch-field">
                                <input
                                    type="radio"
                                    id="active-{{$schedule->id}}"
                                    name="{{$schedule->name}}"
                                    value="1"
                                    @if($schedule->status) checked @endif
                                />
                                <label for="active-{{$schedule->id}}">{{ __('Enable') }}</label>
                                <input
                                    type="radio"
                                    id="disable-{{$schedule->id}}"
                                    name="{{$schedule->name}}"
                                    value="0"
                                    @if(!$schedule->status) checked @endif
                                />
                                <label for="disable-{{$schedule->id}}">{{ __('Disabled') }}</label>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center">{{ __('No Data Found!') }}</div>
                    @endforelse

                </div>

                <div class="row">
                    <div class="offset-sm-4 col-sm-8">
                        <button
                            type="submit"
                            class="site-btn-sm primary-btn w-100">
                            {{ __('Save Changes') }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection