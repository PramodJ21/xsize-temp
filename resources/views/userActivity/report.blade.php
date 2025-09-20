@extends('layouts.report')


@section('reportCss')
    <style>
        .table>thead>tr>th {
            text-align: center;
            vertical-align: middle;
        }
        {{-- 
        /* @media print {
            .printPageButton {
                display: none;
            }
        } */
            --}}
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
    <div class="row d-flex justify-content-between mt-3 bg-white p-1" style="border: 1px solid #000; margin: 1px; ">
        <div class="col-md-2 text-center">
            {{ Carbon\Carbon::now()->format('l') }}<br>
            {{ Carbon\Carbon::now()->format('d-M-Y') }}<br>
            {{ Carbon\Carbon::now()->format('h:i:s a') }}<br>
        </div>
        <div class="col-md-8 text-center">
            <h6>

                <?php echo strtoupper(session('hotelName')) ?><br>
            </h6>
            <h6>
                USER ACTIVITIES REPORT [{{ strtoupper($user->name) }}] FROM {{ $startDate->format('d-M-Y') }} TO {{ $endDate->format('d-M-Y') }}
            </h6>

        </div>
        <div class="col-md-2 text-center">
            {{ strtoupper($user->userType) }}<br>
            {{ strtoupper($user->name) }}<br>
            <div class="noprint">
                <span><button class="btn btn-primary btn-xs printPageButton noprint" onclick="printdiv()">Print</button>
            </div>
        </div>
        {{--
        <div class="col-4 d-flex justify-content-between align-items-center">
            <div class="text-end noprint">
                <span><button class="btn btn-primary btn-xs printPageButton noprint" onclick="printdiv()">Print</button>
            </div>
        </div>
        --}}
    </div>
    <div class="row" style="margin: 1px;">
            <table class="table table-bordered border-dark border-1" id="myTable">
                <thead class="sticky1">
                    <tr class="table-danger text-center bc-black" id="TypeTR">
                        <th rowspan="2" valign="center">SR NO</th>
                        <th rowspan="2" valign="center">DATE</th>
                        <th rowspan="2">COMPANY</th>
                        <th colspan="2">PURCHASE</th>
                        <th colspan="2">SALE</th>
                    </tr>
                    <tr class="table-danger text-center bc-black" id="TypeTR">
                        <th>ID</th>
                        <th>WEIGHT</th>
                        <th>ID</th>
                        <th>WEIGHT</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($activities as $key => $data)
                        <tr class="bc-black data" id="Data">
                            <td class="text-center">{{$key +1}}</td>
                            <td class="text-center">{{$data['Modify_On'];}}</td>
                            <td class="text-left"> {{strtoupper($data['Hotel_Name']);}}</td>
                            <td class="text-center">{{($data['Type'] == 'Purchase') ? $data['ID'] : ''}}</td>
                            <td class="text-center">{{($data['Type'] == 'Purchase') ? $data['weight'] : ''}}</td>
                            <td class="text-center">{{($data['Type'] == 'Sale') ? $data['ID'] : ''}}</td>
                            <td class="text-center">{{($data['Type'] == 'Sale') ? $data['weight'] : ''}}</td>
                        </tr>

                    @endforeach
                    <tr id="totalRow" class="bc-black">
                        <th class="brandname1"></th>
                        <th></th>
                        <th class="text-left">TOTAL</th>
                        <th class="text-center"></th>
                        <th class="text-center"></th>
                        <th class="text-center"></th>
                        <th class="text-center"></th>
                    </tr>
                </tbody>
            </table>
    </div>
@endsection

@section('reportJs')

    <script>
        calculate()
        function calculate() {
            var DataTr = document.getElementById("Data");
            var table = document.getElementById("myTable");
            var totalRow = table.rows[table.rows.length - 1];
            for (var i = 3; i <= totalRow.cells.length - 1; i++) {
                var total = 0;
                for (var j = 2; j < table.rows.length - 1; j++) {
                    console.log(table.rows[j].cells[i]);
                    if (i == 3 || i == 5) {
                        total += (table.rows[j].cells[i].innerText !== '') ? 1 : 0;
                    } else {
                        total += parseInt(table.rows[j].cells[i].innerText) || 0;
                    }
                }
                totalRow.cells[i].innerText = total;
            }

        }
        function calculateTotal() {
            var table = document.getElementById("myTable");
            var totalRow = table.rows[table.rows.length - 1];

            for (var i = 2; i <= totalRow.cells.length - 1; i++) {
                var total = 0;
                for (var j = 3; j < table.rows.length - 1; j++) {
                    total += parseFloat(table.rows[j].cells[i].innerText) || 0;
                }
                totalRow.cells[i].innerText = total.toFixed(2);
            }
        }
        // calculateTotal();

        function printdiv() {
            var newstr = document.getElementById("div_print").innerHTML;
            console.log(newstr);
            document.body.innerHTML = newstr;
            window.print(newstr);
            return false;
        }
        document.getElementById("export").addEventListener("click", () => {
            let table2excel = new Table2Excel();
            table2excel.export(document.querySelector("#myTable"));
        });
    </script>

    <script>
        TypeTR = document.getElementById('TypeTR');
        QualityTR = document.getElementById('QualityTR');
        SizeTR = document.getElementById('SizeTR');
        TR = document.getElementById('totalRow');
        row = document.getElementsByClassName('data');

        c = 2;
        TypeTR.querySelectorAll('th').forEach((main, index) => {
            if (index >= 2 && main.style.display != 'none') {

                QualityTR.querySelectorAll('th').forEach(item => {
                    MclSpan = main.colSpan;

                    const itemText = item.className.trim();
                    const lastItemWord = itemText.split(' ').pop();
                    if (lastItemWord == main.innerText && item.style.display != 'none') {
                        clSpan = item.colSpan;
                        newclspan = 0;


                        for (let i = 0; i <= item.colSpan - 1; i++) {
                            checkTotal = totalRow.cells[c].innerText;
                            if (checkTotal == '0.00') {
                                for (let j = 0; j < row.length; j++) {
                                    row[j].cells[c].style.display = "none";
                                    TR.cells[c].style.display = "none";
                                    SizeTR.cells[c - 2].style.display = "none";
                                }
                                newclspan += 1;
                                // count += 1;
                            }
                            c += 1;
                        }
                        if (item.colSpan == newclspan) {
                            item.style.display = "none";
                        } else {
                            item.colSpan = clSpan - newclspan;
                        };
                        if (main.colSpan == newclspan) {
                            main.style.display = "none";
                        } else {
                            Totalclspan = MclSpan - newclspan;
                            main.colSpan = Totalclspan;
                            // console.log(newclspan);
                            // console.log('main', main.colSpan);
                        };
                    }

                })
            }
        });
    </script>
@endsection