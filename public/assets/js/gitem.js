let typeLogic = null;
//check Name
// $(document).on("blur", "#name", function (e) {
//     var gItemName = $(this).val();
//     if (GItem_Name !== "") {
//         $.ajax({
//             url: "checkName.php",
//             type: "POST",
//             data: {
//                 Name: gItemName,
//             },
//             dataType: "json",
//             success: function (res) {
//                 // console.log(res);
//                 if (res == 1) {
//                     alert("This Name is already present!!");
//                     $(input).val("");
//                     $(input).focus();
//                 }
//             },
//             error: function (error) {
//                 console.log(`Error ${error}`);
//             },
//         });
//     }
// });

// function checkSCM(input) {
//     var scmInput = $(input).val();
//     if (scmInput !== "") {
//         $.ajax({
//             url: "checkSCMcode.php",
//             type: "POST",
//             data: {
//                 SCM_Code: scmInput,
//             },
//             dataType: "json",
//             success: function (res) {
//                 console.log(res);
//                 if (res.success == 1) {
//                     alert(
//                         `This Scm Code : ${res.SCM_Code} is already present in ${res.GItem_Name}!!`
//                     );
//                     $(input).val("");
//                     $(input).focus();
//                 }
//             },
//             error: function (error) {
//                 console.log(`Error ${error}`);
//             },
//         });
//     }
// }
// gettype
$(document).on("focus", "#type", function (e) {
    const $typeSelect = $(this);
    if ($typeSelect.data("loaded")) return;
    $.ajax({
        url: "/getdata",
        type: "GET",
        data: {
            fetchType: "type",
        },
        dataType: "json",
        success: function (response) {
            if (response.success && Array.isArray(response.data)) {
                response.data.forEach(function (item) {
                    if (item.isVisible == 1 && item.typeName) {
                        $typeSelect.append(
                            `<option value="${item.typeId}">${item.typeName}</option>`
                        );
                    }
                });
                $typeSelect.data("loaded", true);
            } else {
                alert("Failed to load types. Please try again.");
                $typeSelect.data("loaded", true);
            }
        },
        error: function (xhr, status, error) {
            alert(
                "Failed to fetch types from the server. Please try again later."
            );
            $typeSelect.data("loaded", true);
        },
    });
});

// getbrand
$(document).on("change", "#type", function () {
    const selectedTypeId = $(this).val();
    console.log(selectedTypeId);

    typeLogic = parseInt(selectedTypeId);

    const $brandSelect = $("#brand");
    $brandSelect.empty();
    $("#size, #punit, #sunit, #brand, #quality").val("");
    $("#relation").val("");

    if (selectedTypeId) {
        $.ajax({
            url: "/getdata",
            type: "GET",
            data: {
                fetchType: "brand",
                typeId: selectedTypeId,
            },
            dataType: "json",
            success: function (response) {
                if (response.success && Array.isArray(response.data)) {
                    $brandSelect.append(
                        `<option value="">Select Brand</option>`
                    );
                    response.data.forEach(function (brand) {
                        if (brand.isVisible == 1 && brand.brandName) {
                            $brandSelect.append(
                                `<option value="${brand.brandId}">${brand.brandName}</option>`
                            );
                        }
                    });
                } else {
                    alert("No brands found.");
                }
            },
            error: function () {
                alert("Failed to fetch brands.");
            },
        });
    }
});
// getsize
$(document).ready(function () {
    $(document).on("focus", ".size-autocomplete", function () {
        const $this = $(this);
        if (!$this.data("ui-autocomplete")) {
            $this.autocomplete({
                source: function (request, responseCallback) {
                    $.ajax({
                        url: "/getdata",
                        method: "GET",
                        dataType: "json",
                        data: {
                            term: request.term,
                            fetchType: "size",
                        },
                        success: function (res) {
                            if (res.success && Array.isArray(res.data)) {
                                const mappedData = res.data.map((item) => ({
                                    label: item.sizeName,
                                    value: item.sizeId,
                                    fullData: item,
                                }));
                                responseCallback(mappedData);
                            } else {
                                responseCallback([]);
                            }
                        },
                        error: function () {
                            responseCallback([]);
                        },
                    });
                },
                minLength: 1,
                select: function (event, ui) {
                    $this.val(ui.item.label);
                    $this.data("selected-size-id", ui.item.value);
                    $this.blur();
                },
            });
        }
    });
});

// change size
$(document).on("change", "#size", function () {
    const sizeValue = $("#size").val();

    let relation = 1;
    let punit = 2;
    let sunit = 2;
    // console.log(typeLogic);

    if (typeLogic === 1) {
        if (sizeValue >= 500) {
            sunit = 1;
            relation = Math.round(sizeValue / 30);
        }
    } else if (typeLogic === 2) {
        if (sizeValue == 750) {
            sunit = 3;
            relation = Math.round(sizeValue / 150);
            console.log(sizeValue);
            console.log(relation);
        }
    } else if ([3, 4, 5].includes(typeLogic)) {
        sunit = 2;
        relation = 1;
    }

    // console.log(sunit);
    // console.log(relation);

    $("#punit").val(punit);
    $("#sunit").val(sunit);
    $("#relation").val(relation);
});

//create logic
let selectedRow = null;

let rowCount = $("#tbody tr").not(":first-child").length;

function add() {
    let code = $("#code").val();

    let size = $("#size").val();
    let sizeText = $("#size").val();

    let caseVal = $("#case").val() == "select" ? "0" : $("#case").val();
    console.log(caseVal);
    let caseText = $("#case option:selected").text();

    let punit = $("#punit").val();
    let punitText = $("#punit option:selected").text();

    let sunit = $("#sunit").val();
    let sunitText = $("#sunit option:selected").text();

    let relation = $("#relation").val();

    if (!code || !size || !punit || !sunit || !relation) {
        alert("Please fill in all fields before adding.");
        return;
    }

    let combinedValue = `${code}:${size}:${caseVal}:${punit}:${sunit}:${relation}`;

    let rowCount = $("#tbody tr").length;

    let newRow = `
    <tr>
        <td>${rowCount + 1}</td>
        <td><input type="text" class="form-control form-control-sm" name="scmCode[]" value="${code}" readonly></td>
        <td><input type="text" class="form-control form-control-sm" name="sizeId[]" value="${sizeText}" readonly data-value="${size}"></td>
        <td><input type="text" class="form-control form-control-sm" name="case[]" value="${caseText}" readonly data-value="${caseVal}"></td>
        <td><input type="text" class="form-control form-control-sm" name="punit[]" value="${punitText}" readonly data-value="${punit}"></td>
        <td><input type="text" class="form-control form-control-sm" name="sunit[]" value="${sunitText}" readonly data-value="${sunit}"></td>
        <td><input type="text" class="form-control form-control-sm" name="relation[]" value="${relation}" readonly></td>
        <td style='display: none;'><input type="hidden" name="rowData[]" value="${combinedValue}">
            ${code} | ${size} | ${caseText} | ${punitText} | ${sunitText} | ${relation}
        </td>
        <td>
            <button type="button" class="btn btn-warning btn-sm editBtn" onclick="editRow(this)">Edit</button>
            <button type="button" class="btn btn-danger btn-sm deleteBtn" onclick="removeRow(this)">Delete</button>
        </td>
    </tr>`;
    $("#tbody").append(newRow);

    btnDisabled(true);
    clearInputs();
    renumberRows();
    checkSubmitBtn();
}

function modify() {
    if (!selectedRow) return;
    const code = $("#code").val();
    const size = $("#size").val();
    // const sizeText = $("#size option:selected").text();

    const caseVal = $("#case").val();
    const caseText = $("#case option:selected").text();

    const punit = $("#punit").val();
    const punitText = $("#punit option:selected").text();

    const sunit = $("#sunit").val();
    const sunitText = $("#sunit option:selected").text();

    const relation = $("#relation").val();

    if (!code || !size || !caseVal || !punit || !sunit || !relation) {
        alert("Please fill in all fields before modifying.");
        return;
    }

    selectedRow.find("td:eq(1) input").val(code);
    selectedRow.find("td:eq(2) input").val(size);
    selectedRow.find("td:eq(3) input").val(caseText).data("value", caseVal);
    selectedRow.find("td:eq(4) input").val(punitText).data("value", punit);
    selectedRow.find("td:eq(5) input").val(sunitText).data("value", sunit);
    selectedRow.find("td:eq(6) input").val(relation);
    let combinedValue = `${code}:${size}:${caseVal}:${punit}:${sunit}:${relation}`;
    selectedRow.find("input[name='rowData[]']").val(combinedValue);

    selectedRow = null;
    clearInputs();
    btnDisabled(true);
}

function clearInputs() {
    $("#size, #code, #relation").val("");
    $("#case, #punit, #sunit").prop("selectedIndex", 0);
}

function renumberRows() {
    $("#tbody tr")
        .not(":first-child")
        .each(function (index) {
            $(this)
                .find("td:first")
                .text(index + 1);
        });
}

function checkSubmitBtn() {
    if ($("#tbody tr").not(":first-child").length > 0) {
        $("#submit-Btn").prop("disabled", false);
    } else {
        $("#submit-Btn").prop("disabled", true);
    }
}

function removeRow(button) {
    $(button).closest("tr").remove();
    renumberRows();
    checkSubmitBtn();
}

function btnDisabled(isAddMode) {
    $("#add_btn").prop("disabled", !isAddMode);
    $("#modify_btn").prop("disabled", isAddMode);
    $(".deleteBtn").prop("disabled", !isAddMode);
    $(".editBtn").prop("disabled", !isAddMode);
}

function editRow(button) {
    selectedRow = $(button).closest("tr");
    const cells = selectedRow.find("td");
    $("#code").val(cells.eq(1).find("input").val());
    $("#size").val(cells.eq(2).find("input").val());
    $("#case").val(cells.eq(3).find("input").data("value"));
    $("#punit").val(cells.eq(4).find("input").data("value"));
    $("#sunit").val(cells.eq(5).find("input").data("value"));
    $("#relation").val(cells.eq(6).find("input").val());
    btnDisabled(false);
}

$(document).on("click", ".deleteBtn", function () {
    $(this).closest("tr").remove();
    renumberRows();
    checkSubmitBtn();
});
