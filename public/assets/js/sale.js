// stop enter key //
$(document).ready(function () {
    $(window).keydown(function (event) {
        if (event.keyCode == 13) {
            event.preventDefault();
            return false;
        }
    });
});

$(document).ready(function () {
    if ($("#entry_type").val() === "edit") {
        gi_date = $("#gi_date").val();
        saleID = $("#saleID").val();
        // console.log(gi_date, saleID);
        $.ajax({
            url: "/getEditSaleData",
            type: "post",
            data: {
                sale_Id: saleID,
                gi_date: gi_date,
            },
            dataType: "json",
            success: function (response) {
                // console.log(response);

                if (response && response.length > 0) {
                    response.forEach((item, index) => {
                        // console.log(item);
                        const rowCount = index;

                        const id = item.id;
                        const size = item.extra;
                        const type = item.type;
                        const name = item.value;
                        const pieces = item.extra.split(":");
                        const sid = parseFloat(pieces[0]);

                        let stock = parseFloat(pieces[4]);
                        let rate = parseFloat(pieces[5]) || 0;
                        let fqty = parseFloat(pieces[10]) || 0;
                        let sqty = parseFloat(pieces[11]) || 0;
                        let gid = parseInt(pieces[9]);

                        const total_qty = fqty + sqty;
                        const total = rate * total_qty;

                        // console.log((total_qty, "=", fqty, "+", sqty));
                        // console.log(total);

                        // if (total_qty <= 0 || total_qty > stock) return;

                        const row = `
                          <tr onClick='fillValue(this);'>
                              <td align='center'>${rowCount + 1}</td>
                              <td>${name}</td>
                              <td align='center'>${pieces[1]} (${
                            pieces[3]
                        }) Rs. ${pieces[5]}</td>
                              <td align='right'>${rate.toFixed(2)}</td>
                              <td align='right'>${fqty.toFixed(2)}</td>
                              <td align='right'>${sqty.toFixed(2)}</td>
                              <td align='right'>${total.toFixed(2)}</td>
                              <td style='display: none;'>${id}</td>
                              <td style='display: none;'>${sid}</td>
                              <td style='display: none;'>${size}</td>
                              <td style='display: none;'>${type}</td>
                              <td style='display: none;'>${gid}</td>
                          </tr>`;

                        $("#second tbody").append(row);
                    });
                    makeTotal();
                } else {
                    console.log("No data available.");
                }
            },
            error: function (xhr, status, error) {
                console.error("Error fetching data:", error);
            },
        });
    }
});

$(document).on("focus", ".date-picker", function (e) {
    let data4company = $("#data4company").val();
    let usrid = $("#usrid").val();
    // console.log(usrid);
    // let lastSaleDate = $("#lastSaleDate").val();
    // lastSaleDate = lastSaleDate != "" ? new Date($("#lastSaleDate").val()) : -30;
    // console.log(lastSaleDate);
    console.log(EditDate);

    let entry_type = $("#entry_type").val();
    // console.log(entry_type);
    if (entry_type == "new") {
        $(this).datepicker({
            dateFormat: "dd-M-yy",
            changeMonth: true,
            changeYear: true,
            minDate: -7,
            maxDate: 0,
            beforeShow: function (input, inst) {
                if (!isNaN(EditDate) && EditDate > 0) {
                    $(this).datepicker("option", "minDate", -EditDate);
                } else {
                    $(this).datepicker("option", "minDate", null);
                }
            },
            onSelect: function (dateText, inst) {
                // console.log(dateText);
                $.ajax({
                    url: "/checkSales",
                    type: "post",
                    data: {
                        cdate: dateText,
                    },
                    dataType: "json",
                    success: function (res) {
                        // console.log(res);
                        if (res.success) {
                            alert("Sale already added on this date...!!!");
                            // $(this).datepicker("setDate", null);
                            $("#gi_date").focus();
                            $("#gi_date").val("");
                        } else {
                            $("#m_name").focus();
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("AJAX Error:", status, error);
                    },
                });
                $.ajax({
                    url: "/getDryday",
                    type: "post",
                    data: {
                        ddate: dateText,
                    },
                    dataType: "json",
                    success: function (res) {
                        console.log(res);
                        if (res.success && res.DryDays.length > 0) {
                            const dryDay = res.DryDays[0];
                            const eventName = dryDay.Event_Name;
                            const eventDate = dryDay.Event_Date;

                            if (
                                confirm(
                                    `This date is marked as a Dry Day: "${eventName}" on ${eventDate} . \nDo you want to continue?`
                                )
                            ) {
                                $("#m_name").focus();
                            } else {
                                $("#gi_date").focus();
                                $("#gi_date").val("");
                            }
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("AJAX Error:", status, error);
                    },
                });
            },
        });
        // $("#second > tbody").empty();
    } else {
        $(this).datepicker({
            dateFormat: "dd-M-yy",
            changeMonth: true,
            changeYear: true,
            minDate: -7,
            maxDate: 0,
            beforeShow: function (input, inst) {
                if (usrid == "1") {
                    // minqar can edit any date
                    $(this).datepicker("option", "minDate", null);
                    //$(this).datepicker('option', 'minDate', lastSaleDate);
                } else if (usrid == "2") {
                    // sandeep can add/edit 90 days
                    $(this).datepicker("option", "minDate", -365);
                    //$(this).datepicker('option', 'minDate', lastSaleDate);
                } else if (usrid == "58") {
                    // swapnil(58) can add/edit 90 days
                    $(this).datepicker("option", "minDate", -90);
                } else if (usrid == "71") {
                    // amit can add/edit 90 days
                    $(this).datepicker("option", "minDate", -90);
                    //$(this).datepicker('option', 'minDate', lastSaleDate);
                } else if (usrid == "121") {
                    // raghunath(121) can add/edit 90 days
                    $(this).datepicker("option", "minDate", -365);
                } else if (usrid == "65") {
                    // nidhi(65) can add/edit 90 days
                    $(this).datepicker("option", "minDate", -90);
                } else if (usrid == "117") {
                    // nisha(117) can add/edit 90 days
                    $(this).datepicker("option", "minDate", -90);
                    //if (data4company == 95) {
                    //  $(this).datepicker('option', 'minDate', -630);
                    //}
                    //$(this).datepicker('option', 'minDate', lastSaleDate);
                } else if (usrid == "187") {
                    // Vijay can add/edit 90 days
                    $(this).datepicker("option", "minDate", -90);
                    //$(this).datepicker('option', 'minDate', lastSaleDate);
                } else {
                    // other can add/edit 7 days
                    $(this).datepicker("option", "minDate", -7);
                    //$(this).datepicker('option', 'minDate', lastSaleDate);
                }
            },
        });
    }
});

$(document).on("focus", ".autocomplete", function (e) {
    var date = $("#gi_date").val() != "" ? $("#gi_date").val() : "";
    console.log(date);
    $("#m_name")
        .autocomplete({
            minLength: 2,
            autoFocus: true,
            delay: 0,
            source: function (request, response) {
                // console.log(request);
                $.ajax({
                    url: "/p-autocomplete",
                    type: "post",
                    dataType: "json",
                    async: false,
                    data: {
                        term: request.term,
                        date: date,
                        limit: 15,
                    },
                    success: function (data) {
                        response(data.GItem);
                        console.log(data.GItem);
                    },
                    error: function (xhr, status, error) {
                        console.log("AJAX request failed: ", status, error);
                    },
                }); // end of ajax
            },

            select: function (event, ui) {
                // console.log(ui);
                $("#m_id").val(ui.item.id);
                $("#m_name").val(ui.item.value);
                $("#m_type").val(ui.item.type);
                let extra = ui.item.extra;
                let pieces = extra.split(",");
                // delete all items from size & ulist
                $("#m_size option").remove();
                $("#ulist option").remove();
                for (i = 0; i < pieces.length; i++) {
                    let brkpcs = pieces[i].split(":");
                    let txt =
                        brkpcs[1] + " (" + brkpcs[3] + ") Rs. " + brkpcs[5];
                    // console.log(brkpcs);

                    if (brkpcs[8] > 0) {
                        $("#m_size").append(
                            `<option value='${pieces[i]}'>${txt}</option>`
                        );
                    }
                }

                $("#m_fqty").val(0);
                $("#m_sqty").val("");
                // if item is being edited make ADD button disabled //
                if ($("#m_type").val() != "edit") {
                    $("#m_btn1").prop("disabled", false);
                } else {
                    $("#m_btn1").prop("disabled", true);
                }
                setRate();
                //event.stopPropagation();
                //event.preventDefault();
                $("#m_size").focus();
            },
        })
        .autocomplete("instance")._renderItem = function (ul, item) {
        // console.log(ul);
        // console.log(item.id);
        return $("<li>")
            .append("<div>" + item.id + " -  " + item.value + "</div>")
            .appendTo(ul);
    };
});

var windowobj = null;

function showHistory(sid = null) {
    let m_id = $("#m_id").val();
    let m_sid = sid === null ? $("#m_sid").val() : sid;
    // console.log(m_sid);
    // let nextPHP = "showHistory.php";
    // let nextPHP = "NewShowHistroy.php";
    let nextPHP = "/show-history";
    // let nextPHP = "TestShowHistoy.php";
    if (!(windowobj == null || windowobj.closed)) {
        windowobj.close();
    }
    let url =
        nextPHP + "?m_id=" + m_id + "&m_sid=" + m_sid + "&rnd=" + Math.random();
    windowobj = PopupCenter(url, "searchWindow", 1000, 500);
}

function fetchItem(putID, putName) {
    var nextPHP = "findMyItem2.php";
    if (!(windowobj == null || windowobj.closed)) {
        windowobj.close();
    }
    var url =
        nextPHP +
        "?putID=" +
        putID +
        "&putName=" +
        putName +
        "&rnd=" +
        Math.random();
    windowobj = PopupCenter(url, "searchWindow", 768, 400);
}

function addItem() {
    var rowCount = $("#second > tbody > tr").length;
    var entry_type = $("#entry_type").val();
    var id = $("#m_id").val();
    var sid = $("#m_sid").val();
    var name = $("#m_name").val();
    var type = $("#m_type").val();
    var size = $("#m_size").val();
    // if size has more than 1 item & item is not selected from list//
    if (size == "0" || size == "") {
        alert("Please select size...!!!");
        $("#m_size").focus();
        return;
    }
    var pieces = size.split(":");
    var rate = parseFloat($("#m_rate").val());
    var rrate = parseFloat($("#m_rrate").val());
    var irate = parseFloat($("#m_irate").val());
    var fqty = $("#m_fqty").val();
    var sqty = $("#m_sqty").val();
    var irate = parseFloat($("#m_irate").val());
    var gru = parseFloat($("#m_gru").val());
    var giu = parseFloat($("#m_giu").val());
    var stock = parseFloat($("#m_stock").val());
    var ulist = $("#ulist").val();
    // 1btl=180ml should be as 1btl=1btl, below line changes ratio //
    if (giu == 180) giu = 1.0;
    // **** start of duplicate item check *** //
    var flag = false;
    var t_fqty = 0;
    var t_sqty = 0;
    $("#second > tbody > tr").each(function (index, row) {
        var i_id = $(row).find("td:eq(7)").text();
        var i_sid = $(row).find("td:eq(8)").text();
        // check duplication of item, don't allow same item more than one in a same GRN //
        if (id == i_id && sid == i_sid) {
            var action = confirm(
                name +
                    " " +
                    "is already added in list. Are you sure to add it again?"
            );
            if (action == false) {
                flag = true;
                return;
            }
            if (entry_type == "new") {
                t_fqty = parseFloat($(this).find("td:eq(4)").text());
                t_sqty = parseFloat($(this).find("td:eq(5)").text());
            }
        }
    });
    if (flag) return;
    fqty = parseFloat(fqty);
    sqty = parseFloat(sqty);
    if (isNaN(fqty) || fqty < 0) {
        alert("Invalid Free Qty...!!!");
        $("#m_fqty").focus();
        return;
    }
    // console.log(sqty);
    if (isNaN(sqty) || sqty < 0) {
        alert("Invalid Sale Qty...!!!1");
        // console.log("abc");
        $("#m_sqty").focus();
        return;
    }
    // is QTY ok //
    if (!isQtyOk(fqty, gru, giu)) {
        alert("Invalid Pegs in Qty...!!!");
        $("#m_fqty").focus();
        return;
    }
    if (!isQtyOk(sqty, gru, giu)) {
        alert("Invalid Pegs in Qty...!!!");
        $("#m_sqty").focus();
        return;
    }
    // bottle to bottle item should not be in peg //
    if (gru == giu) {
        if (Math.floor(fqty) != fqty) {
            alert("Bottle to Bottle item. Please enter in bottle only...!!!");
            return;
        }
        if (Math.floor(sqty) != sqty) {
            alert("Bottle to Bottle item. Please enter in bottle only...!!!");
            return;
        }
    }
    //alert(fqty+sqty+t_fqty+t_sqty);
    if (
        inpegs(fqty + sqty + t_fqty + t_sqty, gru, giu) >
        inpegs(stock, gru, giu)
    ) {
        alert("Quantity can not exceed to Current Stock...!!!");
        return;
    }
    var totalPegs = inpegs(sqty, gru, giu);
    var total = rate * totalPegs;
    $("#second tbody").append(`
      <tr onClick='fillValue(this);'>
       <td align='center'>${rowCount + 1}</td>
       <td>${name}</td>
       <td>${pieces[1] + " (" + pieces[3] + ") Rs. " + pieces[5]}</td>
       <td align='right'>${rate.toFixed(2)}</td>
       <td align='right'>${fqty.toFixed(2)}</td>
       <td align='right'>${sqty.toFixed(2)}</td>
       <td align='right'>${total.toFixed(3)}</td>
       <td style='display: none;'>${id}</td>
       <td style='display: none;'>${sid}</td>
       <td style='display: none;'>${size}</td>
       <td style='display: none;'>${type}</td>
       <td style='display: none;'>${gid}</td>
      </tr>
    `);
    // make master adding row to blank //
    $("#m_id").val("");
    $("#m_sid").val("");
    $("#m_name").val("");
    $("#m_type").val("");
    $("#m_size").empty();
    $("#ulist").empty();
    $("#m_stock").val("");
    $("#m_rate").val("");
    $("#m_fqty").val(0);
    $("#m_sqty").val("");
    $("#m_runit").val("");
    $("#m_iunit").val("");
    $("#m_rrate").val("");
    $("#m_irate").val("");
    $("#m_gru").val("");
    $("#m_giu").val("");
    $("#m_cstock").val("");
    $("#m_type").val("");
    $("#sizeName").val("");
    $("#typeName").val("");
    $("#gid").val("");
    $("#m_name").focus();
    makeTotal();
}

function fillValue(row) {
    $("#m_size").empty();
    $("#ulist").empty();
    // console.log(row);
    //var x = $('#second > tbody > tr')[row];
    let name = $(row).find("td:eq(1)").text();
    let size = $(row).find("td:eq(2)").text();
    let rate = $(row).find("td:eq(3)").text();
    let fqty = $(row).find("td:eq(4)").text();
    let sqty = $(row).find("td:eq(5)").text();
    let id = $(row).find("td:eq(7)").text();
    let sid = $(row).find("td:eq(8)").text();
    let extra = $(row).find("td:eq(9)").text();
    let type = $(row).find("td:eq(10)").text();
    let gid = $(row).find("td:eq(11)").text();
    let pieces = extra.split(":");
    let runit = pieces[1];
    let iunit = pieces[2];
    let rrate = pieces[4];
    let irate = pieces[5];
    let gru = pieces[6];
    let giu = pieces[7];
    let cstock = pieces[8];
    // console.log(gid);

    // change stock to bottle.peg
    let calcStock = [];

    if ($("#entry_type").val() == "new" || $("#entry_type").val() == "edit") {
        let gi_id = $("#gi_id").val();
        let gi_date = $("#gi_date").val();
        let m_id = id;
        $.ajax({
            url: "/getItemStock",
            type: "get",
            async: false,
            data: {
                gi_id: gi_id,
                gi_date: gi_date,
                m_id: m_id,
            },
            dataType: "json",
            success: function (data) {
                $.each(data, function (i, v) {
                    calcStock.push(v);
                });
                // console.log(calcStock);
            },
            error: function (xhr, status, error) {
                console.log("AJAX request failed: ", status, error); // Log any error that occurs
            },
        });
    }

    if ($("#entry_type").val() == "new" || $("#entry_type").val() == "edit") {
        let chk_id = sid;
        // console.log(sid);
        calcStock.forEach((ele) => {
            if (ele.sid == chk_id) {
                cstock = ele.stock;
                typeName = ele.typeName;
                relation = ele.Relation;
                // console.log(ele.sid);
                gid = ele.gid;
            }
        });
    }
    cstock = bottle2bNp(giu / gru, cstock);
    //$('#m_row').val(row);
    // console.log(sid);
    // console.log(gid);

    $("#m_row").val($(row).index());
    $("#m_id").val(id);
    $("#m_sid").val(sid);
    $("#m_type").val(type);
    $("#m_name").val(name);
    $("#m_rate").val(rate);
    $("#m_fqty").val(fqty);
    $("#m_sqty").val(sqty);
    $("#m_stock").val(cstock);
    $("#m_cstock").val(cstock);
    $("#m_runit").val(runit);
    $("#m_iunit").val(iunit);
    $("#m_rrate").val(rrate);
    $("#m_irate").val(irate);
    $("#m_gru").val(gru);
    $("#m_giu").val(giu);
    $("#m_size").append("<option value='" + extra + "'>" + size + "</option>");
    $("#ulist").append("<option value='1'>" + pieces[1] + "</option>");
    $("#ulist").append("<option value='2'>" + pieces[2] + "</option>");
    $("#ulist").append("<option value='3'>Peg</option>");
    $("#m_btn1").prop("disabled", true);
    $("#m_btn2").prop("disabled", false);
    $("#m_btn3").prop("disabled", false);
    $("#m_btn4").prop("disabled", false);
    $("#m_type").val("edit");
    $("#sizeName").val(pieces[3]);
    $("#typeName").val(typeName);
    $("#gid").val(gid);
    $("#m_sqty").focus();
    // console.log($("#m_sqty").val());
    //setRate();
}

function modifyItem() {
    let row = parseInt($("#m_row").val());
    let size = $("#m_size").val();
    let pieces = size.split(":");
    let id = $("#m_id").val();
    let sid = $("#m_sid").val();
    let type = $("#m_type").val();
    let name = $("#m_name").val();
    let sizeName = $("#sizeName").val();
    let typeName = $("#typeName").val();
    let gid = $("#gid").val();
    let rate = parseFloat($("#m_rate").val());
    //var sqty = $('#m_sqty').val();
    let stock = parseFloat($("#m_cstock").val());
    let fqty = $("#m_fqty").val();
    let sqty = $("#m_sqty").val();
    let runit = $("#m_runit").val();
    let iunit = $("#m_iunit").val();
    let rrate = $("#m_rrate").val();
    let irate = $("#m_irate").val();
    let gru = parseFloat($("#m_gru").val());
    let giu = parseFloat($("#m_giu").val());
    let ulist = $("#ulist").val();
    let sqtyInput = $("#m_sqty");

    // console.log(gru, giu);

    fqty = parseFloat(fqty);
    sqty = parseFloat(sqty);
    // console.log(sqty);
    if (isNaN(sqty) || sqty < 0) {
        alert("Invalid Sale Qty...!!!");
        $("#m_sqty").focus();
        return;
    }
    // console.log(this, typeName, sizeName, gru);

    checkQty(sqtyInput[0], typeName, sizeName, gru);
    let setsqty = parseFloat(sqtyInput.val());
    // let sizeNumber = sizeName.match(/\d+/)[0];
    // // let sizeNumber = sizeName.match(/\d+/);
    // // console.log(sizeName.match(/\d+/)[0]);
    // if (typeName === "Spirits") {
    //     if (sizeNumber >= 500 && Number.isFinite(sqty)) {
    //         sqty = modifyValue(sqty, gru);
    //         var setsqty = (sqty * 1).toFixed(2);
    //         $(this).val(setsqty);
    //     } else if (sizeNumber < 500 && Number.isInteger(sqty)) {
    //         var setsqty = (sqty * 1).toFixed(2);
    //         $(this).val(setsqty);
    //     } else {
    //         $(this).val("");
    //     }
    // } else if (typeName === "Wines") {
    //     if (sizeNumber == 750 && Number.isFinite(sqty)) {
    //         sqty = modifyValue(sqty, gru);
    //         // $(this).val(setsqty);
    //         // $(this).val((sqty * 1).toFixed(2));
    //         var setsqty = (sqty * 1).toFixed(2);
    //         $(this).val(setsqty);
    //     } else if (Number.isInteger(sqty)) {
    //         var setsqty = (sqty * 1).toFixed(2);
    //         $(this).val(setsqty);
    //     } else {
    //         $(this).val("");
    //     }
    // } else {
    //     if (Number.isInteger(sqty)) {
    //         var setsqty = (sqty * 1).toFixed(2);
    //         $(this).val(setsqty);
    //     } else {
    //         $(this).val("");
    //     }
    // }
    // console.log(sizeNumber, typeName, sqty, giu, setsqty);
    // console.log(setsqty);

    // if (isNaN(setsqty) || setsqty < 0) {
    //   alert("Invalid Sale Qty...!!!3");
    //   $("#m_sqty").focus();
    //   return;
    // }
    add = fqty + setsqty;

    // console.log(setsqty);
    if (add > stock) {
        alert("Quantity can not exceed to Current Stock...!!!");
        return;
    }
    if (isNaN(add) || add == 0) {
        alert("Quantity cannot be zero...!!!");
        $("#m_sqty").focus();
        return;
    }

    var totalPegs = inpegs(setsqty, gru, giu);
    var total = rate * totalPegs;
    var x = $("#second tbody tr").eq(row);
    $(x).find("td:eq(1)").html(name);
    $(x)
        .find("td:eq(2)")
        .html(pieces[1] + " (" + pieces[3] + ") Rs. " + pieces[5]);
    $(x).find("td:eq(3)").html(rate.toFixed(2));
    $(x).find("td:eq(4)").html(fqty.toFixed(2));
    $(x).find("td:eq(5)").html(setsqty);
    $(x).find("td:eq(6)").html(total.toFixed(2));
    $(x).find("td:eq(7)").html(id);
    $(x).find("td:eq(8)").html(sid);
    $(x).find("td:eq(9)").html(size);
    $(x).find("td:eq(10)").html(type);
    $(x).find("td:eq(11)").html(gid);
    // initialize to blank //
    $("#m_id").val("");
    $("#m_sid").val("");
    $("#m_name").val("");
    $("#m_type").val("");
    $("#m_size").empty();
    $("#ulist").empty();
    $("#m_stock").val("");
    $("#m_cstock").val("");
    $("#m_rate").val("");
    $("#m_fqty").val(0);
    $("#m_sqty").val("");
    $("#m_runit").val("");
    $("#m_iunit").val("");
    $("#m_rrate").val("");
    $("#m_irate").val("");
    $("#m_gru").val("");
    $("#m_giu").val("");
    $("#m_btn1").prop("disabled", false);
    $("#m_btn2").prop("disabled", true);
    $("#m_btn3").prop("disabled", true);
    $("#m_btn4").prop("disabled", true);
    $("#sizeName").val("");
    $("#typeName").val("");
    $("#gid").val("");
    $("#m_type").val("");
    makeTotal();
}

function deleteItem() {
    var row = parseInt($("#m_row").val());
    $("#second > tbody > tr")[row].remove();
    $("#m_id").val("");
    $("#m_sid").val("");
    $("#m_name").val("");
    $("#m_type").val("");
    $("#m_size").empty();
    $("#ulist").empty();
    $("#m_rate").val("");
    $("#m_fqty").val(0);
    $("#m_sqty").val("");
    $("#m_stock").val("");
    $("#m_runit").val("");
    $("#m_iunit").val("");
    $("#m_rrate").val("");
    $("#m_irate").val("");
    $("#m_gru").val("");
    $("#m_giu").val("");
    $("#m_cstock").val("");
    $("#m_btn1").prop("disabled", false);
    $("#m_btn2").prop("disabled", true);
    $("#m_btn3").prop("disabled", true);
    $("#m_type").val("");
    reorderItem();
    makeTotal();
}

function reorderItem() {
    $("#second > tbody > tr").each(function (index, row) {
        $(this)
            .find("td:eq(0)")
            .text(index + 1);
    });
}

function makeTotal() {
    var total = 0.0;
    //var totalRows = $('#second tbody tr').length;
    var rowCount = $("#second > tbody > tr").length;
    $("#second > tbody > tr").each(function (index, row) {
        total = total + parseFloat($(this).find("td:eq(6)").text());
    });
    //$('#totitem').val(rowCount - 1);
    $("#totitem").val(rowCount);
    $("#totamt").val(total.toFixed(2));
    // set to 0.00 if NaN //
    if (isNaN($("#totitem").val())) {
        $("#totitem").val(0.0);
    }
    // set to 0.00 if NaN //
    if (isNaN($("#totamt").val())) {
        $("#totamt").val(0.0);
    }
    // disable submit button when no item in list otherwise enable it //
    if ($("#totitem").val() >= 1) {
        $("#2").prop("disabled", false);
    } else {
        $("#2").prop("disabled", true);
    }
}

function abortme() {
    $("#m_id").val("");
    $("#m_name").val("");
    $("#m_type").val("");
    $("#m_iunit").val("");
    $("#m_unitname").val("");
    $("#m_rate").val("");
    $("#m_fqty").val(0);
    $("#m_sqty").val("");
    $("#m_conv").val("");
    $("#m_btn1").prop("disabled", false);
    $("#m_btn2").prop("disabled", true);
    $("#m_btn3").prop("disabled", true);
    $("#m_btn4").prop("disabled", true);
    $("#m_type").val("");
    $("#m_size").empty();
    $("#ulist").empty();
    $("#m_stock").val("");
    $("#m_cstock").val("");
}

function setRate() {
    let entry_type = $("#entry_type").val();
    let gi_id = $("#gi_id").val();
    let m_id = $("#m_id").val();
    // duplicate check & alert
    $("#second > tbody > tr").each(function (index, row) {
        // console.log(row);
        if (m_id == $(row).find("td:eq(7)").text()) {
            alert("Item already exists in list");
        }
    });
    let type = $("#m_type").val();
    let size = $("#m_size").val();
    // console.log(size);
    if (size != null) {
        let pieces = size.split(":");
        $("#ulist").empty();
        $("#ulist").append("<option value='1'>" + pieces[1] + "</option>");
        $("#ulist").append("<option value='2'>" + pieces[2] + "</option>");
        $("#ulist").append("<option value='3'>Peg</option>");

        // console.log(pieces);

        //var munit = $('#m_unit').val();
        let sid = parseFloat(pieces[0]);
        let runit = parseFloat(pieces[1]);
        let iunit = parseFloat(pieces[2]);
        let rrate = parseFloat(pieces[4]);
        let irate = parseFloat(pieces[5]);
        let gru = parseFloat(pieces[6]);
        let giu = parseFloat(pieces[7]); //relation
        let curstock = parseFloat(pieces[8]);

        //alert(curstock);
        $("#m_sid").val(sid);
        $("#m_runit").val(runit);
        $("#m_iunit").val(iunit);
        $("#m_rrate").val(rrate);
        $("#m_irate").val(irate);
        $("#m_cstock").val(curstock);
        $("#m_gru").val(gru);
        $("#m_giu").val(giu);
        // $("#m_stock").val(bottle2bNp(giu / gru, curstock));
        $("#m_stock").val(bottle2bNp(gru, curstock)); //1st change
        // console.log($("#m_stock").val());

        $("#m_rate").val(irate);
    }
    //$('#m_sqty').focus();
    // for edit only -> calculate stock upto the gin
    let calcStock = [];
    if (entry_type == "new" || entry_type == "edit") {
        //if (entry_type == 'edit') {
        let gi_date = $("#gi_date").val();
        $.ajax({
            url: "/getItemStock",
            type: "get",
            async: false,
            data: {
                gi_id: gi_id,
                gi_date: gi_date,
                m_id: m_id,
            },
            dataType: "json",
            success: function (data) {
                // console.log(data);
                $.each(data, function (i, v) {
                    calcStock.push(v);
                });
            },
        });
        // console.log(calcStock);
    }

    // entry date stock end here
    if (size != "") {
        $("#myModalLabel").html($("#m_name").val());
        $("#myModal").find(".modal-body").html(`
        <h5 style='display: none; color: white; background-color: red; padding: 4px;'>Qty in peg not allowed for a bottle to bottle item</h5>
	<table class='table table-sm table-hover mb-0' id='dataTable'>
         <thead class='table-dark'>
          <tr>
           <th width='20%'>Size</th>
           <th>Stock</th>
           <th>Rate</th>
           <th>Free Qty</th>
           <th>Sale Qty</th>
           <th></th>
          </tr>
         </thead>
         <tbody>
         </tbody>
        </table>
        <p class='p-0 m-0'><i class="fas fa-wine-glass-alt"></i> = a bottle to bottle item only.</p>
        <p class='p-0 m-0'><i class="fas fa-glass-cheers"></i> = a bottle & peg (both) item.</p>
      `);
        $("#m_size option").each(function (index, obj) {
            let obj_value = obj.value;
            let pcs = obj_value.split(":");
            let obj_desc = pcs[1] + " (" + pcs[3] + ") Rs. " + pcs[5];
            let gru = parseFloat(pcs[6]);
            let giu = parseFloat(pcs[7]);
            let curstock = parseFloat(pcs[8]);
            if (entry_type == "new" || entry_type == "edit") {
                let chk_id = pcs[0];
                calcStock.forEach((ele) => {
                    if (ele.sid == chk_id) {
                        curstock = ele.stock;
                        typeName = ele.typeName;
                        relation = ele.Relation;
                        gid = ele.gid;
                    }
                });
            }
            $("#m_stock").val(curstock);
            let stock = curstock;
            let rate = pcs[5];
            let max_pegs = gru == 1 ? 0 : gru;
            let icon =
                max_pegs > 0
                    ? "<i class='fa-solid fa-champagne-glasses'></i>"
                    : "<i class='fa-solid fa-wine-glass'></i>";
            if (stock <= 0) return;
            $("#dataTable > tbody").append(
                `
	  <tr>
           <td style='display: none;'>${pcs[0]}</td>
           <td style='display: none;'>${obj_value}</td>
           <td style='display: none;'>${obj_desc}</td>
           <td class='text-center'>${icon} ${pcs[3]}</td>
           <td><input class='form-control text-end' type='text' name='ii_stock[]'
          value='${stock.toFixed(2)}' readonly></td>
           <td><input class='form-control text-end input-qty' type='text' name='ii_rate[]' value='${rate}' onFocus='this.select();' autocomplete='off'></td>
           <td><input class='form-control text-end input-qty' type='text' name='ii_fqty[]' value='0' onFocus='this.select();' autocomplete='off'` +
                    (stock == 0 ? " readonly" : "") +
                    `></td>
           <td><input class='form-control text-end input-qty' type='text' name='ii_sqty[]' value='0'  onFocus='this.select();' 
          onBlur='checkQty(this, "${typeName}", "${pcs[3]}", "${relation}");' 
          onKeyup="if(event.key === 'Enter'){ checkQty(this, '${typeName}', '${pcs[3]}', '${relation}'); }"  autocomplete='off'` +
                    (stock == 0 ? " readonly" : "") +
                    `></td>
           <td><button class='btn btn-sm btn-danger' type='button' onClick='showHistory(${pcs[0]});'>History</button></td>
           <td style='display: none;'>${gru}</td>
           <td style='display: none;'>${typeName}</td>
           <td style='display: none;'>${gid}</td>
          </tr>
        `
            );
            if (index == 0) $("#m_stock").val(stock);
        });
        let myModal = document.getElementById("myModal");
        let myInput = $("#dataTable > tbody > tr:eq(0)").find("td:eq(7) input");
        $("#myModal").modal("show");
        myModal.addEventListener("shown.bs.modal", function (event) {
            myInput.focus();
        });
    }
}

function modifyValue(value, relationValue) {
    let intValue = Math.floor(value);
    let decimalValue = Math.round((value - intValue) * 100);
    // console.log(relationValue);
    let divisibleValue = Math.floor(decimalValue / relationValue);
    let beforeDecimal = intValue + divisibleValue;
    let afterDecimal = (decimalValue - divisibleValue * relationValue) / 100;
    return beforeDecimal + afterDecimal;
}
function checkQty(element, typename, sizeName, relationId) {
    let userEnteredValue = Number($(element).val());
    // console.log(typename, relationId, sizeName, userEnteredValue);
    let sizeNumber = sizeName.match(/\d+/);
    if (userEnteredValue != "" || userEnteredValue != 0) {
        if (typename === "Spirits") {
            if (sizeNumber >= 500 && Number.isFinite(userEnteredValue)) {
                userEnteredValue = modifyValue(userEnteredValue, relationId);
                $(element).val((userEnteredValue * 1).toFixed(2));
            } else if (sizeNumber < 500 && Number.isInteger(userEnteredValue)) {
                $(element).val((userEnteredValue * 1).toFixed(2));
            } else {
                alert("Enter valid input");
                $(element).val("");
                $(element).focus();
                setTimeout(function () {
                    $(element).select();
                }, 10);
            }
        } else if (typename === "Wines") {
            if (sizeNumber == 750 && Number.isFinite(userEnteredValue)) {
                userEnteredValue = modifyValue(userEnteredValue, relationId);
                $(element).val((userEnteredValue * 1).toFixed(2));
            } else if (Number.isInteger(userEnteredValue)) {
                $(element).val((userEnteredValue * 1).toFixed(2));
            } else {
                alert("Enter valid input");
                $(element).val("");
                $(element).focus();
                setTimeout(function () {
                    $(element).select();
                }, 10);
            }
        } else {
            if (Number.isInteger(userEnteredValue)) {
                $(element).val((userEnteredValue * 1).toFixed(2));
            } else {
                alert("Enter valid input");
                $(element).val("");
                $(element).focus();
                setTimeout(function () {
                    $(element).select();
                }, 10);
            }
        }
    }
}

$('input[id^="m_sqty"]').on("blur", function (event) {
    let typename = $("#typeName").val();
    let relationId = $("#m_gru").val();
    let sizeName = $("#sizeName").val();
    checkQty(this, typename, sizeName, relationId);
});

function convertQty() {
    var ulist = $("#ulist").val();
    var stock = parseFloat($("#m_cstock").val());
    var gru = parseFloat($("#m_gru").val());
    var giu = parseFloat($("#m_giu").val());
    switch (ulist) {
        case "1": // Goods Receive Unit
            var bottles = parseInt(stock);
            var pegs = ((stock - bottles) * (giu / gru)) / 3000;
            $("#m_stock").val((bottles + pegs).toFixed(2));
            break;
        case "2": // Goods Issue Unit
            $("#m_stock").val(((giu / gru) * stock).toFixed(2));
            break;
        case "3": // Peg
            var ml = (giu / gru) * stock;
            $("#m_stock").val((ml / 30).toFixed(2));
            break;
    }
}

function addRecordOnEnter(e) {
    var m_type = $("#m_type").val();
    var keycode;
    if (window.event) {
        keycode = window.event.keyCode;
    } else if (e) {
        keycode = e.which;
    } else {
        return true;
    }
    if (keycode == 13) {
        if (m_type == "edit") {
            // console.log("btn hit");
            document.getElementById("m_btn2").click();
        } else {
            // document.getElementById("m_btn1").click();
        }
        return false;
    }
}

function isQtyOk(qty, gru, giu) {
    let usrid = $("#usrid").val();
    let bottles = parseInt(qty);
    let pegs = (parseFloat(qty) - bottles).toFixed(2) * 100;
    let type = $("#m_type").val();
    // if type is WINE pegs should be multiple of 5 //
    //if (usrid > 2 && type == 2 && (pegs % 5) > 0) {
    if (type == 2 && pegs % 5 > 0) {
        alert(
            "Item is a WINE pegs should be a multiple of 5 because (1 Glass = 5 Pegs)"
        );
        return false;
    }
    if (pegs > giu / 30) {
        return false;
    } else {
        return true;
    }
}

function bottle2bNp(ratio, qty) {
    var pegsInBottle = ratio / 30;
    var bottle = parseInt(qty);
    var ml = qty - bottle;
    var pegs = (ml * ratio) / 30;
    // if pegs are greater than a pegs in bottle qty, convert it to a bottle //
    while (pegs >= pegsInBottle) {
        bottle = bottle + 1;
        pegs = pegs - pegsInBottle;
    }
    pegs = pegs / 100;
    var converted = bottle + pegs;
    return parseFloat(converted.toFixed(3));
}

// Convert Qty in total pegs
function inpegs(qty, gru, giu) {
    // if item is bottle to bottle //
    if (gru == giu) return qty;
    var ratio = giu / gru;
    var bottles = parseInt(qty);
    var pegs = (qty - bottles) * 100;
    var totalPegs = ((bottles * ratio) / 30 + pegs).toFixed(2);
    return parseFloat(totalPegs);
}

function inbottles(qty, gru, giu) {
    var ratio = gru / giu;
    var bottles = parseInt(qty);
    var pegs = (qty - bottles) * 100;
    var pegs_in_bottle = pegs * 30 * ratio;
    //var bottles = (bottles + pegs_in_bottle).toFixed(2);
    var bottles = (bottles + pegs_in_bottle).toFixed(5);
    return parseFloat(bottles);
}

// if qty is more than pegs, adjust qty
// 1 bottle = 750 ml (25 pegs)
// if qty is 0.40 convert it to 1.15
function setqty(qty, max_pegs) {
    let wqty = parseInt(qty); // qty in whole number
    let dqty = qty - wqty; // qty in decimal
    let pegs = parseInt(dqty * 100);
    if (pegs > max_pegs) {
        wqty = wqty + parseInt(pegs / max_pegs) + (pegs % max_pegs) / 100;
    } else {
        wqty = qty;
    }
    return wqty;
}

function checkData() {
    if ($("#2").val() == "New") return "pass";
    let data4company = $("#data4company").val();
    if ($("#2").val() == "Edit") {
        var usrid = $("#usrid").val();
        var nodays = $("#nodays").val();
        if (usrid == 2) {
            if (nodays > 365) {
                alert("A Sale older than 365 days can not be Edited...!!!");
                return false;
            }
        } else if (usrid == 58) {
            if (nodays > 90) {
                alert("A Sale older than 90 days can not be Edited...!!!");
                return false;
            }
        } else if (usrid == 71) {
            if (nodays > 90) {
                alert("A Sale older than 90 days can not be Edited...!!!");
                return false;
            }
        } else if (usrid == 117) {
            if (nodays > 90) {
                alert("A Sale older than 90 days can not be Edited...!!!");
                return false;
            }
        } else if (usrid == 121) {
            if (nodays > 365) {
                alert("A Sale older than 365 days can not be Edited...!!!");
                return false;
            }
        } else if (usrid == "187") {
            if (nodays > 90) {
                alert("A Sale older than 90 days can not be Edited...!!!");
                return false;
            }
        } else if (usrid > 2) {
            if (nodays > 7) {
                alert("A Sale older than 7 days can not be Edited...!!!");
                return false;
            }
        }
        return "pass";
    }
    var html = "<table border='0'>";
    $("#second > tbody > tr").each(function (index, row) {
        var rate = $(this).find("td:eq(3)").text();
        var fqty = $(this).find("td:eq(4)").text();
        var sqty = $(this).find("td:eq(5)").text();
        var total = $(this).find("td:eq(6)").text();
        var i_id = $(this).find("td:eq(7)").text();
        var i_sid = $(this).find("td:eq(8)").text();
        var extra = $(this).find("td:eq(9)").text();
        var gid = $(this).find("td:eq(11)").text();
        var pcs = extra.split(":");
        var gru = pcs[6];
        var giu = pcs[7];
        var ufqty = fqty;
        var usqty = sqty;
        // fqty = inbottles(fqty, gru, giu);
        // sqty = inbottles(sqty, gru, giu);
        var dataStr =
            gid +
            ":" +
            i_id +
            ":" +
            i_sid +
            ":" +
            rate +
            ":" +
            ufqty +
            ":" +
            usqty +
            ":" +
            fqty +
            ":" +
            sqty +
            ":" +
            total;
        html +=
            "<input type='hidden' name='dataStr[]' value='" + dataStr + "'>";
    });
    $("#postdata").html(html);
    $("#QCO").val("PASSED");

    let gi_date = $("#gi_date").val();
    let dryday_name = "";
    if (gi_date == "") {
        alert("Please select Sale Date...!!!");
        $("#gi_date").focus();
        return false;
    }

    $.ajax({
        url: "/getDryday",
        type: "get",
        async: false,
        data: {
            ddate: gi_date,
        },
        dataType: "json",
        success: function (data) {
            $.each(data, function (index, value) {
                if (value.ddname != "") {
                    dryday_name = value.ddname;
                }
            });
        },
    });

    if (dryday_name != "") {
        if (
            confirm(gi_date + " is a DRY DAY because of " + dryday_name) ==
            false
        ) {
            return false;
        }
    }
    var totitem = parseInt($("#totitem").val());
    if (isNaN(totitem) || totitem <= 0) {
        alert("Item list can not be empty...!!!");
        $("#m_name").focus();
        return false;
    }
    var totalRows = $("#second tbody tr").length;

    return "pass";
}

// $(document).ready(function () {
//   $("#mainform").on("submit", function (e) {
//     if (checkData() !== "pass") {
//       e.preventDefault();
//     }
//   });
// });

$(document).ready(function () {
    let isSubmitting = false;

    $("#mainform").on("submit", function (e) {
        if (isSubmitting) {
            e.preventDefault();
            return;
        }

        if (checkData() !== "pass") {
            e.preventDefault();
        } else {
            isSubmitting = true;
            $(this)
                .find("button[type='submit'], input[type='submit']")
                .prop("disabled", true);
        }
    });
});

function setDryDay() {
    sendDryDayRequest(2);
}

function doExpr(qty, gru, giu) {
    var pegsinbottle = 0;
    if (giu != gru) {
        pegsinbottle = giu / gru / 30;
    }
    var bottles = 0;
    var pegs = 0;
    var pieces = qty.split("+");
    for (i = 0; i < pieces.length; i++) {
        var tpiece = pieces[i].split(".");
        var tpvar0 = parseFloat(tpiece[0]);
        var tpvar1 = parseFloat(tpiece[1]);
        bottles += isNaN(tpvar0) ? 0 : tpvar0;
        pegs += isNaN(tpvar1) ? 0 : tpvar1;
    }
    while (pegs >= pegsinbottle) {
        bottles += 1;
        pegs = pegs - pegsinbottle;
    }
    qty = bottles + pegs / 100;
    return qty;
}

function checkEdit() {
    var editdays = parseInt($("#editdays").val());
    var nodays = parseInt($("#nodays").val());
    if (nodays > editdays) {
        alert(
            "A GIN older than " +
                editdays +
                " days can not be Edited/Deleted...!!!"
        );
        return false;
    }
}

function checkDirect() {
    var gr_id = $("#gr_id").val();
    if (gr_id > 0) {
        alert(
            "This is a direct issue entry that can not be modified from here."
        );
        return false;
    }
}

function printMe() {
    $("#prnTD").hide();
    window.print();
}

function focusFindStr() {
    var field = $("#field").val();
    if (field == "gi_date") {
        $("#findstr").val("");
        $(document).on("focus", "#findstr", function (e) {
            $(this).datepicker({
                dateFormat: "dd-M-yy",
                changeMonth: true,
                changeYear: true,
            });
        });
    } else {
        $("#findstr").val("");
        $(document).on("focus", "#findstr", function (e) {
            $(this).datepicker("destroy");
        });
    }
    $("#findstr").focus();
}

/* function handle(event) {
    var keycode = (event.keyCode ? event.keyCode : event.which);
    //alert(keycode);
    if(keycode == '13'){
      $('#m_sqty').focus();
    }
  } */

$("#m_size").keydown(function (event) {
    if (event.which == 13) {
        //var text = $(this).val();
        //alert(text);
        //event.stopPropagation();
        $("#m_sqty").focus();
    }
});

/*
  $('#m_size').focusout(function(event) {
      $('#m_sqty').focus();
  });
*/
function resetModal() {
    $("#myModal").find(".modal-body").html("");
    $("#myModal").modal("hide");
    // make master adding row to blank //
    $("#m_id").val("");
    $("#m_sid").val("");
    $("#m_name").val("");
    $("#m_type").val("");
    $("#m_size").empty();
    $("#ulist").empty();
    $("#m_stock").val("");
    $("#m_rate").val("");
    $("#m_fqty").val(0);
    $("#m_sqty").val("");
    $("#m_runit").val("");
    $("#m_iunit").val("");
    $("#m_rrate").val("");
    $("#m_irate").val("");
    $("#m_gru").val("");
    $("#m_giu").val("");
    $("#m_cstock").val("");
    $("#m_type").val("");
    $("#m_name").focus();
    makeTotal();
}

async function getStock(id, calcStock) {
    let curstock = 0;
    $.each(calcStock, function (i, v) {
        if (id == v.sid) custock = v.stock;
    });
}

$(document).on("click", ".add-by-modal", function () {
    let m_type = $("#m_type").val();
    let flag = false;

    $('input[name="ii_sqty[]"]').each(function () {
        let element = this;
        let typename = $(element).closest("tr").find("td:eq(10)").text().trim();
        let relationId = parseInt(
            $(element).closest("tr").find("td:eq(9)").text().trim()
        );
        let sizeName = parseFloat(
            $(element)
                .closest("tr")
                .find("td:eq(3)")
                .text()
                .replace(" ml", "")
                .trim()
        );
        let userEnteredValue = Number($(element).val());

        // console.log(typename, relationId, sizeName, userEnteredValue);

        if (typename === "Spirits") {
            if (sizeName >= 500 && Number.isFinite(userEnteredValue)) {
                userEnteredValue = modifyValue(userEnteredValue, relationId);
                $(element).val(userEnteredValue.toFixed(2));
                flag = true;
            } else if (sizeName < 500 && Number.isInteger(userEnteredValue)) {
                $(element).val(userEnteredValue.toFixed(2));
                flag = true;
            } else {
                alert("Enter valid input");
                $(element).val("").focus();
                flag = false;
                return false;
            }
        } else if (typename === "Wines") {
            if (sizeName === 750 && Number.isFinite(userEnteredValue)) {
                userEnteredValue = modifyValue(userEnteredValue, relationId);
                $(element).val(userEnteredValue.toFixed(2));
                flag = true;
            } else if (Number.isInteger(userEnteredValue)) {
                $(element).val(userEnteredValue.toFixed(2));
                flag = true;
            } else {
                alert("Enter valid input");
                $(element).val("").focus();
                flag = false;
                return false;
            }
        } else {
            if (Number.isInteger(userEnteredValue)) {
                $(element).val(userEnteredValue.toFixed(2));
                flag = true;
            } else {
                alert("Enter valid input");
                $(element).val("").focus();
                flag = false;
                return false;
            }
        }
    });

    if (flag) {
        $("#dataTable > tbody > tr").each(function (index, row) {
            let item_id = $("#m_id").val();
            let name = $("#m_name").val();
            let item_sid = $(row).find("td:eq(0)").text();
            let desc = $(row).find("td:eq(1)").text();
            let size_desc = $(row).find("td:eq(2)").text();
            let stock = parseFloat($(row).find("td:eq(4) input").val());
            let rate = parseFloat($(row).find("td:eq(5) input").val());
            let fqty = parseFloat($(row).find("td:eq(6) input").val()) || 0;
            let sqty = parseFloat($(row).find("td:eq(7) input").val()) || 0;
            let max_pegs = parseInt($(row).find("td:eq(9)").text());
            let gid = parseInt($(row).find("td:eq(11)").text());

            let total_qty = fqty + sqty;
            let total = rate * total_qty;

            if (total_qty <= 0 || total_qty > stock) return;

            let rowCount = $("#second > tbody > tr").length;
            $("#second tbody").append(`
        <tr onClick='fillValue(this);'>
         <td class='text-center'>${rowCount + 1}</td>
         <td>${name}</td>
         <td class='text-center'>${size_desc}</td>
         <td class='text-end'>${rate.toFixed(2)}</td>
         <td class='text-end'>${fqty.toFixed(2)}</td>
         <td class='text-end'>${sqty.toFixed(2)}</td>
         <td class='text-end'>${total.toFixed(2)}</td>
         <td style='display: none;'>${item_id}</td>
         <td style='display: none;'>${item_sid}</td>
         <td style='display: none;'>${desc}</td>
         <td style='display: none;'>${m_type}</td>
         <td style='display: none;'>${gid}</td>
        </tr>
      `);
        });
    }
    resetModal();
});

// });

// Below code for Enter Press trigger a button click
// $(document).on(
//     "keyup",
//     ".add-by-modal, .btn-abort, .input-qty",
//     function (event) {
//         if (event.keyCode === 13) {
//             event.preventDefault();
//             $(".add-by-modal").click();
//         }
//         if (event.keyCode == 38) {
//             let element = $(this).prop("name");
//             let row = $(this).closest("tr").prev("tr");
//             $(row)
//                 .find("input[name='" + element + "'")
//                 .focus();
//         }
//         if (event.keyCode == 40) {
//             let element = $(this).prop("name");
//             let row = $(this).closest("tr").next("tr");
//             $(row)
//                 .find("input[name='" + element + "'")
//                 .focus();
//         }
//     }
// );

$(document).on(
    "keyup",
    ".add-by-modal, .btn-abort, .input-qty",
    function (event) {
        // console.log(event);
        if (event.keyCode === 13) {
            // console.log("run");

            event.preventDefault();
            $('input[name="ii_sqty[]"]').each(function () {
                let element = this;
                let typename = $(element)
                    .closest("tr")
                    .find("td:eq(10)")
                    .text()
                    .trim();
                let relationId = parseInt(
                    $(element).closest("tr").find("td:eq(9)").text().trim()
                );
                let sizeName = $(element)
                    .closest("tr")
                    .find("td:eq(3)")
                    .text()
                    .trim();
                checkQty(element, typename, sizeName, relationId);
                // console.log("runing", element, typename, sizeName, relationId);
            });
            $(".add-by-modal").click();
        }

        if (event.keyCode == 38) {
            let element = $(this).prop("name");
            let row = $(this).closest("tr").prev("tr");
            $(row)
                .find("input[name='" + element + "'")
                .focus();
        }
        if (event.keyCode == 40) {
            let element = $(this).prop("name");
            let row = $(this).closest("tr").next("tr");
            $(row)
                .find("input[name='" + element + "'")
                .focus();
        }
    }
);


function PopupCenter(url, title, w, h) {
    // Fixes dual-screen position                             Most browsers      Firefox
    const dualScreenLeft =
        window.screenLeft !== undefined ? window.screenLeft : screen.left;
    const dualScreenTop =
        window.screenTop !== undefined ? window.screenTop : screen.top;

    const width = window.innerWidth
        ? window.innerWidth
        : document.documentElement.clientWidth
        ? document.documentElement.clientWidth
        : screen.width;
    const height = window.innerHeight
        ? window.innerHeight
        : document.documentElement.clientHeight
        ? document.documentElement.clientHeight
        : screen.height;

    const systemZoom = width / window.screen.availWidth;
    const left = (width - w) / 2 / systemZoom + dualScreenLeft;
    const top = (height - h) / 2 / systemZoom + dualScreenTop;

    const newWindow = window.open(
        url,
        title,
        `
        scrollbars=yes,
        width=${w / systemZoom}, 
        height=${h / systemZoom}, 
        top=${top}, 
        left=${left}
        `
    );

    if (window.focus) newWindow.focus();
    return newWindow;
}

