@extends('layouts.report')
@section('reportCss')
<style>
    table {
    display: table;
    border-collapse: separate;
    box-sizing: border-box;
    text-indent: initial;
    unicode-bidi: isolate;
    border-spacing: 2px;
    border-color: gray;
}
tbody, tr, th, td {
        text-align: center;
        vertical-align: middle;
        border : 1px solid black;
    }
    th{
        font-weight: bold;
        color: #000;
    }
</style>
@endsection
@section('content')
<body cz-shortcut-listen="true" class="p-2">
    @foreach ($tables as $key => $title)
    <table border="1" width="100%">
        <tbody>
            <tr>
                <th colspan="7">{!! $title !!}</th>
            </tr>
            <tr>
                <th>Sr No</th>
                <th>Name</th>
                <th>Month</th>
                <th>Opening Balance</th>
                <th>Purchase</th>
                <th>Sales</th>
                <th>Closing Balance</th>
            </tr>
            <tr>
                <td align="center">1</td>
                <td>{{  $hotelName }}</td>
              <td align="center">{{ \Carbon\Carbon::create()->month((int)$month)->format('F') }}</td>


                <td align="center">{{  $response[$key]['Total_Opening_Stock'] ?? "0.00" }}</td>
                <td align="center">{{  $response[$key]['Total_Purchase_Ltr'] ?? "0.00" }}</td>
                <td align="center">{{  $response[$key]['Total_Sale_Ltr'] ?? "0.00" }}</td>
                <td align="center">{{  $response[$key]['Total_Closing_Stock'] ?? "0.00" }}</td>
            </tr>
        </tbody>
    </table>
    <br>
    <br>
    @endforeach
@endsection
