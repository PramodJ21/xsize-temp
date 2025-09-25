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
        gr_date = $("#gr_date").val();
        gr_id = $("#gr_id").val();
        console.log(gr_id, gr_date);
        $.ajax({
            url: "/getEditPurchaseData",
            type: "post",
            data: {
                gr_id: gr_id,
                TP_Date: gr_date,
            },
            dataType: "json",
            success: function (response) {
                console.log("Purchase Details:", response);
                if (response && response.length > 0) {
                    response.forEach((item, index) => {
                        const rowCount = index;
                        const id = item.id; //GItem_Id
                        const name = item.value; //GItem_Name
                        const type = item.type; //Type_Id
                        const typeName = item.typeName;
                        const size = item.extra;
                        const pieces = item.extra.split(":");
                        const sid = parseFloat(pieces[0]); //sizeId
                        console.log(pieces);

                        const batch = item.Batch;
                        const mfg = item.Mfg;
                        let rate = parseFloat(pieces[5]) || 0;
                        let gid = parseInt(pieces[8]);
                        let qty = parseFloat(pieces[9]) || 0;

                        // console.log(rate);

                        const total = rate * qty;
                        const row = `
                           <tr onClick='fillValue(this);'>
                             <td class="text-nowrap" align='center'>${
                                 rowCount + 1
                             }</td>
                             <td class="text-nowrap">${name}</td>
                             <td class="text-nowrap">${
                                 pieces[1] +
                                 " (" +
                                 pieces[2] +
                                 ") " +
                                 pieces[3] +
                                 " ml"
                             }</td>
                             <td class="text-nowrap" align='center'>${batch}</td>
                             <td class="text-nowrap" align='center'>${mfg}</td>
                             <td class="text-nowrap" align='right'>${rate.toFixed(
                                 2
                             )}</td>
                             <td class="text-nowrap" align='right'>${qty.toFixed(
                                 2
                             )}</td>
                             <td class="text-nowrap" align='right'>${total.toFixed(
                                 2
                             )}</td>
                             <td style='display: none;'>${gid}</td>
                             <td style='display: none;'>${sid}</td>
                             <td style='display: none;'>${size}</td>
                             <td style='display: none;'>${typeName}</td>
                             <td style='display: none;'>${id}</td>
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
    let usrid = $("#usrid").val();
    let lastPurchaseDate = $("#lastPurchaseDate").val();
    lastPurchaseDate =
        lastPurchaseDate != "" ? new Date($("#lastPurchaseDate").val()) : -30;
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
            $("#m_name").focus();
        },
    });
});

$(document).on("focus", ".autocomplete", function (e) {
    $("#m_name")
        .autocomplete({
            minLength: 2,
            autoFocus: true,
            delay: 300,
            source: function (request, response) {
                $.ajax({
                    url: "/autocomplete",
                    type: "post",
                    dataType: "json",
                    async: false,
                    data: {
                        term: request.term,
                        limit: 15,
                    },
                    success: function (res) {
                        response(res.GItem);
                        console.log(res);
                    },
                    error: function (xhr, status, error) {
                        console.log("AJAX request failed: ", status, error);
                    },
                });
            },
            select: function (event, ui) {
                $("#m_id").val(ui.item.id);
                $("#m_name").val(ui.item.value);
                $("#m_type").val(ui.item.typeName);
                let extra = ui.item.extra;
                let pieces = extra.split(",");
                // delete all option from m_size
                $("#m_size option").remove();
                for (i = 0; i < pieces.length; i++) {
                    let brkpcs = pieces[i].split(":");
                    let txt =
                        brkpcs[1] + " (" + brkpcs[2] + ") " + brkpcs[3] + " ml";
                    //selectObj.options[j] = new Option(txt, pieces[i]);
                    //j += 1;
                    $("#m_size").append(
                        `<option value='${pieces[i]}'>${txt}</option>`
                    );
                }
                $("#m_rqty").val("");
                // if item is being edited make ADD button disabled //
                if ($("#m_type").val() != "edit") {
                    $("#m_btn1").prop("disabled", false);
                } else {
                    $("#m_btn1").prop("disabled", true);
                }
                $("#m_size").focus();
                setRate();
            },
        })
        .autocomplete("instance")._renderItem = function (ul, item) {
        return $("<li>")
            .append("<div>" + item.id + " -  " + item.value + "</div>")
            .appendTo(ul);
    };

    $("#s_coname")
        .autocomplete({
            minLength: 2,
            autoFocus: true,
            delay: 300,
            source: function (request, response) {
                $.ajax({
                    url: "/getSupplier",
                    type: "post",
                    dataType: "json",
                    async: false,
                    data: {
                        term: request.term,
                        limit: 15,
                    },
                    success: function (data) {
                        response(
                            $.map(data.Supplier, function (item) {
                                return {
                                    id: item.id,
                                    name: item.name,
                                    label: item.name,
                                    value: item.name,
                                };
                            })
                        );
                    },
                    error: function (xhr, status, error) {
                        console.log("AJAX request failed: ", status, error);
                    },
                });
            },
            select: function (event, ui) {
                $("#Supp_Id").val(ui.item.id);
                $("#s_coname").val(ui.item.name);
                return false;
            },
        })
        .autocomplete("instance")._renderItem = function (ul, item) {
        return $("<li>")
            .append("<div>" + item.id + " - " + item.name + "</div>")
            .appendTo(ul);
    };

    $("#s_coname").on("blur", function () {
        const inputVal = $(this).val().trim();
        const suppId = $("#Supp_Id").val().trim();
        if (inputVal === "" || suppId === "") {
            $(this).val("Direct");
            $("#Supp_Id").val(1);
        }
    });
});

$("#gr_tpno").focusout(function () {
    let gr_id = $("#gr_id").val();
    let gr_date = $("#gr_date").val();

    // let gr_tpno = $("#finyear").val() + "@" + $("#gr_tpno").val().trim();
    let gr_tpno = $("#gr_tpno").val().trim();
    console.log(gr_id, gr_date, gr_tpno);
    // gr_tpno = gr_tpno.trim();
    // console.log(gr_tpno);
    $.ajax({
        type: "POST",
        url: "/checkTP",
        data: {
            gr_tpno: gr_tpno,
        },
        dataType: "json",
        success: function (data) {
            console.log(data);
            if (data.success == 1) {
                alert(
                    "TP NO: " +
                        data.TP_No +
                        " exists in Purchase " +
                        data.P_Id +
                        " on " +
                        data.TP_Date
                );
                $("#gr_tpno").val("");
                $("#gr_tpno").focus();
            }
        },
    });
});

var windowobj = null;
function fetchSupplier(putID, putName) {
    var nextPHP = "findSupplier1.php";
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

function fetchItem(putID, putName) {
    //var s_id = $('#s_id').val();
    var nextPHP = "findMyItem1.php";
    if (!(windowobj == null || windowobj.closed)) {
        windowobj.close();
    }
    //var url = nextPHP+"?s_id="+s_id+"&rnd="+Math.random();
    var url =
        nextPHP +
        "?putID=" +
        putID +
        "&putName=" +
        putName +
        "&rnd=" +
        Math.random();
    windowobj = PopupCenter(url, "searchWindow", 768, 400);
} // end of fetchItem()

function addItem() {
    var item_id = $("#m_id").val();
    if (item_id == "0") {
        alert("This item can not be added...!!!");
        return;
    }
    var name = $("#m_name").val();
    var size = $("#m_size").val();
    var batch = $("#m_batch").val();
    var mfg = $("#m_mfg").val();
    // if size has more than 1 item & not selected anyone //
    if (size == "0" || size == "") {
        alert("Please select size...!!!");
        $("#m_size").focus();
        return;
    }
    var pcs = size.split(":");
    var rate = $("#m_rate").val();
    var rqty = $("#m_rqty").val();
    var typeName = $("#m_type").val();
    console.log(rqty);

    // if rqty has an expression like a+b evaluate it //
    if (rqty.indexOf("+") != -1) {
        rqty = eval(rqty);
    }
    rate = parseFloat(rate);
    rqty = parseFloat(rqty);
    // Qty can not be in decimal //
    /*
    if ((rqty - Math.floor(rqty)) > 0) {
      alert('Qty should be in whole number only...!!!');
      return;
    }
*/
    var total = rate * rqty;
    var rowCount = $("#second > tbody > tr").length;
    // **** start of duplicate item check *** //
    var flag = false;
    $("#second > tbody > tr").each(function (index, row) {
        var i_id = $(this).find("td:eq(8)").text();
        var i_sid = $(this).find("td:eq(9)").text();
        if (item_id == i_id && pcs[0] == i_sid) {
            alert(name + " is already added in list.");
            flag = true;
            return;
        }
    });
    if (flag) return;
    // **** end of duplicate item check *** //
    // if (isNaN(rate) || rate <= 0) {
    //   alert("Receive rate can not be zero...!!!");
    //   $("#m_rate").focus();
    //   return;
    // }
    if (isNaN(rqty) || rqty <= 0) {
        alert("Received quantity can not be zero...");
        $("#m_rqty").focus();
        return;
    }
    $("#second tbody").append(`
      <tr onClick='fillValue(this);'>
       <td align='center'>${rowCount + 1}</td>
       <td>${name}</td>
       <td class="text-nowrap">${
           pcs[1] + " (" + pcs[2] + ") " + pcs[3] + " ml"
       }</td>
       <td align='center'>${batch}</td>
       <td align='center'>${mfg}</td>
       <td align='right'>${rate.toFixed(2)}</td>
       <td align='right'>${rqty.toFixed(2)}</td>
       <td align='right'>${total.toFixed(2)}</td>
       <td style='display: none;'>${item_id}</td>
       <td style='display: none;'>${pcs[0]}</td>
       <td style='display: none;'>${size}</td>
       <td style='display: none;'>${typeName}</td>
      </tr>
    `);
    // make master adding row to blank //
    $("#m_id").val("");
    $("#m_sid").val("");
    $("#m_name").val("");
    $("#m_batch").val("");
    $("#m_mfg").val("");
    $("#m_rate").val("");
    $("#m_rqty").val("");
    $("#m_rate").prop("readonly", false);
    $("#m_btn1").prop("disabled", true);
    $("#m_type").val("");
    $("#m_name").focus();
    makeTotal();
}

function fillValue(row) {
    console.log(row);
    $("#m_size").empty();
    $("#m_row").val($(row).index());
    $("#m_id").val($(row).find("td:eq(8)").text());
    $("#m_sid").val($(row).find("td:eq(9)").text());
    $("#m_name").val($(row).find("td:eq(1)").text());
    $("#m_size").append(
        "<option value='" +
            $(row).find("td:eq(10)").text() +
            "'> " +
            $(row).find("td:eq(2)").text() +
            "</option>"
    );
    $("#m_batch").val($(row).find("td:eq(3)").text());
    $("#m_mfg").val($(row).find("td:eq(4)").text());
    $("#m_rate").val($(row).find("td:eq(5)").text());
    $("#m_rqty").val($(row).find("td:eq(6)").text());
    // console.log($(row).find("td:eq(6)").text());
    // console.log($("#m_rqty"));

    // $("#m_giu").val(giu);
    $("#typeName").val($(row).find("td:eq(11)").text());
    $("#m_btn1").prop("disabled", true);
    $("#m_btn2").prop("disabled", false);
    $("#m_btn3").prop("disabled", false);
    $("#m_btn4").prop("disabled", false);
    $("#m_type").val("edit");
}

function modifyItem() {
    var row = parseInt($("#m_row").val());
    var id = $("#m_id").val();
    var name = $("#m_name").val();
    var size = $("#m_size").val();
    var batch = $("#m_batch").val();
    var mfg = $("#m_mfg").val();
    var pcs = size.split(":");
    var sid = pcs[0];
    var rate = $("#m_rate").val();
    var rqty = $("#m_rqty").val();
    var typeName = $("#typeName").val();
    // if rqty has an expression like a+b evaluate it //
    if (rqty.indexOf("+") != -1) {
        rqty = eval(rqty);
    }
    rate = parseFloat(rate);
    rqty = parseFloat(rqty);
    // if (isNaN(rate) || rate <= 0) {
    //   alert("Received rate can not be zero...");
    //   $("#m_rate").focus();
    //   return;
    // }
    if (isNaN(rqty) || rqty <= 0) {
        alert("Received quantity can not be zero...");
        $("#m_rqty").focus();
        return;
    }

    function setFormattedQty(element, sqty) {
        var setsqty = (rqty * 1).toFixed(2);
        $(element).val(setsqty);
    }
    // if (typeName === "Spirits") {
    //   if (sizeNumber >= 500 && Number.isFinite(rqty)) {
    //     rqty = modifyValue(rqty, giu);
    //     setFormattedQty(this, rqty);
    //   } else if (sizeNumber < 500 && Number.isInteger(rqty)) {
    //     setFormattedQty(this, rqty);
    //   } else {
    //     $(this).val("");
    //   }
    // } else if (typeName === "Wines") {
    //   if (sizeNumber === 750 && Number.isFinite(rqty)) {
    //     rqty = modifyValue(rqty, giu);
    //     setFormattedQty(this, rqty);
    //   } else if (Number.isInteger(rqty)) {
    //     setFormattedQty(this, rqty);
    //   } else {
    //     $(this).val("");
    //   }
    // } else {
    //   if (Number.isInteger(rqty)) {
    //     setFormattedQty(this, rqty);
    //   } else {
    //     $(this).val("");
    //   }
    // }

    var total = rate * rqty;
    // Change table's row values //
    var x = $("#second > tbody > tr").eq(row);
    $(x).find("td:eq(1)").html(name);
    $(x)
        .find("td:eq(2)")
        .html(pcs[1] + " (" + pcs[2] + ") " + pcs[3]) + " ml";
    $(x).find("td:eq(3)").html(batch);
    $(x).find("td:eq(4)").html(mfg);
    $(x).find("td:eq(5)").html(rate.toFixed(2));
    $(x).find("td:eq(6)").html(rqty.toFixed(2));
    $(x).find("td:eq(7)").html(total.toFixed(2));
    $(x).find("td:eq(8)").html(id);
    $(x).find("td:eq(9)").html(sid);
    $(x).find("td:eq(10)").html(size);
    $(x).find("td:eq(11)").html(typeName);

    // initialize to blank //
    $("#m_id").val("");
    $("#m_sid").val("");
    $("#m_name").val("");
    $("#m_type").val("");
    $("#m_batch").val("");
    $("#m_mfg").val("");
    $("#m_rate").val("");
    $("#m_rqty").val("");
    $("#m_btn1").prop("disabled", false);
    $("#m_btn2").prop("disabled", true);
    $("#m_btn3").prop("disabled", true);
    $("#m_btn4").prop("disabled", true);
    $("#m_type").val("");
    makeTotal();
}

function deleteItem() {
    var row = $("#m_row").val();
    $("#second > tbody > tr")[row].remove();
    $("#m_id").val("");
    $("#m_sid").val("");
    $("#m_name").val("");
    $("#m_type").val("");
    $("#m_batch").val("");
    $("#m_mfg").val("");
    $("#m_rate").val("");
    $("#m_rqty").val("");
    $("#m_btn1").prop("disabled", false);
    $("#m_btn2").prop("disabled", true);
    $("#m_btn3").prop("disabled", true);
    $("#m_type").val("");
    reorder();
    makeTotal();
}

function reorder() {
    $("#second > tbody > tr").each(function (index, row) {
        $(this)
            .find("td:eq(0)")
            .text(index + 1);
    });
}

function makeTotal() {
    var total = 0.0;
    //var totalRows = document.getElementById('second').rows.length;
    var rowCount = $("#second > tbody > tr").length;
    $("#second > tbody > tr").each(function (index, row) {
        total = total + parseFloat($(this).find("td:eq(7)").text());
    });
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
    $("#m_size").empty();
}

function abortMe() {
    $("#m_id").val("");
    $("#m_name").val("");
    $("#m_runit").val("");
    $("#m_unitname").val("");
    $("#m_batch").val("");
    $("#m_mfg").val("");
    $("#m_rate").val("");
    $("#m_rqty").val("");
    $("#m_fqty").val("");
    $("#m_jqty").val("");
    $("#m_disc").val("0.00");
    $("#m_pvat").val("0.00");
    $("#m_btn1").prop("disabled", false);
    $("#m_btn2").prop("disabled", true);
    $("#m_btn3").prop("disabled", true);
    $("#m_btn4").prop("disabled", true);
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
            document.getElementById("m_btn2").click();
        } else {
            document.getElementById("m_btn1").click();
        }
        return false;
    }
}

function setRate() {
    let m_id = $("#m_id").val();
    // duplicate check & alert
    $("#second > tbody > tr").each(function (index, row) {
        // console.log(row);
        if (m_id == $(row).find("td:eq(12)").text()) {
            alert("Item already exists in list");
        }
    });

    let size = $("#m_size").val();
    let typeName = $("#m_type").val();
    // console.log(type);
    let pcs = size.split(":");
    $("#m_sid").val(pcs[0]);
    $("#m_rate").val(pcs[4]);
    //$('#m_rqty').focus();

    if (size != "") {
        $("#myModalLabel").html($("#m_name").val());
        $("#myModal").find(".modal-body").html(`
	      <table class='table table-sm table-hover' id='dataTable'>
         <thead class='table-dark'>
          <tr>
           <th width='20%'>Size</th>
           <th>Batch No</th>
           <th>Mfg M/Y</th>
           <th>Rate</th>
           <th>Qty</th>
          </tr>
         </thead>
         <tbody>
         </tbody>
        </table>
      `);
        //$('#m_size option:gt(0)').each(function(index, obj){
        $("#m_size option").each(function (index, obj) {
            let obj_value = obj.value;
            let pcs = obj_value.split(":");
            let obj_desc = pcs[1] + " (" + pcs[2] + ") " + pcs[3] + " ml";
            // let gru = parseFloat(pcs[6]);
            let relation = parseFloat(pcs[6]);
            let gdid = parseFloat(pcs[8]);
            // console.log(pcs[8]);
            console.log(pcs);
            $("#dataTable > tbody").append(`
	        <tr>
           <td style='display: none;'>${pcs[0]}</td>
           <td style='display: none;'>${obj_value}</td>
           <td style='display: none;'>${obj_desc}</td>
           <td class='text-center text-nowrap'>${pcs[3]}</td>
           <td><input class='form-control input-qty' type='text' name='ii_batch_no[]' value='' onFocus='this.select();' autocomplete='off'></td>
           <td><input class='form-control input-qty' type='text' name='ii_mfg_my[]' value='' onFocus='this.select();' autocomplete='off'></td>
           <td><input class='form-control text-end input-qty' type='text' name='ii_rate[]' value='${pcs[4]}' onFocus='this.select();' autocomplete='off'></td>
           <td><input class='form-control text-end input-qty' type='text' name='ii_qty[]' value='' onFocus='this.select();' 
            onBlur='checkQty(this, "${typeName}", "${pcs[3]}", "${relation}")' autocomplete='off'></td>
            <td style='display: none;'>${relation}</td>
            <td style='display: none;'>${typeName}</td>
            <td style='display: none;'>${gdid}</td>
          </tr>
        `);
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
    let divisibleValue = Math.floor(decimalValue / relationValue);
    let beforeDecimal = intValue + divisibleValue;
    let afterDecimal = (decimalValue - divisibleValue * relationValue) / 100;
    return beforeDecimal + afterDecimal;
}

function validateAndSetValue(
    element,
    userEnteredValue,
    typename,
    sizeNumber,
    relationId
) {
    let isValid = true;
    // console.log(
    //     element,
    // userEnteredValue,
    // typename,
    // sizeNumber,
    // relationId,
    // );

    if (typename === "Spirits") {
        if (sizeNumber >= 500 && Number.isFinite(userEnteredValue)) {
            userEnteredValue = modifyValue(userEnteredValue, relationId);
        } else if (sizeNumber < 500 && !Number.isInteger(userEnteredValue)) {
            isValid = false;
        }
    } else if (typename === "Wines") {
        if (sizeNumber === 750 && Number.isFinite(userEnteredValue)) {
            userEnteredValue = modifyValue(userEnteredValue, relationId);
        } else if (!Number.isInteger(userEnteredValue)) {
            isValid = false;
        }
    } else {
        if (!Number.isInteger(userEnteredValue)) {
            isValid = false;
        }
    }

    if (isValid) {
        $(element).val((userEnteredValue * 1).toFixed(2));
    } else {
        alert("Enter valid input");
        $(element).val("");
        $(element).focus();
        setTimeout(() => $(element).select(), 10);
    }
}

function checkQty(element, typename, sizeName, relationId) {
    let userEnteredValue = Number($(element).val());
    let sizeNumber = parseFloat(sizeName.match(/\d+/));

    if (userEnteredValue != "" && userEnteredValue != 0) {
        validateAndSetValue(
            element,
            userEnteredValue,
            typename,
            sizeNumber,
            relationId
        );
    }
}

$('input[id^="m_rqty"]').on("blur", function (event) {
    let userEnteredValue = Number($(event.target).val());
    var typename = $("#typeName").val();
    var size = $("#m_size").val();
    var pcs = size.split(":");
    var relationId = pcs[7];
    let sizeMatch = pcs[3].match(/(\d+)\s*ml/);
    let sizeName = sizeMatch ? parseInt(sizeMatch[1], 10) : null;
    if (userEnteredValue != "" && userEnteredValue != 0) {
        validateAndSetValue(
            event.target,
            userEnteredValue,
            typename,
            sizeName,
            relationId
        );
    }
});

function checkData() {
    if ($("#2").val() == "New") return "pass";
    if ($("#2").val() == "Edit") {
        var usrid = $("#usrid").val();
        var nodays = $("#nodays").val();
        if (usrid == 2) {
            // for sandeep
            if (nodays > 365) {
                alert("A Purchase older than 365 days can not be Edited...!!!");
                return false;
            }
        } else if (usrid == 58) {
            // for swapnil
            if (nodays > 90) {
                alert("A Purchase older than 90 days can not be Edited...!!!");
                return false;
            }
        } else if (usrid == 71) {
            // for amit
            if (nodays > 90) {
                alert("A Purchase older than 90 days can not be Edited...!!!");
                return false;
            }
        } else if (usrid == 117) {
            // for nisha
            if (nodays > 90) {
                alert("A Purchase older than 90 days can not be Edited...!!!");
                return false;
            }
        } else if (usrid == 121) {
            // for raghunath
            if (nodays > 365) {
                alert("A Purchase older than 365 days can not be Edited...!!!");
                return false;
            }
        } else if (usrid == 187) {
            // for vijay
            if (nodays > 90) {
                alert("A Purchase older than 90 days can not be Edited...!!!");
                return false;
            }
        } else if (usrid > 2) {
            // for other
            if (nodays > 7) {
                alert("A Purchase older than 7 days can not be Edited...!!!");
                return false;
            }
        }
        return "pass";
    }
    // Dry Day Check //
    if ($("#dryday").val() != "") {
        var dday = $("#gr_date").val();
        var dname = $("#dryday").val();
        alert(dday + " is a DRY DAY because of " + dname);
        return false;
    }
    let gr_date = $("#gr_date").val();
    let gr_tpno = parseInt($("#gr_tpno").val());
    // let s_id = $("#s_id").val();
    let s_id = $("#Supp_Id").val();
    // date check
    if (gr_date == "") {
        alert("Please select TP Date...!!!");
        $("#gr_date").focus();
        return false;
    }
    if (isNaN(gr_tpno) || gr_tpno <= 0) {
        alert("Please enter TP No...!!!");
        $("#gr_tpno").focus();
        return false;
    }
    if (s_id == "" || s_id == "0") {
        alert("Please select Supplier...!!!");
        $("#s_coname").focus();
        return false;
    }
    // ********************************************************************* //
    var totitem = parseInt($("#totitem").val());
    if (isNaN(totitem) || totitem <= 0) {
        alert("Item list can not be empty...!!!");
        $("#m_name").focus();
        return false;
    }
    var totalRows = $("#second tbody tr").length;
    var html = "";
    $("#second > tbody > tr").each(function (index, row) {
        var batch = $(row).find("td:eq(3)").text();
        var mfg = $(row).find("td:eq(4)").text();
        var rate = $(row).find("td:eq(5)").text();
        var rqty = $(row).find("td:eq(6)").text();
        var total = $(row).find("td:eq(7)").text();
        var i_id = $(row).find("td:eq(8)").text();
        var i_sid = $(row).find("td:eq(9)").text();
        //var dataStr = i_id + ':' + i_sid + ':' + rate + ':' + rqty + ':' + total;
        var dataStr = `${i_id}:${i_sid}:${batch}:${mfg}:${rate}:${rqty}:${total}`;
        html +=
            "<input type='hidden' name='dataStr[]' value='" + dataStr + "'>";
        console.log(dataStr);
    });

    $("#postdata").html(html);
    $("#QCO").val("PASSED");
    return "pass";
}

function setDryDay() {
    sendDryDayRequest(1);
}

function checkEdit() {
    var editdays = parseInt($("#editdays").val());
    var nodays = parseInt($("#nodays").val());
    if (nodays > editdays) {
        alert(
            "A GRN older than " +
                editdays +
                " days can not be Edited/Deleted...!!!"
        );
        return false;
    }
}

function printMe() {
    document.getElementById("prnTD").style.display = "none";
    window.print();
} // end of printMe()

function focusFindStr() {
    var field = $("#field").val();
    if (field == "gr_date") {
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

function abortDataEntry() {
    var yesno = confirm("Are you sure to abort data entry?");
    if (yesno === true) {
        window.location.href = "menu.php";
    }
}

function resetModal() {
    $("#myModal").find(".modal-body").html("");
    $("#myModal").modal("hide");
    // make master adding row to blank //
    $("#m_id").val("");
    $("#m_sid").val("");
    $("#m_name").val("");
    $("#m_batch").val("");
    $("#m_mfg").val("");
    $("#m_rate").val("");
    $("#m_rqty").val("");
    $("#m_rate").prop("readonly", false);
    $("#m_btn1").prop("disabled", true);
    $("#m_type").val("");
    $("#m_name").focus();
    makeTotal();
}

$(document).on("click", ".add-by-modal", function () {
    $("#dataTable > tbody > tr").each(function (index, row) {
        let item_id = $("#m_id").val();
        let name = $("#m_name").val();
        let item_sid = $(row).find("td:eq(0)").text();
        let desc = $(row).find("td:eq(1)").text();
        let size_desc = $(row).find("td:eq(2)").text();
        let batch = $(row).find("td:eq(4) input").val();
        let mfg = $(row).find("td:eq(5) input").val();
        let rate = parseFloat($(row).find("td:eq(6) input").val());
        // let rqty = parseFloat($(row).find("td:eq(7) input").val());

        let rqty1 = parseFloat($(row).find("td:eq(7) input").val());

        // let element = this;
        let relationId = parseInt($(row).find("td:eq(8)").text().trim());
        let typename = $(row).find("td:eq(9)").text();
        let gdid = parseInt($(row).find("td:eq(10)").text());
        let sizeName = size_desc.match(/\d+/)[0];
        let userEnteredValue = rqty1;
        if (typename === "Spirits") {
            if (sizeName >= 500 && Number.isFinite(userEnteredValue)) {
                userEnteredValue = modifyValue(userEnteredValue, relationId);
                rqty = userEnteredValue * 1;
            } else if (sizeName < 500 && Number.isInteger(userEnteredValue)) {
                rqty = userEnteredValue * 1;
            } else {
                rqty = "";
            }
        } else if (typename === "Wines") {
            if (sizeName === 750 && Number.isFinite(userEnteredValue)) {
                userEnteredValue = modifyValue(userEnteredValue, relationId);
                rqty = userEnteredValue * 1;
            } else if (Number.isInteger(userEnteredValue)) {
                rqty = userEnteredValue * 1;
            } else {
                rqty = "";
            }
        } else {
            if (Number.isInteger(userEnteredValue)) {
                rqty = userEnteredValue * 1;
            } else {
                rqty = "";
            }
        }

        let total = rate * rqty;
        if (isNaN(rqty) || rqty <= 0) return;

        // add item
        let rowCount = $("#second > tbody > tr").length;
        $("#second tbody").append(`
      <tr onClick='fillValue(this);'>
       <td align='center'>${rowCount + 1}</td>
       <td>${name}</td>
       <td class="text-nowrap">${size_desc}</td>
       <td align='center'>${batch}</td>
       <td align='center'>${mfg}</td>
       <td align='right'>${rate.toFixed(2)}</td>
       <td align='right'>${rqty.toFixed(2)}</td>
       <td align='right'>${total.toFixed(2)}</td>
       <td style='display: none;'>${gdid}</td>
       <td style='display: none;'>${item_sid}</td>
       <td style='display: none;'>${desc}</td>
       <td style='display: none;'>${typename}</td>
       <td style='display: none;'>${item_id}</td>
      </tr>
      `);
    });
    resetModal();
});

// Below code for Enter Press trigger a button click
$(document).on(
    "keyup",
    ".add-by-modal, .btn-abort, .input-qty",
    function (event) {
        // ctrl+enter key pressed
        if (event.keyCode === 13) {
            event.preventDefault();
            $(".add-by-modal").click();
        }
        // if up arrow key pressed in ii_qty
        if (event.keyCode == 38) {
            let element = $(this).prop("name");
            let row = $(this).closest("tr").prev("tr");
            $(row)
                .find("input[name='" + element + "'")
                .focus();
        }
        // if down arrow key pressed in ii_qty
        if (event.keyCode == 40) {
            let element = $(this).prop("name");
            let row = $(this).closest("tr").next("tr");
            $(row)
                .find("input[name='" + element + "'")
                .focus();
        }
    }
);
