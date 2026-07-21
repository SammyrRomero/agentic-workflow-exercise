@extends('reports.layouts.report')

@section('content')
    @if(empty($benefits) || $benefits->isEmpty())
        <div class="empty">No records match the selected filters.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Member Name</th>
                    <th>PSCA Number</th>
                    <th>Benefit Type</th>
                    <th>Amount</th>
                    <th>Release Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($benefits as $benefit)
                    <tr>
                        <td>{{ $benefit['member_name'] }}</td>
                        <td>{{ $benefit['psca_number'] }}</td>
                        <td>{{ $benefit['benefit_type'] }}</td>
                        <td>{{ $benefit['amount'] !== null ? number_format($benefit['amount'], 2) : 'N/A' }}</td>
                        <td>{{ $benefit['release_date'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="totals">Total Benefits Released: {{ number_format($benefits->sum('amount'), 2) }}</div>
    @endif
@endsection
