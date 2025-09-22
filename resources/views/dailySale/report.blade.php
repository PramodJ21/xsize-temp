@extends('layouts.report')
@section('reportCss')
    <style>
        .table>thead>tr>th {
            text-align: center;
            vertical-align: middle;
        }

        .printname {
            display: none;
        }

        .sticky1 {
            position: sticky !important;
            top: 0px;
            z-index: 3;
        }

        .brandname1 {
            position: sticky;
            left: 0px;
            z-index: 2;
            text-wrap: nowrap;
        }

        .brandname1.scrolled-horizontal {
            background-color: #ff6600;
        }

        .bc-black {
            border-color: black;
        }

        table {
            border-collapse: collapse;
            border-style: solid;
            border-color: black;
            color: black;
        }

        th {
            font-size: 12px;
            /* border-color: white; */
            background-color: black;
            color: black;

            padding: 3px !important;

        }

        tr {
            font-size: 12px;
            /* border-color: white; */
            background-color: black;
            color: black;
            padding: 3px !important;
        }

        td {
            font-family: Verdana, Arial, Helvetica, sans-serif;
            font-size: 12px;
            /* border-color: white; */
            color: black;
            padding: 3px !important;

        }

        .selected {
            background-color: tomato !important;
            font-weight: bold;
        }

        .xe1 {
            border-color: white !important;
        }

        .titlerow {
            display: flex !important;
        }

        .bg1 tr:hover td {
            background-color: darkgray;
            /* Change to desired hover color */
        }

        .bg1 tr:hover th {
            background-color: darkgray;
            /* Change to desired hover color */
        }


        .btn-group-xs>.btn,
        .btn-xs {
            padding: 1px 5px;
            font-size: 12px;
            line-height: 1.5;
            border-radius: 3px;
        }

        @media print {
            @page {
                size: Legal landscape;
                /*margin-left: 0cm;*/
            }

            .printname {
                display: block;
                display: flex;
                flex-direction: row-reverse;
            }

            html,
            body {
                display: block;
                margin: 0;
                font-family: arial;
                font-size: 12px;
                color: black;
            }

            .noprint {
                /* display: none; removes space , visibility: hidden; takes space */
                /*display: none;*/
                visibility: hidden;
            }

            .noprint2 {
                /* display: none; removes space , visibility: hidden; takes space */
                display: none;
            }

            .onlyprint {
                /*visibility: visible;*/
                display: block;
                color: black;
                font-size: 10px;
                border: none;
            }

            .sticky1 {
                position: static !important;

            }

            table {
                border-collapse: collapse;
                border-color: black;
                font-size: 25px !important;
            }

            th {
                background: black;
                color: black;
                border-color: black;
                padding: 2px 2px 2px 2px;
            }

            tr {
                background: black;
                color: black;
                border-color: black;
                padding: 2px 2px 2px 2px;
            }

            td {
                color: black;
                border-color: black;
                padding: 2px 2px 2px 2px;
            }

            .big-me {
                font-size: 15px;
                font-weight: bold;
            }

            .big-me2 {
                font-size: 20px;
                font-weight: bold;
            }

            .brandname1 {
                position: static !important;

            }

            .fsize1 {
                font-size: 20px !important;
            }

        }
    </style>
@endsection

@section('content')
    <table width="100%" border="1" style="margin-bottom: 5px;">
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
                        {{ date('d-M-Y', strtotime($Start_Date)) }} TO
                        {{ date('d-M-Y', strtotime($End_Date)) }}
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
            @foreach ($data as $item)
                <tr class="rowTr">
                    <td class="center-me">
                        {{ $item['Date'] }}
                    </td>
                    <td style="text-align: right;">
                        {{ number_format($item['TotalAmount'], 2) }}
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
    <script src="https://cdn.jsdelivr.net/npm/table2excel@1.0.4/dist/table2excel.min.js"></script>

    <script>
        function totaltr() {
            const rowTr = document.getElementsByClassName('rowTr');
            totalTR = document.getElementById('totalTR');

            // console.log(rowTr.length);
            if (rowTr.length != 0) {
                for (let j = 0; j < rowTr.length; j++) {
                    Total = 0;
                    for (let i = 1; i < rowTr[0].cells.length; i++) {
                        // console.log(i, j);
                        // console.log(rowTr[j].cells[i].innerText);
                        var cell = parseInt(rowTr[j].cells[i].innerText) || 0;
                        Total += cell;
                        // console.log(Total);
                    }
                }
            } else {
                Total = 0;
            }
            const newTh = document.createElement('th');
            newTh.textContent = Total.toFixed(2);
            newTh.style.textAlign = 'right';
            totalTR.appendChild(newTh);
        }
        totaltr();
        document.getElementById("export").addEventListener("click", () => {
            let table2excel = new Table2Excel();
            table2excel.export(document.querySelector("#myTable"), "<?= $Hotel_Name . '_(' . date('d-M-Y', strtotime($Start_Date)) . '|' . date('d-M-Y', strtotime($End_Date)) . ')' ?>");
        });

    </script>
@endsection