@extends('reports.layouts.report')

@section('content')
    <table>
        <thead>
            <tr>
                <th>Month</th>
                <th>Total Collected</th>
            </tr>
        </thead>
        <tbody>
            @foreach($months as $month)
                <tr>
                    <td>{{ $month['month_name'] }}</td>
                    <td>{{ number_format($month['total'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="totals">Grand Total: {{ number_format($grandTotal, 2) }}</div>
@endsection
