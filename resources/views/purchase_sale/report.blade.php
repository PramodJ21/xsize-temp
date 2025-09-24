@extends('layouts.report')
@section('reportCss')
<link rel="stylesheet" href="{{ asset('assets/css/report.css') }}">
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
                     {{ date('d-M-Y', strtotime($startDate)) }} TO
                        {{ date('d-M-Y', strtotime($endDate)) }}</b>
                </td>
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
                    <!-- <a href="javascript: showGraph();" style="display: inline;"><img
                          src="./repDailySale_out_files/graph.png"></a> -->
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
               <th rowspan="2">ITEM NAME</th>
               <th rowspan="2">SIZE / P-RATE</th>
               <th colspan="2">OPENING BY P-RATE</th>
               <th colspan="2">PURCHASE</th>
               <th colspan="3">SALE</th>
               <th colspan="2">CLOSING BY P-RATE</th>
            </tr>
            <tr>
               <th>QTY</th>
               <th>AMT</th>
               <th>QTY</th>
               <th>AMT</th>
               <th>FQTY</th>
               <th>SQTY</th>
               <th>AMT</th>
               <th>QTY</th>
               <th>AMT</th>
            </tr>
         </thead>
        <tbody>
            @foreach ($response as $detail)
                {{-- Optional: Display Type Name --}}
                {{-- <tr>
                    <td style="font-weight:bold">{{ $detail['Type_Name'] }}</td>
                </tr> --}}
                @foreach ($detail['brands'] as $brand)
                    <tr>
                        <td colspan="11" style="font-weight:bold; color:red;">
                            {{ $brand['brandName'] }}
                        </td>
                    </tr>

                    @foreach ($brand['item'] as $item)
                        <tr class="dataTR">
                            <td>{{ $item['GItem_Name'] }}</td>
                            <td style="text-align: center;">
                                {{ $item['Size_Name'] }}/{{ $item['Purchase_Rate'] }}
                            </td>
                            <td style="text-align: right;">{{ $item['Op_Stock'] }}</td>
                            <td style="text-align: right;">{{ str_replace(',', '', $item['Op_Amount']) }}</td>
                            <td style="text-align: right;">{{ $item['Total_Purchase'] }}</td>
                            <td style="text-align: right;">{{ str_replace(',', '', $item['T_P_Amount']) }}</td>
                            <td style="text-align: right;">{{ $item['Fqty'] ?? '' }}</td>
                            <td style="text-align: right;">{{ $item['Total_Sale'] }}</td>
                            <td style="text-align: right;">{{ str_replace(',', '', $item['T_S_Amount']) }}</td>
                            <td style="text-align: right;">{{ $item['Cl_Stock'] }}</td>
                            <td style="text-align: right;">{{ str_replace(',', '', $item['Cl_Amount']) }}</td>
                        </tr>
                    @endforeach
                @endforeach
            @endforeach
        </tbody>

         <tfoot class="table-dark">
            <tr>
               <th class="center-me">TOTAL</th>
               <th style="text-align: right;"></th>
               <th style="text-align: right;" id="openQty"></th>
               <th style="text-align: right;" id="openAmt"></th>
               <th style="text-align: right;" id="pQty"></th>
               <th style="text-align: right;" id="pAmt"></th>
               <th style="text-align: right;" id="fQty"></th>
               <th style="text-align: right;" id="sQty"></th>
               <th style="text-align: right;" id="sAmt"></th>
               <th style="text-align: right;" id="clQty"></th>
               <th style="text-align: right;" id="TotalTH"></th>
            </tr>
         </tfoot>
      </table>
@endsection

@section('reportJs')
    <script>
        dataTR = document.getElementsByClassName('dataTR');
        const TotalTH = document.getElementById('TotalTH');
        const openQty = document.getElementById('openQty');
        const openAmt = document.getElementById('openAmt');
        const pQty = document.getElementById('pQty');
        const pAmt = document.getElementById('pAmt');
        const fQty = document.getElementById('fQty');
        const sQty = document.getElementById('sQty');
        const sAmt = document.getElementById('sAmt');
        const clQty = document.getElementById('clQty');
                        
        // Initialize total variables for each column
        let totalOpenQty = 0;
        let totalOpenAmt = 0;
        let totalPQty = 0;
        let totalPAmt = 0;
        let totalFQty = 0;
        let totalSQty = 0;
        let totalSAmt = 0;
        let totalClQty = 0;
        let totalOverall = 0;
        if (dataTR.length !== 0) {
           for (let i = 0; i < dataTR.length; i++) {
              totalOpenQty += parseFloat(dataTR[i].cells[2]?.innerText) || 0;
              totalOpenAmt += parseFloat(dataTR[i].cells[3]?.innerText) || 0;
              totalPQty += parseFloat(dataTR[i].cells[4]?.innerText) || 0;
              totalPAmt += parseFloat(dataTR[i].cells[5]?.innerText) || 0;
              totalFQty += parseFloat(dataTR[i].cells[6]?.innerText) || 0;
              totalSQty += parseFloat(dataTR[i].cells[7]?.innerText) || 0;
              totalSAmt += parseFloat(dataTR[i].cells[8]?.innerText) || 0;
              totalClQty += parseFloat(dataTR[i].cells[9]?.innerText) || 0;
              totalOverall += parseFloat(dataTR[i].cells[10]?.innerText) || 0;
           }
        };
        openQty.textContent = totalOpenQty.toFixed(2);
        openAmt.textContent = totalOpenAmt.toFixed(2);
        pQty.textContent = totalPQty.toFixed(2);
        pAmt.textContent = totalPAmt.toFixed(2);
        fQty.textContent = totalFQty.toFixed(2);
        sQty.textContent = totalSQty.toFixed(2);
        sAmt.textContent = totalSAmt.toFixed(2);
        clQty.textContent = totalClQty.toFixed(2);
        TotalTH.textContent = totalOverall.toFixed(2);
    </script>

@endsection