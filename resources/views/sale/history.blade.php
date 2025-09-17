<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/bootstrap1.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
        integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/select2.min.css">
    <link rel="stylesheet" href="vendors/datepicker/date-picker.css">
    <link rel="stylesheet" href="{{ asset('assets/libs/Sale_files/all.min.css')}} " />
    <link rel="stylesheet" href="{{ asset('assets/libs/Sale_files/bootstrap.min.css')}} " />
    <link rel="stylesheet" href="{{ asset('assets/libs/Sale_files/jquery-ui.min.css')}} " />

    <!-- <link rel="stylesheet" href="/Sale_files/mystyle.css"> -->
    <style>
        .logo1 {
            color: red;
            font-weight: bold;
            font-size: 36px;
        }

        .main_content {
            min-height: fit-content !important;
            overflow: visible;
            padding-left: 20px;
        }

        .sf1 {
            width: 164px !important;
        }

        .serach_field-area {
            width: 165px !important;
        }

        .psize1 {
            font-size: 16px;
        }

        @media screen and (max-width: 576px) {
            .mleft-2 {
                margin-left: 68px !important;
            }

            .searchbar1 {
                display: none !important;
            }
        }

        body {
            overflow-x: hidden;
            padding: 1%;
        }
    </style>
</head>

<body>
    @if(isset($_GET['m_id']))
        <div class='container-fluid'>
            <div class='row title-div'>
                <div class='col-8'>
                    <h4>
                        {{ $data->gItemName . ' (' . $data->sizeName . ')' }}
                    </h4>
                </div>
                <div class='col-4'>
                    <span class='float-end'>
                        <a href='{{ route('show.history') }}' class='btn btn-sm btn-danger'>Back</a>
                        <button class='btn btn-sm btn-danger' type='button' onClick='window.close();'>Close</button>
                    </span>
                </div>
            </div>
        </div>
        <div class='row'>
            <div class='col-md-8'>
                <div class='row'>
                    <div class='col-sm-3'>ID</div>
                    <div class='col-sm-9'>
                        {{ $data->giDetailId }}
                    </div>
                    <div class='col-sm-3'>ITEM</div>
                    <div class='col-sm-9'>{{  $data->gItemName }}</div>
                    <div class='col-sm-3'>PURCHASE UNIT</div>
                    <div class='col-sm-9'>
                        {{  $data->PU_Name }}
                    </div>
                    <div class='col-sm-3'>SALE UNIT</div>
                    <div class='col-sm-9'>
                        {{  $data->SU_Name }}
                    </div>
                </div>
            </div>
            <div class='col-md-4'>
                <div class='row'>
                    <div class='col-sm-8'>OPENING</div>
                    <div class='col-sm-4'>
                        {{ $data->Initial_Stock }}
                    </div>
                    <div class='col-sm-8'>PURCHASE</div>
                    <div class='col-sm-4'>
                        {{ $data->totalPurchaseBottle }}
                    </div>
                    <div class='col-sm-8'>SALE</div>
                    <div class='col-sm-4'>
                        {{ $data->totalSaleBottle }}
                    </div>
                    <div class='col-sm-8'>CURRENT STOCK</div>
                    <div class='col-sm-4'>
                        {{ $data->Opening_Stock }}
                    </div>
                </div>
            </div>
        </div>
        <div class='row'>
            <div class='col-md-6'>
                <table class='table table-sm table-bordered table-hover'>
                    <thead class='table-dark'>
                        <tr>
                            <th colspan='5'>PURCHASE</th>
                        </tr>
                        <tr>
                            <th>SR NO</th>
                            <th>ID</th>
                            <th>DATE</th>
                            <th>RATE</th>
                            <th>QTY</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($PDetails as $key => $pdata)
                            <tr>
                                <td align='center'>
                                    {{ $key + 1 }}
                                </td>
                                <td align='center'>
                                    {{ $pdata->P_Id}}
                                </td>
                                <td align='center'>
                                    {{ \Carbon\Carbon::parse($pdata->TP_Date)->format('d-M-Y') }}
                                </td>
                                <td align='center'>
                                    {{ $pdata->Rate}}
                                </td>
                                <td align='center'>
                                    {{ number_format($pdata->Qty, 2)}}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class='table-dark'>
                        <tr>
                            <th colspan='3' class='text-end'>TOTAL</th>
                            <th></th>
                            <th style='text-align: center;'>
                                {{ number_format($data->totalPurchaseBottle, 2) }}
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class='col-md-6'>
                <table class='table table-sm table-bordered table-hover'>
                    <thead class='table-dark'>
                        <tr>
                            <th colspan='7'>SALE</th>
                        </tr>
                        <tr>
                            <th>SR NO</th>
                            <th>ID</th>
                            <th>DATE</th>
                            <th>RATE</th>
                            <th>FQTY</th>
                            <th>SQTY</th>
                            <th>AQTY</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($SDetails as $key => $sdata)
                            <tr>
                                <td align='center'>
                                    {{ $key + 1 }}
                                </td>
                                <td align='center'>
                                    {{ $sdata->S_Id}}
                                </td>
                                <td align='center'>
                                    {{ \Carbon\Carbon::parse($sdata->Date)->format('d-M-Y') }}
                                </td>
                                <td align='center'>
                                    {{ $sdata->SaleRate}}
                                </td>
                                <td align='center'>
                                    {{ number_format($sdata->FreeQty, 2)}}
                                </td>
                                <td align='center'>
                                    {{ number_format($sdata->SaleQty, 2)}}
                                </td>
                                <td align='center'>
                                    {{ number_format($sdata->SaleQty + $sdata->SaleQty, 2)}}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class='table-dark'>
                        <tr>
                            <th colspan='3' class='text-end'>TOTAL</th>
                            <th></th>
                            <th style='text-align: center;'>
                                <?php    echo $data->totalFreeQty; ?>
                            </th>
                            <th style='text-align: center;'>
                                <?php    echo $data->totalSaleQty; ?>
                            </th>
                            <th style='text-align: center;'>
                                <?php    echo $data->totalS; ?>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @else
        <div class='container-fluid'>
            <form method="get" action="">
                <div class="row my-1">
                    <div class="col-sm-8">
                        <h5>ITEM HISTORY</h5>
                    </div>
                    <div class="col-sm-4">
                        <input class="btn btn-sm btn-danger float-end" type="button" id="submit" name="submit" value="Close"
                            onclick="window.close();">
                    </div>
                </div>
                <dl class="row">
                    <dt class="col-sm-3">Name</dt>
                    <dd class="col-sm-9">
                        <input type="hidden" id="m_id" name="m_id" value="">
                        <input class="form-control autocomplete" type="text" id="m_name" name="m_name" value=""
                            autocomplete="off" onfocus="this.select();">
                    </dd>
                    <dt class="col-sm-3"></dt>
                    <dd class="col-sm-9">
                        <table class="table table-sm table-hover" id="second">
                            <tbody>
                            </tbody>
                        </table>
                    </dd>
                </dl>
            </form>
        </div>
    @endif
    <script src="/Sale_files/jquery.min.js"></script>
    <script src="/Sale_files/jquery-ui.min.js"></script>
    <script>
        $(document).on('focus', '.autocomplete', function (e) {
            $('#m_name').autocomplete({
                minLength: 1,
                autoFocus: true,
                delay: 0,
                source: function (request, response) {
                    $.ajax({
                        url: "autocomplete.php",
                        type: 'post',
                        dataType: 'json',
                        async: false,
                        data: {
                            //searcharg : 'i_name1',
                            searcharg: 'myitem2',
                            term: request.term,
                            limit: 15,
                        },
                        success: function (data) {
                            console.log(data);
                            response(data.GItem);
                        },
                        error: function (xhr, status, error) {
                            console.log("AJAX request failed: ", status, error); // Log any error that occurs
                        }
                    }); // end of ajax 
                },
                select: function (event, ui) {
                    $('#m_id').val(ui.item.id);
                    $('#m_name').val(ui.item.value);
                    //$('#i_alias').val(ui.item.alias);
                    let id = ui.item.id;
                    console.log(id);
                    $.ajax({
                        url: 'getItemDetails.php',
                        type: 'get',
                        dataType: 'json',
                        async: false,
                        data: {
                            id: id,
                        },
                        success: function (data) {
                            console.log(data);
                            $.each(data, function (key, value) {
                                let sid = value.iid;
                                console.log(value);
                                // console.log(id);
                                // console.log(value.size);

                                // delete all rows from table before importing items //
                                // if (key == 0) {
                                //     $('#second > tbody').empty();
                                //     return;
                                // }
                                $('#second tbody').append(`<tr>
                                  <td>` + value.size + `</td>
                                  <td><a class='btn btn-sm btn-danger' href='NewShowHistroy.php?m_id=` + id + `&m_sid=` + sid + `'>History</a></td>
                                 </tr>`);
                            });
                        },
                    }); // end of ajax
                }
            }).autocomplete("instance")._renderItem = function (ul, data) {
                return $("<li>")
                    .append("<div>" + data.id + " -  " + data.value + "</div>")
                    .appendTo(ul);
            };
        });
    </script>
</body>

</html>