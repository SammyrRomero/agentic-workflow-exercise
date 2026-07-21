@extends('reports.layouts.report')

@section('content')
    @if(empty($types) || $types->isEmpty())
        <div class="empty">No records match the selected filters.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Benefit Type</th>
                    <th>Count</th>
                    <th>Total Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($types as $type)
                    <tr>
                        <td>{{ $type['benefit_type'] }}</td>
                        <td>{{ $type['count'] }}</td>
                        <td>{{ number_format($type['total'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="totals">Grand Total: {{ number_format($grandTotalAmount, 2) }} ({{ $grandTotalCount }} distributions)</div>
    @endif
@endsection
