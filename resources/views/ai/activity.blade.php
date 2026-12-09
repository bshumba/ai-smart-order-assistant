@extends('layouts.app')

@section('title', 'Extraction Activity')

@section('content')
    <x-page-header title="Extraction Activity" description="Inspect extraction outcomes, provider usage and fallback reasons when activity tracking becomes available." />
    <x-future-notice>Extraction activity tracking is in development.</x-future-notice>

    @php
        $outcomes = [
            'success' => ['Successful extraction', 'success'],
            'incomplete' => ['Incomplete customer message', 'warning'],
            'quota' => ['Quota exhausted', 'warning'],
            'unavailable' => ['Provider unavailable', 'error'],
            'invalid_response' => ['Invalid response', 'error'],
            'rule_based' => ['Rule-based fallback', 'neutral'],
            'manual' => ['Manual entry', 'neutral'],
        ];
        $columns = [
            'date_time' => 'Date and time',
            'method' => 'Extraction method',
            'provider' => 'AI provider',
            'model' => 'Model',
            'outcome' => 'Outcome',
            'duration_ms' => 'Duration',
            'token_usage' => 'Token usage',
            'fallback_reason' => 'Fallback reason',
            'quotation_reference' => 'Quotation reference',
        ];
    @endphp

    <div class="surface table-surface activity-table" tabindex="0" role="region" aria-label="Extraction activity records">
        <table class="data-table responsive-table" aria-label="Extraction activity" role="table">
            <thead role="rowgroup">
                <tr role="row">
                    @foreach ($columns as $label)<th scope="col" role="columnheader">{{ $label }}</th>@endforeach
                </tr>
            </thead>
            <tbody role="rowgroup">
                @forelse ($activities ?? [] as $activity)
                    <tr role="row">
                        @foreach ($columns as $key => $label)
                            @php($value = data_get($activity, $key))
                            <td role="cell" data-label="{{ $label }}">
                                @if ($key === 'outcome' && isset($outcomes[$value]))
                                    <span class="badge badge-{{ $outcomes[$value][1] }}">{{ $outcomes[$value][0] }}</span>
                                @elseif ($key === 'duration_ms' && $value !== null)
                                    {{ $value }} ms
                                @else
                                    {{ $value ?? '—' }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr role="row"><td role="cell" colspan="9">There are no extraction records to display.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <section class="surface panel-body overview-section">
        <h2 class="section-heading">Planned outcome states</h2>
        <ul class="outcome-list">
            @foreach ($outcomes as [$label, $tone])
                <li><span class="badge badge-{{ $tone }}"><span class="badge-dot" aria-hidden="true"></span>{{ $label }}</span></li>
            @endforeach
        </ul>
    </section>
@endsection
