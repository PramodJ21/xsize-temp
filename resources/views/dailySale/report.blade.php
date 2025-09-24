@extends('layouts.report')
@section('reportCss')
<link rel="stylesheet" href="{{ asset('assets/css/report.css') }}">
@endsection

@section('content')
    <table width="100%" border="1" style="margin-top: 5px; margin-bottom: 5px;">
        <tbody>
            <tr>
                <td width="10%" class="center-me">
                    {{ date('l') }}<br>
                    {{ date('d-M-Y') }}
                </td>
                <td width="80%" class="center-me"><b>
                        {{ strtoupper($hotelName) . ' ( ' . $licenceNo . ' )' }}
                    </b></td>
                <td width="10%" class="center-me">USER<br>
                    {{ strtoupper($userName) }}
                </td>
            </tr>
            <tr>
                <td class="center-me">
                    {{ date('h:i:s a') }}
                </td>
                <td class="center-me"><b>DAILY SALE REPORT FROM
                        {{ date('d-M-Y', strtotime($startDate)) }} TO
                        {{ date('d-M-Y', strtotime($endDate)) }}
                    </b></td>
                <td class="center-me">
                    <a href="javascript: window.print();" style="display: inline;"><img
                            src="./repDailySale_out_files/printer.png"></a>
                    &nbsp;&nbsp;
                    {{--
                    <a href="javascript: showGraph();" style="display: inline;"><img
                            src="./repDailySale_out_files/graph.png"></a>
                    <span class="ms-2"><button class="btn btn-success  btn-xs printPageButton" id="export">Export To
                            Excel
                        </button>
                    </span>
                    --}}
                    <button id="export" class="btn btn-xs bg-transparent border-0"><img src="./img/excel (1).png"
                            style="width: 16px;"></button>
                </td>
            </tr>
        </tbody>
    </table>
    <table class="table table-sm table-hover table-bordered" id="myTable">
        <thead class="table-dark">
            <tr>
                <th>DATE</th>
                <th>SALE AMOUNT</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($Details as $item)
                <tr class="rowTr">
                    <td class="center-me">
                        {{ Carbon\Carbon::parse($item->date)->format('d-M-Y') }}
                    </td>
                    <td style="text-align: right;">
                        {{ number_format($item->TotalAmount, 2) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot class="table-dark">
            <tr id="totalTR">
                <th class="center-me">TOTAL</th>
            </tr>
        </tfoot>
    </table>
@endsection

@section('reportJs')
    <script>
    function totaltr() {
        const rowTr = document.getElementsByClassName('rowTr');
        const totalTR = document.getElementById('totalTR');
        let grandTotal = 0;

        if (rowTr.length != 0) {
            for (let j = 0; j < rowTr.length; j++) {
                for (let i = 1; i < rowTr[j].cells.length; i++) {
                    const cellValue = parseFloat(rowTr[j].cells[i].innerText) || 0;
                    grandTotal += cellValue;
                }
            }
        }

        const newTh = document.createElement('th');
        newTh.textContent = grandTotal.toFixed(2);
        newTh.style.textAlign = 'right';
        totalTR.appendChild(newTh);
    }

    totaltr();
</script>

@endsection