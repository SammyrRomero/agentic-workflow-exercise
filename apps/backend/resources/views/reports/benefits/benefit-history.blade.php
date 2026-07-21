@extends('reports.layouts.report')

@section('content')
    @if(empty($benefits) || $benefits->isEmpty())
        <div class="empty">No records match the selected filters.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Benefit Type</th>
                    <th>Amount</th>
                    <th>Release Date</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach($benefits as $benefit)
                    <tr>
                        <td>{{ $benefit['benefit_type'] }}</td>
                        <td>{{ $benefit['amount'] !== null ? number_format($benefit['amount'], 2) : 'N/A' }}</td>
                        <td>{{ $benefit['release_date'] }}</td>
                        <td>{{ $benefit['remarks'] ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="totals">Total Benefits Received: {{ number_format($benefits->sum('amount'), 2) }}</div>
    @endif
@endsection
