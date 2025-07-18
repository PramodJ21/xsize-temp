<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>FLR-3A-</title>
    <link rel="icon" href="img/round.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
    <style>
        /* @media screen { */
        .sticky1 {
            position: sticky !important;
            top: 0px;
            z-index: 3;
        }

        .brandname1 {
            position: sticky !important;
            left: 0px;
            z-index: 2;
            text-wrap: nowrap;
            border-color: red;
            color: black;
            text-transform: uppercase;
            width: auto;
            white-space: nowrap;
        }

        .brandname1.scrolled-horizontal {
            background-color: #ffff00 !important;
        }

        table {
            border-collapse: collapse;
            border-style: solid;
            border-color: black;
            color: black;
        }

        th {
            font-size: 9px;
            border-color: white;
            color: black;
            padding: 3px !important;
        }

        td {
            font-family: Verdana, Arial, Helvetica, sans-serif;
            font-size: 12px;
            border-color: white;
            color: black;
            padding: 3px !important;
        }

        .selected {
            background-color: pink !important;
            font-weight: bold;
        }

        .xe1 {
            border-color: white !important;
        }

        .titlerow {
            display: flex !important;
        }

        .bg1 tr:hover td {
            background-color: lightgray;
            /* Change to desired hover color */
        }

        .bg1 tr:hover th {
            background-color: lightgray;
            /* Change to desired hover color */
        }

        .hotel-id {
            border: gray;
            text-decoration: none;
            padding: 2px;
            margin-right: 10px;
            color: black;
            background-color: lightgray;
        }

        .btn-group-xs>.btn,
        .btn-xs {
            padding: 1px 5px;
            font-size: 12px;
            line-height: 1.5;
            border-radius: 3px;
        }

        /* .titlebg {
                background-color: #ff4d4d !important;
            } */
        .company-id {
            background: darkgray;
            padding: 4px;
            color: black;
            border: 1px solid;
            text-decoration: none;
        }

        .big-me2 {
            text-wrap: nowrap;
        }

        @media print {
            @page {
                size: Legal landscape;
                /* margin-top: 5%; */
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
                visibility: hidden !important;
                display: none;
            }

            .noprint2 {
                display: none !important;
            }

            .onlyprint {
                display: block !important;
                color: black !important;
                font-size: 18px !important;
                border: none !important;
            }

            .table {
                font-size: 12px !important;
                border: 1px solid black !important;
            }

            table {
                /* margin-top: 10px; */
                border-collapse: collapse !important;
                border-style: 1px solid;
                border-color: 1px solid black;
                color: black;
                background-color: white;
            }

            th {
                font-size: 10px;
                border-color: 1px solid black !important;
                background-color: white !important;
                color: black !important;
                padding: 1px !important;
            }

            td {
                font-family: Verdana, Arial, Helvetica, sans-serif;
                font-size: 10px;
                /* font-size: 9mm; */
                border-color: 1px solid black !important;
                background-color: white !important;
                color: black !important;
                padding: 1px !important;
            }

            .big-me {
                font-size: 10px;
                font-weight: 400;
            }

            .big-me2 {
                font-size: 12px;
                font-weight: bold;
                text-wrap: nowrap;
                width: 0px !important;
            }

            .xe1 {
                border-color: gray !important;
                color: black !important;
                background-color: white !important;
                text-wrap: nowrap !important;
            }

            .sticky1 {
                position: static !important;
            }

            .brandname1 {
                position: static !important;
            }

            .titlerow {
                display: flex !important;
            }

            .hotelname {
                font-size: 15 !important;
                float: right !important;
                position: absolute !important;
                top: 5px !important;
                right: 30px !important;
            }

            /* table,
            th,
            td {
                border-color: black !important;
                border-width: 1px !important;
                border-style: solid !important;
            } */
            .bg1 tr {
                border-color: gray !important;
            }

            .fs1 {
                font-size: 12px !important;
                color: black !important;
            }

            .brandname1 {
                font-weight: normal !important;
            }

            .datecol {
                background-color: lightgray !important;
            }

            .brn1 {
                font-weight: bold !important;
                font-color: black !important;
                font-size: 10px !important;
                padding: 1px !important;
            }

            .ho {
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid " id="div_print">
        <div id="NegativeValue">
        </div>
        <table border="0" width="100%">
            <thead>
                <tr>
                    <td width="65%" valign="top">
                        <table border="0" class="ho">
                            <tbody>
                                <tr>
                                    <td class="noprint titlebg" style="width: 4cm;">LICENCE NO</td>
                                    <td class="noprint titlebg">:</td>
                                    <td class="big-me2" style="width: 4cm;"></td>
                                </tr>
                                <tr>
                                    <td class="big-me2 titlebg" style="width: 2cm; ">DATE</td>
                                    <td class="big-me2 titlebg">:</td>
                                    <td class="big-me2">
                                        To

                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </td>
                    <td width="35%">
                        <table border="0" width="100%">
                            <tbody>
                                <tr>
                                    <td colspan="2" class="big-me2"><a class="company-id noprint"
                                            href="#"></a>
                                    </td>
                                </tr>
                                <tr class="noprint">
                                    <td colspan="2"> </td>
                                </tr>
                                <tr class="noprint">
                                    <td colspan="2"></td>
                                </tr>
                                <tr class="noprint">
                                    <td>
                                        <a href="javascript: printMe();"> <button
                                                class="btn btn-primary btn-xs printPageButton"
                                                onclick="window.print()">Print</button></a>
                                        <span class="ms-2"><button class="btn btn-success  btn-xs printPageButton"
                                                id="export">Export To
                                                Excel
                                            </button>
                                        </span>
                                    </td>
                                    <!-- <td><a href="javascript: printMe();"><img border="0" src="./images/printer.png"></a> -->
                                    <!-- </td> -->
                                    <!-- <td><a id="pagesinreport" href="download.php?file=/tmp/_257FLR3A.TXT">Download
                                            TXT
                                            file (2 pages)
                                        </a>
                                    </td> -->
                                </tr>
                            </tbody>
                        </table>
                    </td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="2">
                        <table class="table table-bordered bg1 " id="myTable" style="border: 2px solid;">
                            <thead class="sticky1">
                                <tr class=" " id="TypeTR">

                                    <th scope="col" rowspan="" class="text-center xe1 "
                                        style="background-color:#ff4d4d ; color:white ;  ">
                                        BRAND NAME
                                    </th>
                                    <th scope="col" colspan="" class="text-center xe1"
                                        style="background-color:#ff4d4d ; color:white; ">OPENING BALANCE
                                    </th>
                                    <th scope="col" colspan="" class="text-center xe1"
                                        style="background-color:#ff4d4d ; color:white ; ">RECEIPTS</th>
                                    <th scope="col" colspan="" class="text-center xe1"
                                        style="background-color:#ff4d4d ; color:white; ">SALES</th>
                                    <th scope="col" colspan="" class="text-center xe1"
                                        style="background-color:#ff4d4d ; color:white; ">CLOSING STOCK
                                    </th>
                                </tr>
                                <tr id="SizeTR">
                                    <td style="background-color:#ff4d4d; color:white" class="xe1"></td>

                                    <td style="background-color:#ff4d4d; color:white; font-weight:600; text-align:center;"
                                        class="xe1">

                                    </td>


                                </tr>
                            </thead>
                            <tbody id="TBody">
                                <!-- <tr class="title big-me" id="TitleRow">
                                </tr>
                                <tr class="brandname" style="border-color:red" id="containRow">
                                </tr> -->
                                <!-- <tr class="brandname" style="border-color:red">
                                    <th class="brandname1">
                                    </th>
                                    <td style="border-color:red; text-align: center; " class="data">
                                    </td>
                                    <td id="Receipts" style="border-color:red;text-align: center;" class="data">
                                    </td>
                                    <td id="Sales" style="border-color:red ; text-align: center;" class="data">
                                    </td>
                                    <td id="CloseingS" style="border-color:red; text-align: center;" class="data">
                                    </td>
                                </tr>-->
                                <!-- <tr class="table-danger total" id="total">
                                    <th class="brandname1 brn1" style="background-color:#ff4d4d ;  ">Total of
                                    </th>
                                    <td style="background-color:#ff4d4d; color:white;  font-weight:600; text-align:center; "
                                        class="totalcell">
                                    </td>
                                </tr> -->
                            </tbody>
                        </table>
                        <input type="hidden" id="totalPages" name="totalPages">
                        <input type="hidden" id="co_name" name="co_name">
                        <input type="hidden" id="startDate" name="startDate">
                        <input type="hidden" id="endDate" name="endDate">
                    </td>

                </tr>
            </tbody>
        </table>
    </div>
</body>
<!-- <script src="js/jquery1-3.4.1.min.js"></script> -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.3/xlsx.full.min.js"></script> <!-- Include js-xlsx -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/TableExport/5.2.0/js/tableexport.min.js"></script>
<script>

    // console.log(dataArray.length);
</script>
<script src="3aDataArrange.js"></script>
<!-- Include TableExport -->
<script>
    $('#myTable > tbody > tr').click(function() {
        //$(this).toggleClass('selected');
        // console.log('clicked');
        $(this).toggleClass('selected').find('td').toggleClass('selected');
        $(this).toggleClass('selected').find('th').toggleClass('selected');
        if ($(this).hasClass('selected')) {
            $(this).unbind('hover');
        } else {
            $(this).bind('hover');
        }
    });
    const brandname = document.querySelectorAll('.brandname1');
    window.addEventListener('scroll', () => {
        const scrollX = window.scrollX || window.pageXOffset; // Horizontal scroll position
        const threshold = 50; // Adjust this value based on when you want the color to change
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
</script>

<script src="https://cdn.jsdelivr.net/npm/table2excel@1.0.4/dist/table2excel.min.js"></script>
