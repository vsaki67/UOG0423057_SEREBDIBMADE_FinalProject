<h1>Monthly Report</h1>
<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>Month</th>
            <th>Products Sold</th>
            <th>Revenue</th>
            <th>New Customers</th>
            <th>Profit</th>
        </tr>
    </thead>
    <tbody>
        @foreach($reportData as $report)
        <tr>
            <td>{{ $report['month'] }}</td>
            <td>{{ $report['products_sold'] }}</td>
            <td>Rs.{{ number_format($report['revenue']) }}</td>
            <td>{{ $report['new_customers'] }}</td>
            <td>Rs.{{ number_format($report['profit']) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
