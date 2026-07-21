@extends('reports.layouts.report')

@section('content')
    @if(empty($payments) || $payments->isEmpty())
        <div class="empty">No records match the selected filters.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Month/Year</th>
                    <th>Amount</th>
                    <th>Receipt No.</th>
                    <th>Date Recorded</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments as $payment)
                    <tr>
                        <td>{{ $payment['payment_month'] }}/{{ $payment['payment_year'] }}</td>
                        <td>{{ number_format($payment['amount'], 2) }}</td>
                        <td>{{ $payment['receipt_number'] ?? 'N/A' }}</td>
                        <td>{{ $payment['recorded_at'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="totals">Total Paid: {{ number_format($totalPaid, 2) }}</div>
    @endif
@endsection
