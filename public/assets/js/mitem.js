$(document).ready(function () {
    if ($("#entryType").val() === "edit") {
        $.ajax({
            url: "/getMyItems",
            type: "GET",
            data: { gItemId: gItemId },
            dataType: "json",
            success: function (res) {
                $("#Id").val(res.data.gItemId);
                $("#Name").val(res.data.gItemName);
                $("#Type").val(res.data.type.typeName);
                $("#Brand").val(res.data.brand.brandName);
                $("#Quality").val(res.data.quality.qualityName);
                let tbody = $("#tbody");
                tbody.empty();
                res.data.my_items.forEach((item, index) => {
                    let row = `
                    <tr>
                        <td>${index + 1}</td>
                          <td class="px-1 col-2">
                            <div><label>${
                                item.g_i_details.scmCode
                            }</label></div>
                        </td>
                        <td class="px-1 col-2">
                            <div><label>${
                                item.g_i_details.size.sizeName
                            } ml</label></div>
                        </td>
                        <td class="px-1 col-2">
                            <div><label>   1 ${
                                item.g_i_details.p_unit.unitName
                            } = ${item.g_i_details.relation} ${
                        item.g_i_details.s_unit.unitName
                    }</label></div>
                        </td>
                        <td class="px-1">
                            <div><input type="text" class="form-control form-control-sm onlyNumberDecimal" name="purchaseRate[]" value="${
                                item.purchaseRate
                            }" /></div>
                        </td>
                        <td class="px-1">
                            <div><input type="text" class="form-control form-control-sm onlyNumberDecimal" name="saleRate[]" value="${
                                item.saleRate
                            }" /></div>
                        </td>
                        <td class="px-1">
                            <div><input type="text" class="form-control form-control-sm onlyNumberDecimal" name="initialStock[]" value="${
                                item.initialStock
                            }" /></div>
                        </td>
                        <td class="px-1 d-none">
                            <div><input type="text" class="form-control form-control-sm onlyNumber" name="giDetailId[]" value="${
                                item.giDetailId
                            }" /></div>
                        </td>
                        <td class="text-nowrap">
                            <input class="btn btn-warning btn-sm delete_btn" value="Delete" type="button">
                        </td>
                          <td class="px-1 d-none">
                            <div><input type="text" class="form-control form-control-sm onlyNumber" name="myItemId[]" value="${
                                item.myItemId
                            }" /></div>
                        </td>
                    </tr>`;
                    tbody.append(row);
                    checkSubmitBtn();
                });
            },
            error: function () {
                alert("Failed to fetch Item!");
            },
        });
    }
});

function loadItem(input) {
    $(input)
        .autocomplete({
            minLength: 1,
            autoFocus: true,
            delay: 500,
            source: function (request, response) {
                $.ajax({
                    url: "/getItems",
                    type: "GET",
                    data: { limit: 15, term: request.term },
                    dataType: "json",
                    success: function (res) {
                        response(res.data);
                        // console.log(res.data);
                    },
                    error: function () {
                        alert("Failed to fetch Item!");
                    },
                });
            },
            select: function (event, ui) {
                event.preventDefault();
                $("#Id").val(ui.item.id);
                $("#Name").val(ui.item.value);
                $("#Type").val(ui.item.typeName);
                $("#Brand").val(ui.item.brandName);
                $("#Quality").val(ui.item.qualityName);
                $(input).blur();
                fetchDetails(ui.item.id);
            },
        })
        .autocomplete("instance")._renderItem = function (ul, item) {
        return $("<li>")
            .append("<div>" + item.id + " - " + item.value + "</div>")
            .appendTo(ul);
    };
}
$(document).on("blur", "#Id, #Name", function () {
    if ($("#Id").val().trim() === "" || $("#Name").val().trim() === "") {
        $("#Id").val("");
        $("#Name").val("");
        $("#Type").val("");
        $("#Brand").val("");
        $("#Quality").val("");
        $("#tbody").empty();
        checkSubmitBtn();
    }
});

$(document).on("focus", ".fetchItem", function () {
    loadItem(this);
});

function fetchDetails(gitemId) {
    $.ajax({
        url: "/getItemDetail",
        type: "GET",
        data: { gItemId: gitemId },
        dataType: "json",
        success: function (res) {
            // console.log(res.data);

            let tbody = $("#tbody");
            tbody.empty();
            res.data.forEach((item, index) => {
                let row = `
                    <tr>
                        <td>${index + 1}</td>
                          <td class="px-1 col-2">
                            <div><label>${item.scmCode}</label></div>
                        </td>
                        <td class="px-1 col-2">
                            <div><label>${item.size.sizeName} ml</label></div>
                        </td>
                        <td class="px-1 col-2">
                            <div><label>   1 ${item.p_unit.unitName} = ${
                    item.relation
                } ${item.s_unit.unitName}</label></div>
                        </td>
                        <td class="px-1">
                            <div><input type="text" class="form-control form-control-sm onlyNumberDecimal" name="purchaseRate[]" value="0.00" /></div>
                        </td>
                        <td class="px-1">
                            <div><input type="text" class="form-control form-control-sm onlyNumberDecimal" name="saleRate[]" value="0.00" /></div>
                        </td>
                        <td class="px-1">
                            <div><input type="text" class="form-control form-control-sm onlyNumberDecimal" name="initialStock[]" value="0" /></div>
                        </td>
                        <td class="px-1 d-none">
                            <div><input type="text" class="form-control form-control-sm onlyNumber" name="giDetailId[]" value="${
                                item.giDetailId
                            }" /></div>
                        </td>
                        <td class="text-nowrap">
                            <input class="btn btn-warning btn-sm delete_btn" value="Delete" type="button">
                        </td>
                    </tr>`;
                tbody.append(row);
                checkSubmitBtn();
            });
        },
        error: function () {
            alert("Failed to fetch Item!");
        },
    });
}
$(document).on("input", ".onlyNumber", function () {
    this.value = this.value.replace(/[^0-9]/g, "");
});
$(document).on("input", ".onlyNumberDecimal", function () {
    let val = this.value.replace(/[^0-9.]/g, "");
    let parts = val.split(".");
    if (parts.length > 2) {
        val = parts[0] + "." + parts[1];
    }
    if (parts[1]?.length > 2) {
        val = parts[0] + "." + parts[1].substring(0, 2);
    }
    this.value = val;
});
$(document).on("blur", ".onlyNumberDecimal", function () {
    if (this.value !== "") {
        this.value = parseFloat(this.value).toFixed(2);
    }
});

$(document).on("click", ".delete_btn", function () {
    $(this).closest("tr").remove();
});
$(document).ready(function () {
    checkSubmitBtn();
});
function checkSubmitBtn() {
    // console.log($("#tbody tr").length);
    if ($("#tbody tr").length != 0) {
        $("#submit-Btn").prop("disabled", false);
    } else {
        $("#submit-Btn").prop("disabled", true);
    }
}
