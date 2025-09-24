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
    <div class="row d-flex justify-content-between mt-3" style="border: 1px solid #000; margin: 1px; padding-left: 8%;">
        <div class="col-4 text-center">
            <strong class="fsize1">
                {{ strtoupper($hotelName)}}
            </strong>
            <br>
            <strong class="fsize1">
                TP ANALYSIS FROM
                {{ date('d-M-Y', strtotime($startDate)) }} TO
                {{ date('d-M-Y', strtotime($endDate)) }}
            </strong>
        </div>
        <div class="col-4 d-flex justify-content-between align-items-center">
            <strong class="fsize1"> LICENCE NO:
                {{ strtoupper($licenceNo) }}
            </strong>
            <div class="text-end noprint">
                <span><button class="btn btn-primary btn-xs printPageButton noprint" onclick="printdiv()">Print</button>
                    <span class="ms-2"><button class="btn btn-success  btn-xs printPageButton" id="export">Export To
                            Excel
                        </button>
                    </span>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="">
            <table class="table table-bordered" id="myTable" style="border:1px solid black">
                <thead class="sticky1">
                    @php
                        $allSpirit_Imported_Sizes = $response["Spirit_Imported_Sizes"] ?? [];
                        $allSpirit_Indian_Sizes = $response["Spirit_Indian_Sizes"] ?? [];
                        $allWine_Imported_Sizes = $response["Wine_Imported_Sizes"] ?? [];
                        $allWine_Indian_Sizes = $response["Wine_Indian_Sizes"] ?? [];
                        $allFermented_Imported_Sizes = $response["Fermented_Imported_Sizes"] ?? [];
                        $allFermented_Indian_Sizes = $response["Fermented_Indian_Sizes"] ?? [];
                        $allMild_Imported_Sizes = $response["Mild_Imported_Sizes"] ?? [];
                        $allMild_Indian_Sizes = $response["Mild_Indian_Sizes"] ?? [];

                        $Total_col_count = count($allSpirit_Imported_Sizes) + count($allSpirit_Indian_Sizes)
                            + count($allWine_Imported_Sizes) + count($allWine_Indian_Sizes)
                            + count($allFermented_Imported_Sizes) + count($allFermented_Indian_Sizes)
                            + count($allMild_Imported_Sizes) + count($allMild_Indian_Sizes);
                    @endphp

                    <tr class="table-danger text-center bc-black" id="TypeTR">
                        <th rowspan="4" class="brandname1">Date</th>
                        <th rowspan="4" class="bc-black">TP No</th>
                        <th class="bc-black"
                            colspan="{{ count($allSpirit_Imported_Sizes) + count($allSpirit_Indian_Sizes) }}"
                            style="{{ (count($allSpirit_Imported_Sizes) + count($allSpirit_Indian_Sizes)) == 0 ? 'display:none;' : '' }}">
                            Spirits
                        </th>
                        <th class="bc-black" colspan="{{ count($allWine_Imported_Sizes) + count($allWine_Indian_Sizes) }}"
                            style="{{ (count($allWine_Imported_Sizes) + count($allWine_Indian_Sizes)) == 0 ? 'display:none;' : '' }}">
                            Wines
                        </th>
                        <th class="bc-black"
                            colspan="{{ count($allFermented_Imported_Sizes) + count($allFermented_Indian_Sizes) }}"
                            style="{{ (count($allFermented_Imported_Sizes) + count($allFermented_Indian_Sizes)) == 0 ? 'display:none;' : '' }}">
                            Fermented
                        </th>
                        <th class="bc-black" colspan="{{ count($allMild_Imported_Sizes) + count($allMild_Indian_Sizes) }}"
                            style="{{ (count($allMild_Imported_Sizes) + count($allMild_Indian_Sizes)) == 0 ? 'display:none;' : '' }}">
                            Mild
                        </th>
                    </tr>

                    <tr class="table-danger text-center bc-black" id="QualityTR">
                        <th class="bc-black Spirits" colspan="{{ count($allSpirit_Imported_Sizes) }}"
                            style="{{ count($allSpirit_Imported_Sizes) == 0 ? 'display:none;' : '' }}">Imported</th>
                        <th class="bc-black Spirits" colspan="{{ count($allSpirit_Indian_Sizes) }}"
                            style="{{ count($allSpirit_Indian_Sizes) == 0 ? 'display:none;' : '' }}">Indian</th>
                        <th class="bc-black Wines" colspan="{{ count($allWine_Imported_Sizes) }}"
                            style="{{ count($allWine_Imported_Sizes) == 0 ? 'display:none;' : '' }}">Imported</th>
                        <th class="bc-black Wines" colspan="{{ count($allWine_Indian_Sizes) }}"
                            style="{{ count($allWine_Indian_Sizes) == 0 ? 'display:none;' : '' }}">Indian</th>
                        <th class="bc-black Fermented" colspan="{{ count($allFermented_Imported_Sizes) }}"
                            style="{{ count($allFermented_Imported_Sizes) == 0 ? 'display:none;' : '' }}">Imported</th>
                        <th class="bc-black Fermented" colspan="{{ count($allFermented_Indian_Sizes) }}"
                            style="{{ count($allFermented_Indian_Sizes) == 0 ? 'display:none;' : '' }}">Indian</th>
                        <th class="bc-black Mild" colspan="{{ count($allMild_Imported_Sizes) }}"
                            style="{{ count($allMild_Imported_Sizes) == 0 ? 'display:none;' : '' }}">Imported</th>
                        <th class="bc-black Mild" colspan="{{ count($allMild_Indian_Sizes) }}"
                            style="{{ count($allMild_Indian_Sizes) == 0 ? 'display:none;' : '' }}">Indian</th>
                    </tr>

                    <tr class="table-danger bc-black" id="SizeTR">
                        @foreach($allSpirit_Imported_Sizes as $size)
                            <th class="bc-black">{{ $size['sizeName'] }}</th>
                        @endforeach
                        @foreach($allSpirit_Indian_Sizes as $size)
                            <th class="bc-black">{{ $size['sizeName'] }}</th>
                        @endforeach
                        @foreach($allWine_Imported_Sizes as $size)
                            <th class="bc-black">{{ $size['sizeName'] }}</th>
                        @endforeach
                        @foreach($allWine_Indian_Sizes as $size)
                            <th class="bc-black">{{ $size['sizeName'] }}</th>
                        @endforeach
                        @foreach($allFermented_Imported_Sizes as $size)
                            <th class="bc-black">{{ $size['sizeName'] }}</th>
                        @endforeach
                        @foreach($allFermented_Indian_Sizes as $size)
                            <th class="bc-black">{{ $size['sizeName'] }}</th>
                        @endforeach
                        @foreach($allMild_Imported_Sizes as $size)
                            <th class="bc-black">{{ $size['sizeName'] }}</th>
                        @endforeach
                        @foreach($allMild_Indian_Sizes as $size)
                            <th class="bc-black">{{ $size['sizeName'] }}</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @foreach($response["Details"] ?? [] as $purchase)
                        <tr class="bc-black data">
                            <th class="brandname1">{{ \Carbon\Carbon::parse($purchase['Start_Date'])->format('d-m-Y') }}</th>
                            <th class="bc-black">{{ $purchase['TP_No'] }}</th>

                            @php
                                $allTypes = [
                                    'Spirit_Imported_Purchase' => $allSpirit_Imported_Sizes,
                                    'Spirit_Indian_Purchase' => $allSpirit_Indian_Sizes,
                                    'Wine_Imported_Purchase' => $allWine_Imported_Sizes,
                                    'Wine_Indian_Purchase' => $allWine_Indian_Sizes,
                                    'Fermented_Imported_Purchase' => $allFermented_Imported_Sizes,
                                    'Fermented_Indian_Purchase' => $allFermented_Indian_Sizes,
                                    'Mild_Imported_Purchase' => $allMild_Imported_Sizes,
                                    'Mild_Indian_Purchase' => $allMild_Indian_Sizes,
                                ];
                            @endphp

                            @foreach($allTypes as $typeKey => $sizes)
                                @foreach($sizes as $index => $size)
                                    @php
                                        $value = $purchase[$typeKey][$index]['Total_Purchase_Bottle'] ?? 0;
                                    @endphp
                                    <td>{{ $value }}</td>
                                @endforeach
                            @endforeach
                        </tr>
                    @endforeach

                    <tr id="totalRow" class="bc-black">
                        <th class="brandname1">Total</th>
                        <th></th>
                        @for($i = 0; $i < $Total_col_count; $i++)
                            <th></th>
                        @endfor
                    </tr>
                </tbody>
            </table>
        </div>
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
            var totalRow = table.rows[table.rows.length - 1];

            for (var i = 2; i <= totalRow.cells.length - 1; i++) {
                var total = 0;
                for (var j = 3; j < table.rows.length - 1; j++) {
                    total += parseFloat(table.rows[j].cells[i].innerText) || 0;
                }
                totalRow.cells[i].innerText = total.toFixed(2);
            }
        }
        calculateTotal();

        function printdiv() {
            var newstr = document.getElementById("div_print").innerHTML;
            console.log(newstr);
            document.body.innerHTML = newstr;
            window.print(newstr);
            return false;
        }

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