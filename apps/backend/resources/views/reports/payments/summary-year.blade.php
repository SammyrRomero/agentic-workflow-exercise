@extends('reports.layouts.report')

@section('content')
    @if(empty($years) || $years->isEmpty())
        <div class="empty">No records match the selected filters.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Year</th>
                    <th>Total Collected</th>
                </tr>
            </thead>
            <tbody>
                @foreach($years as $year)
                    <tr>
                        <td>{{ $year['year'] }}</td>
                        <td>{{ number_format($year['total'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="totals">Grand Total: {{ number_format($grandTotal, 2) }}</div>
    @endif
@endsection
