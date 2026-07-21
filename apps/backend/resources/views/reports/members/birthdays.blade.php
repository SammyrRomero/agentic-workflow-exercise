@extends('reports.layouts.report')

@section('content')
    @if(empty($members) || $members->isEmpty())
        <div class="empty">No records match the selected filters.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>PSCA Number</th>
                    <th>Birth Date</th>
                    <th>Contact</th>
                </tr>
            </thead>
            <tbody>
                @foreach($members as $member)
                    <tr>
                        <td>{{ $member['full_name'] }}</td>
                        <td>{{ $member['psca_number'] }}</td>
                        <td>{{ $member['birthdate'] }}</td>
                        <td>{{ $member['contact_number'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="totals">Total: {{ $members->count() }}</div>
    @endif
@endsection
