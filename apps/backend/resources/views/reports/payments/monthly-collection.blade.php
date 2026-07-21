@extends('reports.layouts.report')

@section('content')
    @if(empty($payments) || $payments->isEmpty())
        <div class="empty">No records match the selected filters.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Member Name</th>
                    <th>PSCA Number</th>
                    <th>Amount</th>
                    <th>Receipt No.</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                    <tr>
                        <td>{{ $payment['member_name'] }}</td>
                        <td>{{ $payment['psca_number'] }}</td>
                        <td>{{ number_format($payment['amount'], 2) }}</td>
                        <td>{{ $payment['receipt_number'] ?? 'N/A' }}</td>
                        <td>{{ $payment['recorded_at'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="totals">Total Collected: {{ number_format($totalCollected, 2) }}</div>
    @endif
@endsection
