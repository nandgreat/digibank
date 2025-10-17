@extends('backend.layouts.app')

@section('title')
{{ $title }}
@endsection

@section('content')
<div class="main-content">
    <div class="page-title">
        <div class="container-fluid">
            <div class="row">
                <div class="col">
                    <div class="title-content">
                        <h2 class="title">{{ $title }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-12">
                <div class="site-table table-responsive">
                    <form action="{{ request()->url() }}" method="get">
                        <div class="table-filter">
                            <div class="filter">
                                <div class="search">
                                    <input type="text" id="search" name="query" value="{{ request('query') }}"
                                        placeholder="{{ __('Search Gift Cards...') }}" />
                                </div>
                                <select name="currency" class="form-select form-select-sm">
                                    <option value="">{{ __('Filter by Currency') }}</option>
                                    @foreach($currencies as $currency)
                                    <option value="{{ $currency->id }}" @selected(request('currency')==$currency->id)>
                                        {{ $currency->code }}
                                    </option>
                                    @endforeach
                                </select>

                                <select name="status" class="form-select form-select-sm">
                                    <option value="">{{ __('Filter by Status') }}</option>
                                    <option value="active" @selected(request('status')=='active' )>{{ __('Active') }}</option>
                                    <option value="used" @selected(request('status')=='used' )>{{ __('Used') }}</option>
                                    <option value="expired" @selected(request('status')=='expired' )>{{ __('Expired') }}</option>
                                    <option value="disabled" @selected(request('status')=='disabled' )>{{ __('Disabled') }}</option>
                                </select>

                                <button type="submit" class="apply-btn">
                                    <i data-lucide="search"></i>{{ __('Search') }}
                                </button>


                            </div>

                            <a href="{{ request()->fullUrlWithQuery(['export' => 'excel']) }}"
                                class="btn btn-success">
                                <i data-lucide="download"></i> Export to Excel
                            </a>
                            <!-- <a href="{{ route('user.transactions.export.csv', $queries) }}" class="card-header-link"><i
                                    data-lucide="file-down"></i>{{ __('Export As CSV') }}</a> -->
                        </div>
                    </form>

                    <table class="table">
                        <thead>
                            <tr>
                                @include('backend.filter.th', ['label' => 'Code', 'field' => 'code'])
                                @include('backend.filter.th', ['label' => 'Value', 'field' => 'value'])
                                <th>{{ __('Currency') }}</th>
                                @include('backend.filter.th', ['label' => 'Max Uses', 'field' => 'max_uses'])
                                <th>{{ __('Used') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Expires At') }}</th>
                                <th>{{ __('Created At') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($giftcards as $card)
                            <tr>
                                <td>{{ Str::limit($card->code, 20) }}</td>
                                <td>{{ $card->value }}</td>
                                <td>{{ $card->currency->code }}</td>
                                <td>{{ $card->max_uses ?? 1 }}</td>
                                <td>{{ $card->times_used ?? 0 }}</td>
                                <td>
                                    @php $status = strtolower($card->status->value ?? ''); @endphp

                                    @if ($status == 'expired')
                                    <div class="site-badge danger"> {{ $status }}</div>
                                    @elseif ($status == 'used')
                                    <div class="site-badge warning"> {{ $card->status }}</div>
                                    @elseif ($status == 'disabled')
                                    <div class="site-badge danger"> {{ $card->status }}</div>
                                    @else
                                    <div class="site-badge success"> {{ ucfirst($card->status) }}</div>
                                    @endif
                                </td>

                                <td>{{ $card->expires_at != null ? \Carbon\Carbon::parse($card->expires_at)->format('j, M, Y') : __('No Expiry') }}</td>
                                <td>{{ $card->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <div class="action-btns">
                                        <a href="{{ route('admin.giftcard.show', $card->id) }}"
                                            class="site-btn-sm info-btn">
                                            <i data-lucide="eye"></i>
                                        </a>
                                        <button type="button"
                                            class="site-btn-sm danger-btn"
                                            data-id="{{ $card->id }}"
                                            data-code="{{ $card->code }}"
                                            id="deleteModal">
                                            <i data-lucide="trash-2"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <td colspan="9" class="text-center">{{ __('No Gift Cards Found!') }}</td>
                            @endforelse
                        </tbody>
                    </table>

                    {{ $giftcards->links('backend.include.__pagination') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Edit Level -->
    @include('backend.giftcard.include.__delete_giftcard')
</div>
@endsection

@section('script')
<script>
    (function($) {
        "use strict";

        // Delete confirmation modal
        $('body').on('click', '#deleteModal', function() {
            var id = $(this).data('id');
            var code = $(this).data('code');

            console.log(code, "giftcard code");


            // $('#data-name').html(code);
            var url = '{{ route("admin.giftcard.delete", ":id") }}';
            url = url.replace(':id', id);
            $('#deleteForm').attr('action', url);
            $('#deleteGiftcard').modal('toggle')
        });

    })(jQuery);
</script>
@endsection