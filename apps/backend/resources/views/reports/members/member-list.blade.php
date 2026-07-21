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
                    <th>PhilSys #</th>
                    <th>RRN</th>
                    <th>Status</th>
                    <th>Birth Date</th>
                    <th>Contact</th>
                    <th>Gender</th>
                    <th>Age</th>
                </tr>
            </thead>
            <tbody>
                @foreach($members as $member)
                    <tr>
                        <td>{{ $member['full_name'] }}</td>
                        <td>{{ $member['psca_number'] }}</td>
                        <td>{{ $member['philsys_number'] ?? '—' }}</td>
                        <td>{{ $member['rrn'] ?? '—' }}</td>
                        <td>{{ ucfirst($member['status']) }}</td>
                        <td>{{ $member['birthdate'] }}</td>
                        <td>{{ $member['contact_number'] }}</td>
                        <td>{{ $member['gender'] }}</td>
                        <td>{{ $member['age'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="totals">Total Members: {{ $members->count() }}</div>
    @endif
@endsection
