@extends('layouts.report')
@section('reportCss')
    <link rel="stylesheet" href="{{ asset('assets/css/report.css') }}">
    <style>
        .table>:not(caption)>*>* {
            padding: .5rem .5rem;
            color: var(--bs-table-color-state, var(--bs-table-color-type, var(--bs-table-color)));
            background-color: var(--bs-table-bg);
            border-bottom-width: var(--bs-border-width);
            box-shadow: inset 0 0 0 9999px var(--bs-table-bg-state, var(--bs-table-bg-type, var(--bs-table-accent-bg)));
        }
    </style>
@endsection

@section('content')
    <table width="100%" border="1" style="margin-top: 5px; margin-bottom: 5px; background-color: white;">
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
                <td class="center-me"><b>DAILY SALE (BULK LTR) FROM
                        {{ date('d-M-Y', strtotime($startDate)) }} TO
                        {{ date('d-M-Y', strtotime($endDate)) }}
                    </b></td>

            </tr>
        </tbody>
    </table>
    <div class="row p-3 ">
        <table class="table table-bordered" id="myTable">
            <thead class="sticky1">
                <tr class="table-danger text-center">
                    <th colspan="21" class="text-start">
                        {{ strtoupper($hotelName) . ' ( ' . $hotelId . ' )' }}
                    </th>
                </tr>
                <tr class="table-danger text-center">
                    <th colspan="21" class="text-start">LICENCE NO:
                        {{ $licenceNo }}
                    </th>
                </tr>
                <tr class="table-danger text-center">
                    <th rowspan="2" class="brandname1">DATE</th>
                    <th colspan="4">SPIRIT (IND + IMP)</th>
                    <th colspan="4">WINE (IND + IMP)</th>
                    <th colspan="4">STRONG BEER (IND + IMP)</th>
                    <th colspan="4">MILD BEER (IND + IMP)</th>
                    <th colspan="4">COUNTRY LIQUOR</th>
                </tr>

                <tr class="table-danger" id="title">
                    @for ($i = 0; $i < 5; $i++)
                        <th>OP</th>
                        <th>RCD</th>
                        <th>SALE</th>
                        <th>CLOS</th>
                    @endfor

                </tr>

            </thead>
            <tbody>
                @foreach ($details as $day)
                    <tr>
                        <td class="brandname1">{{ $day['Start_Date'] }}</td>
                        @foreach ($typesMapping as $typeKey)
                            @foreach ($day[$typeKey] as $sub)
                                <td>{{ $sub['Total_Opening_Stock'] }}</td>
                                <td>{{ $sub['Total_Purchase_Ltr'] }}</td>
                                <td>{{ $sub['Total_Sale_Ltr'] }}</td>
                                <td>{{ $sub['Total_Closing_Stock'] }}</td>
                            @endforeach
                        @endforeach
                    </tr>
                @endforeach
                <tr class="table-danger">
                    <td class="brandname1">Total</td>
                    @php
                        $totalCols = count($typesMapping) * 4;
                    @endphp
                    @for ($i = 0; $i < $totalCols; $i++)
                        <td></td>
                    @endfor
                </tr>
            </tbody>
        </table>

    </div>
@endsection

@section('reportJs')
    <script>
        const brandname = document.querySelectorAll('.brandname1');

        window.addEventListener('scroll', () => {
            const scrollX = window.scrollX || window.pageXOffset;
            const threshold = 50;
            if (scrollX > threshold) {
                brandname.forEach(element => {
                    element.classList.add('scrolled-horizontal');
                });
            } else {
                brandname.forEach(element => {
                    element.classList.remove('scrolled-horizontal');
                });
            }
        });
        function calculateTotal() {
            var table = document.getElementById("myTable");
            var titleId = document.getElementById("title");
            // cl
            var totalRow = table.rows[table.rows.length - 1];
            for (var i = 1; i < totalRow.cells.length; i++) {
                title = titleId.cells[i - 1].innerText;
                var total = 0;
                if (title == 'OP') {
                    total = parseFloat(table.rows[4].cells[i].innerText);
                } else if (title == 'CLOS') {
                    total = parseFloat(table.rows[table.rows.length - 2].cells[i].innerText);
                } else {
                    for (var j = 4; j < table.rows.length; j++) {
                        total += parseFloat(table.rows[j].cells[i].innerText) || 0;
                    }
                }
                totalRow.cells[i].innerText = total.toFixed(2);
            }
        }
        // function calculateTotal() {
        //     var table = document.getElementById("myTable");

        //     var totalRow = table.rows[table.rows.length - 1];
        //     for (var i = 1; i < totalRow.cells.length; i++) {
        //         var total = 0;
        //         for (var j = 4; j < table.rows.length; j++) {
        //             total += parseFloat(table.rows[j].cells[i].innerText) || 0;
        //         }
        //         totalRow.cells[i].innerText = total.toFixed(2);
        //     }
        // }
        calculateTotal();
    </script>
    <script>
        function printdiv() {
            var newstr = document.getElementById("div_print").innerHTML;
            document.body.innerHTML = newstr;
            window.print(newstr);
            return false;
        }
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/table2excel@1.0.4/dist/table2excel.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/table2csv@1.1.6/dist/table2csv.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/table2txt@1.1.6/dist/table2txt.min.js"></script>
    <script>
        // document.getElementById("export").addEventListener("click", () => {
        //     let table2excel = new Table2Excel();
        //     table2excel.export(document.querySelector("#myTable"));
        // });
        // filename = '"<?= $hotelName . '_(' . date('d-M-Y', strtotime($startDate)) . '|' . date('d-M-Y', strtotime($endDate)) . ')' ?>"';
        document.getElementById("export").addEventListener("click", () => {
            let table2excel = new Table2Excel();
            table2excel.export(document.querySelector("#myTable"), "<?= $hotelName . '_(' . date('d-M-Y', strtotime($startDate)) . '|' . date('d-M-Y', strtotime($endDate)) . ')' ?>");
        });

        document.getElementById("csv").addEventListener("click", () => {
            let table2csv = new Table2CSV();
            table2csv.export(document.querySelector("#myTable"), "<?= $hotelName . '_(' . date('d-M-Y', strtotime($startDate)) . '|' . date('d-M-Y', strtotime($endDate)) . ')' ?>");
        });

        document.getElementById("text").addEventListener("click", () => {
            let table2txt = new Table2TXT();
            table2txt.export(document.querySelector("#myTable"), "<?= $hotelName . '_(' . date('d-M-Y', strtotime($startDate)) . '|' . date('d-M-Y', strtotime($endDate)) . ')' ?>");
        });

    </script>

@endsection