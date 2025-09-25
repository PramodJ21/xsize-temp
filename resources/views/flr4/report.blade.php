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
        hr {
            border-top: 1px dotted black;
            margin: 0 !important;
            display: block;
            margin-block-start: 0.5em;
            margin-block-end: 0.5em;
            margin-inline-start: auto;
            margin-inline-end: auto;
            unicode-bidi: isolate;
            overflow: hidden;
            /* border-style: inset; */
            /* border-width: 1px; */
        }

        table,
        tr,
        th,
        td {
            padding: 1px !important;
            text-align: center !important;
            border-color: black !important;

        }

        th,
        td {
            line-height: 30px;
        }
    </style>
@endsection

@section('content')
                               <div class="border border-1 border-dark bg-light p-3 mb-1">

                                   <div class="row d-flex justify-content-between">
                                       <div class="col-4">
                                           <label>Licensee:
                                               {{ strtoupper($hotelName)}}
                                           </label>
                                           <br>
                                           <label>Address:
                                               {{ strtoupper(string: $address)}}
                                           </label>

                                       </div>
                                       <div class="col-4 text-center">
                                           <h5>FORM F. L. R. 4 (See Rule 15[II])</h5>
                                           <label>Monthly Return of Transaction of Foreign effected by Vendors, Club Licensee</label>
                                       </div>
                                       <div class="col-4 text-end">
                                           <label>
                                               LICENCE NO:
                                               {{ $licenceNo}}
                                           </label>
                                           <br>
                                           <label>
                                               Month:
                                               {{ $startDate->format('F') }}
                                           </label>
                                       </div>
                                   </div>
                               </div>

                                @php
    $categories = [
        "Spirit" => ["Imported" => $response["Spirit_Imported_Sizes"], "Indian" => $response["Spirit_Indian_Sizes"]],
        "Wine" => ["Imported" => $response["Wine_Imported_Sizes"], "Indian" => $response["Wine_Indian_Sizes"]],
        "Fermented" => ["Imported" => $response["Fermented_Imported_Sizes"], "Indian" => $response["Fermented_Indian_Sizes"]],
        "Mild" => ["Imported" => $response["Mild_Imported_Sizes"], "Indian" => $response["Mild_Indian_Sizes"]],
    ];

    $detailsTypes = ["Opening" => "OpStock", "Purchase" => "Purchase", "Total" => "Total", "Sale" => "Sale", "Closing" => "ClStock"];
                                @endphp

                                <div class="row">
                                    <div class="">
                            <table class="table table-bordered" border="1" id="myTable">
                                <thead class="sticky1">
                                    <tr class="table-danger text-center" id="TypeTR">
                                        <th rowspan="4" class="bgblack"></th>
                                    @foreach($categories as $catName => $catData)
                                        @php
        $totalSizes = count($catData["Imported"]) + count($catData["Indian"]);
                                        @endphp
                                        @if($totalSizes > 0)
                                            <th class="bgblack" colspan="{{ $totalSizes }}" type='{{ $catName }}'>{{ $catName }}</th>
                                        @endif
                                    @endforeach


                                    </tr>

                                    <tr class="table-danger text-center">
                                       @foreach($categories as $catData)
                                        @if(count($catData["Imported"]) > 0)
                                            <th colspan="{{ count($catData["Imported"]) }}">Imported</th>
                                        @endif
                                        @if(count($catData["Indian"]) > 0)
                                            <th colspan="{{ count($catData["Indian"]) }}">Indian</th>
                                        @endif
                                    @endforeach
                                    </tr>

                                    <tr class="table-danger text-center">
                                        @foreach($categories as $catData)
                                            @if(count($catData['Imported']))
                                                <th colspan="{{ count($catData['Imported']) }}">No Of Bottles</th>
                                            @endif
                                            @if(count($catData['Indian']))
                                                <th colspan="{{ count($catData['Indian']) }}">No Of Bottles</th>
                                            @endif
                                        @endforeach
                                    </tr>

                                    <tr class="table-danger text-center" id="SizeTR">
                                        @foreach($categories as $catData)
                                            @foreach(collect($catData['Imported'])->unique('Size_Id') as $size)
                                                <th>{{ $size['Size_Name'] }}</th>
                                            @endforeach
                                            @foreach(collect($catData['Indian'])->unique('Size_Id') as $size)
                                                <th>{{ $size['Size_Name'] }}</th>
                                            @endforeach
                                        @endforeach
                                    </tr>
                                </thead>

                                <tbody class="bg1">
                                    @foreach($detailsTypes as $rowName => $typeSuffix)
                                        <tr id="{{ $rowName }}TR">
                                            <th class="table-danger brandname1">{{ $rowName }}
                                                <hr> Bulk Ltr
                                            </th>
                                            @foreach($categories as $catName => $catData)

                                                {{-- Skip if category has no sizes --}}
                                                @if(count($catData["Imported"]) == 0 && count($catData["Indian"]) == 0)
                                                    @continue
                                                @endif

                                                {{-- Imported --}}
                                                @foreach(collect($catData["Imported"])->unique('Size_Id') as $size)
                                                    @php
                $key = $catName . "_Imported_" . $typeSuffix;
                $val = $Details[$key][$size['Size_Id']] ?? null;
                $stockKey = match ($typeSuffix) {
                    'OpStock' => 'Opening_Stock',
                    'Purchase' => 'Total_Purchase_Bottle',
                    'Total' => 'Total_Total_Bottle',
                    'Sale' => 'Total_Sale_Bottle',
                    'ClStock' => 'Closing_Stock',
                    default => null
                };
                                                    @endphp
                                                    <td><b>{{ $val[$stockKey] != 0 ? $val[$stockKey] : '' }}</b><hr></td>
                                                @endforeach

                                                {{-- Indian --}}
                                                @foreach(collect($catData["Indian"])->unique('Size_Id') as $size)
                                                    @php
                $key = $catName . "_Indian_" . $typeSuffix;
                $val = $Details[$key][$size['Size_Id']] ?? null;
                                                    @endphp
                                                    <td><b>{{ $val[$stockKey] != 0 ? $val[$stockKey] : '' }}</b><hr></td>
                                                @endforeach

                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                                    </div>
                                </div>

                                <div class="pagebreak"></div>
                                <div class="row">
                                    <div class="col-3">
                                        <table border="1" style="margin-top: 5px;" class="table table-bordered" id="TotalTable">
                                            <thead>
                                                <tr class="table-danger text-center">
                                                    <th colspan="5">Summary in Bulk Litre</th>
                                                </tr>
                                                <tr class="table-danger text-center">
                                                    <th>Type</th>
                                                    <th>SPIRITS</th>
                                                    <th>WINES</th>
                                                    <th>FERMENTED</th>
                                                    <th>MILD</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($detailsTypes as $rowName => $typeSuffix)
                                                    <tr id="{{ $rowName }}">
                                                        <th>{{ $rowName }}</th>
                                                        @foreach(["Spirit", "Wine", "Fermented", "Mild"] as $catName)
                                                                                                       @php
            $stockKey = match ($typeSuffix) {
                'OpStock' => 'Opening_Stock',
                'Purchase' => 'Total_Purchase_Bottle',
                'Total' => 'Total_Total_Bottle',
                'Sale' => 'Total_Sale_Bottle',
                'ClStock' => 'Closing_Stock',
                default => null
            };
            $totalImported = collect($Details[$catName . "_Imported_" . $typeSuffix] ?? [])
                ->sum(fn($v) => $v[$stockKey] ?? 0);
            $totalIndian = collect($Details[$catName . "_Indian_" . $typeSuffix] ?? [])
                ->sum(fn($v) => $v[$stockKey] ?? 0);
                                                                                                    @endphp
                                                            <td>{{ $totalImported + $totalIndian }}</td>

                                                        @endforeach
                                                    </tr>
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-6"></div>
                                    <div class="col-3">
                                        <div>
                                            <h6 style="margin-bottom:100px">for</h6>
                                            <h6>Signature of the Licensee or his Authorised Agent</h6>
                                        </div>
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


       TypeTR = document.getElementById('TypeTR');
        SizeTR = document.getElementById('SizeTR');
        OpeningTR = document.getElementById('OpeningTR');
        PurchaseTR = document.getElementById('PurchaseTR');
        TotalTR = document.getElementById('TotalTR');
        SaleTR = document.getElementById('SaleTR');
        CloseTR = document.getElementById('ClosingTR');
        var count = SizeTR.childElementCount;
        var colspans = [];
        var types = [];
        var data = [];
        for (var i = 1; i <= 4; i++) {
            var Colspan = TypeTR.children[i].getAttribute('colspan');
            var Type = TypeTR.children[i].getAttribute('Type');
            colspans.push(parseInt(Colspan));
            types.push(parseInt(Type));
            data.push({
                Type: Type,
                Colspan: parseInt(Colspan)
            });
        }
        // console.log(data);
        var number = 0;
        data.forEach(item => {
            reset = 0;
            for (let k = number; k < count + 2; k++) {
                if (reset == item.Colspan) {
                    reset = 0;
                    break;
                } else {
                    size = parseInt(SizeTR.children[k].innerText);
                    openingSize = parseFloat(OpeningTR.children[k + 1].innerText) ||0;
                    PurchaseSize = PurchaseTR.children[k + 1].innerText;
                    SaleSize = SaleTR.children[k + 1].innerText;
                    ClosingSize = CloseTR.children[k + 1].innerText;
                    TotalSize = TotalTR.children[k + 1].innerText;
                    type = item.Type;
                    if (!isNaN(openingSize) || typeof openingSize !== 'string') {

                            var result = bottleToPeg(openingSize, size, type);
                            const tdOpen = OpeningTR.querySelectorAll('td')[k];
                            const bNode = document.createElement('b');
                            console.log(result);
                        console.log(openingSize, size, type);
                            bNode.textContent = result;
                            tdOpen.appendChild(bNode); 

                            var resPBulk = bottleToPeg(PurchaseSize, size, type);
                            const tdPurchase = PurchaseTR.querySelectorAll('td')[k];
                            const bNodePur = document.createElement('b');
                            bNodePur.textContent = resPBulk;
                            tdPurchase.appendChild(bNodePur);

                            var resSBulk = bottleToPeg(SaleSize, size, type);
                            const tdSale = SaleTR.querySelectorAll('td')[k];
                            const bNodeSale = document.createElement('b');
                            bNodeSale.textContent = resSBulk;
                            tdSale.appendChild(bNodeSale);

                            var resCBulk = bottleToPeg(ClosingSize, size, type);
                            const tdClose = CloseTR.querySelectorAll('td')[k];
                            const bNodeClose = document.createElement('b');
                            bNodeClose.textContent = resCBulk;
                            tdClose.appendChild(bNodeClose);

                            var resTBulk = bottleToPeg(TotalSize, size, type);
                            const tdTotal = TotalTR.querySelectorAll('td')[k];
                            const bNodeTotal = document.createElement('b');
                            bNodeTotal.textContent = resTBulk;
                            tdTotal.appendChild(bNodeTotal);

                    }
                }
                reset += 1;
                number += 1;
            }
        });

        function bottleToPeg(Stock, size, type) {
            var Btl = Math.floor(Stock);
            var Peg = Math.round((Stock - Btl) * 100);
            if (type == 'Spirit') {
                var peg2ml = Peg * 30;
            } else if (type == 'Wine') {
                var peg2ml = Peg * 150;
            } else if (type == 'Fermented') {
                var peg2ml = Peg * 150;
            } else if (type == 'Mild') {
                var peg2ml = Peg * 150;
            }
            var Btl2ml = (size) * Btl;
            total = (peg2ml + Btl2ml) / 1000;
            if (total == 0) {
                return total = '';
            } else {
                return total;
            }
        }


    </script>

@endsection