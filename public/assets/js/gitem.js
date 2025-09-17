let typeLogic = null;
// check Name
$(document).on("blur", "#name", function (e) {
    var gItemName = $(this).val();
    if (gItemName !== "") {
        $.ajax({
            url: "/checkName",
            type: "POST",
            data: {
                Name: gItemName,
            },
            dataType: "json",
            success: function (res) {
                // console.log(res);
                if (res == 1) {
                    alert("This Name is already present!!");
                    $("#name").val("");
                    $("#name").focus();
                }
            },
            error: function (error) {
                console.log(`Error ${error}`);
            },
        });
    }
});

$(document).ready(function () {
    const $typeSelect = $("#type");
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
function loadBrands(typeId, selectedBrandId = null) {
    const $brandSelect = $("#brand");
    $brandSelect.empty();

    if (typeId) {
        $.ajax({
            url: "/getdata",
            type: "GET",
            data: { fetchType: "brand", typeId: typeId },
            dataType: "json",
            success: function (res) {
                if (res.success && Array.isArray(res.data)) {
                    $brandSelect.append(
                        `<option value="">Select Brand</option>`
                    );
                    res.data.forEach(function (brand) {
                        if (brand.isVisible == 1 && brand.brandName) {
                            $brandSelect.append(
                                `<option value="${brand.brandId}">${brand.brandName}</option>`
                            );
                        }
                    });
                    if (selectedBrandId) {
                        $brandSelect.val(selectedBrandId);
                    }
                }
            },
            error: function () {
                alert("Failed to fetch brands!");
            },
        });
    }
}
$(document).on("change", "#type", function () {
    const selectedTypeId = $(this).val();
    typeLogic = parseInt(selectedTypeId);
    loadBrands(typeLogic);
});

$(document).ready(function () {
    if ($("#entryType").val() === "edit") {
        $.ajax({
            url: "/getdata",
            type: "GET",
            data: { fetchType: "gitemEdit", gItemId: gItemId },
            dataType: "json",
            success: function (res) {
                if (res.success) {
                    const data = res.data;
                    console.log(data);
                    $("#name").val(data.gItem.gItemName);
                    const $type = $("#type").empty();
                    data.types.forEach((t) => {
                        $type.append(
                            `<option value="${t.typeId}">${t.typeName}</option>`
                        );
                    });
                    $type.val(data.gItem.typeId);
                    const $brand = $("#brand").empty();
                    data.brands.forEach((b) => {
                        $brand.append(
                            `<option value="${b.brandId}">${b.brandName}</option>`
                        );
                    });
                    $brand.val(data.gItem.brandId);
                    const $quality = $("#quality").empty();
                    data.qualities.forEach((q) => {
                        $quality.append(
                            `<option value="${q.qualityId}">${q.qualityName}</option>`
                        );
                    });
                    $quality.val(data.gItem.qualityId);

                    const details = data.gItemDetails || [];
                    console.log(details);

                    details.forEach((d, index) => {
                        let combinedValue = `${d.scmCode}:${d.sizeId}:${d.caseId}:${d.pUnitId}:${d.sUnitId}:${d.relation}`;

                        let newRow = `
                            <tr>
                                <td>${index + 1}</td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="scmCode[]" 
                                        value="${
                                            d.scmCode
                                        }" readonly data-value="${d.scmCode}">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="sizeId[]" 
                                        value="${
                                            d.size ? d.size.sizeName : ""
                                        }" readonly data-value="${d.sizeId}">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="case[]" 
                                        value="${
                                            d.case ? d.case.caseName : ""
                                        }" readonly data-value="0">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="punit[]" 
                                        value="${
                                            d.p_unit ? d.p_unit.unitName : ""
                                        }" readonly data-value="${d.pUnitId}">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="sunit[]" 
                                        value="${
                                            d.s_unit ? d.s_unit.unitName : ""
                                        }" readonly data-value="${d.sUnitId}">
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="relation[]" 
                                        value="${
                                            d.relation
                                        }" readonly data-value="${d.relation}">
                                </td>
                                <td style="display:none;">
                                    <input type="hidden" name="rowData[]" value="${combinedValue}">
                                </td>
                                <td style="display:none;">
                                    <input type="hidden" name="giDetailId[]" value="${
                                        d.giDetailId
                                    }">
                                </td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm editBtn" onclick="editRow(this)">Edit</button>
                                    <button type="button" class="btn btn-danger btn-sm deleteBtn" onclick="removeRow(this)">Delete</button>
                                </td>
                            </tr>
                        `;

                        $("#tbody").append(newRow);
                    });
                }
            },
        });
    }
});
// getsize
function updateFromSize(rawVal) {
    // $size.blur();
    const sizeValue = parseInt(rawVal, 10);
    if (isNaN(sizeValue)) return;
    const tl = parseInt(typeLogic, 10);
    let relation = 1;
    let punit = 2;
    let sunit = 2;

    if (tl === 1) {
        if (sizeValue >= 500) {
            sunit = 1;
            relation = Math.round(sizeValue / 30);
        }
    } else if (tl === 2) {
        if (sizeValue === 750) {
            sunit = 4;
            relation = Math.round(sizeValue / 150);
        }
    } else if ([3, 4, 5].includes(tl)) {
        sunit = 2;
        relation = 1;
    }

    $("#punit").val(punit);
    $("#sunit").val(sunit);
    $("#relation").val(relation);
    // $("#size").blur();
}


// Reusable invalidation function
function invalidateField($field, extraReset = []) {
    $field.data("valid-selection", false);
    $field.removeData("selected-size-id");
    $field.removeData("selected-case-id");
    $field.val("");
    if (extraReset.length) {
        $(extraReset.join(", ")).val(""); // reset linked fields like punit, sunit
    }
    alert(`Please select a valid ${$field.attr("id")} from the list!`);
    $field.focus();
}


$(document).ready(function () {
    const $size = $("#size");
    $size
        .autocomplete({
            source: function (request, responseCallback) {
                $.ajax({
                    url: "/getdata",
                    method: "GET",
                    dataType: "json",
                    data: { term: request.term, fetchType: "size" },
                    success: function (res) {
                        if (res.success && Array.isArray(res.data)) {
                            const mapped = res.data.map((item) => ({
                                label: item.sizeName,
                                value: item.sizeName,
                                id: item.sizeId,
                                fullData: item,
                            }));
                            responseCallback(mapped);
                        } else {
                            responseCallback([]);
                        }
                    },
                    error: function () {
                        responseCallback([]);
                    },
                });
            },
            minLength: 0,
            select: function (event, ui) {
                $size.val(ui.item.label);
                $size.data("selected-size-id", ui.item.id);
                $size.data("valid-selection", true);
                updateFromSize(ui.item.label);
                $size.blur();
                return false;
            },
            change: function () {
                if (!$size.data("valid-selection") || !$size.val()) {
                    invalidateField($size, ["#punit", "#sunit", "#relation"]);
                }
            },
        })
        .on("focus", function () {
            $(this).autocomplete("search", "");
        })
        .on("input", function () {
            $(this).data("valid-selection", false);
        })
        .on("keydown", function (e) {
            if (e.key === "Enter") {
                e.preventDefault();
                const val = $(this).val().trim().toLowerCase();
                const menu = $(this).autocomplete("instance").menu.element;
                const $matched = menu.find("li div").filter(function () {
                    return $(this).text().toLowerCase() === val;
                });

                if ($matched.length) {
                    $matched.click(); // valid selection
                } else {
                    invalidateField($size, ["#punit", "#sunit", "#relation"]);
                }
            }
        });
});

// getcase
$(document).ready(function () {
    const $case = $("#case");
    $case
        .autocomplete({
            source: function (request, responseCallback) {
                $.ajax({
                    url: "/getdata",
                    method: "GET",
                    dataType: "json",
                    data: { term: request.term, fetchType: "case" },
                    success: function (res) {
                        if (res.success && Array.isArray(res.data)) {
                            const mapped = res.data.map((item) => ({
                                label: item.caseName,
                                value: item.caseName,
                                id: item.caseId,
                                fullData: item,
                            }));
                            responseCallback(mapped);
                        } else {
                            responseCallback([]);
                        }
                    },
                    error: function () {
                        responseCallback([]);
                    },
                });
            },
            minLength: 0,
            select: function (event, ui) {
                $case.val(ui.item.label);
                $case.data("selected-case-id", ui.item.id);
                $case.data("valid-selection", true);
                $case.blur();
                return false;
            },
            change: function () {
                if (!$case.data("valid-selection") || !$case.val()) {
                    invalidateField($case);
                }
            },
        })
        .on("focus", function () {
            $(this).autocomplete("search", "");
        })
        .on("input", function () {
            $(this).data("valid-selection", false);
        })
        .on("keydown", function (e) {
            if (e.key === "Enter") {
                e.preventDefault();
                const val = $(this).val().trim().toLowerCase();
                const menu = $(this).autocomplete("instance").menu.element;
                const $matched = menu.find("li div").filter(function () {
                    return $(this).text().toLowerCase() === val;
                });

                if ($matched.length) {
                    $matched.click(); // valid selection
                } else {
                    invalidateField($case);
                }
            }
        });
});

//create logic
let selectedRow = null;

let rowCount = $("#tbody tr").not(":first-child").length;

function checkSCM(code) {
    return new Promise((resolve, reject) => {
        if (code !== "") {
            $.ajax({
                url: "/checkSCMcode",
                type: "POST",
                data: {
                    SCM_Code: code,
                },
                dataType: "json",
                success: function (res) {
                    console.log(res);
                    if (res.success == 1) {
                        alert(
                            `This Scm Code : ${res.SCM_Code} is already present in ${res.GItem_Name}!!`
                        );
                        $("#code").val("");
                        $("#code").focus();
                        resolve(false);
                    } else {
                        resolve(true);
                    }
                },
                error: function (error) {
                    console.log(`Error ${error}`);
                    reject(error);
                },
            });
        } else {
            resolve(true);
        }
    });
}

async function add() {
    let code = $("#code").val();

    let duplicate = false;
    $("#tbody tr").each(function () {
        let existingCode = $(this).find('input[name="scmCode[]"]').val();
        if (existingCode && existingCode.trim() === code.trim()) {
            duplicate = true;
            return false;
        }
    });
    if (duplicate) {
        alert("This SCM Code is already added in the table!");
        $("#code").focus();
        return;
    }

    const isSCMAvailable = await checkSCM(code);
    if (!isSCMAvailable) {
        return;
    }

    let size = $("#size").data("selected-size-id");
    let sizeText = $("#size").val();

    let caseVal = $("#case").data("selected-case-id") ?? 0;
    let caseText = $("#case").val();

    let punit = $("#punit").val();
    let punitText = $("#punit option:selected").text();

    let sunit = $("#sunit").val();
    let sunitText = $("#sunit option:selected").text();

    let relation = $("#relation").val();
    console.log(code, size, caseVal, punit, sunit, relation);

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
        <td style='display: none;'><input type="text" class="form-control form-control-sm" name="giDetailId[]" value="" readonly></td>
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
    const size = $("#size").data("selected-size-id");
    const sizeText = $("#size").val();

    const caseVal = $("#case").data("selected-case-id");
    const caseText = $("#case").val();

    const punit = $("#punit").val();
    const punitText = $("#punit option:selected").text();

    const sunit = $("#sunit").val();
    const sunitText = $("#sunit option:selected").text();

    const relation = $("#relation").val();

    const giDetailId = $("#giDetailId").val() ?? "";

    console.log(code, size, punit, sunit, relation);

    if (!code || !size || !punit || !sunit || !relation) {
        alert("Please fill in all fields before modifying.");
        return;
    }

    selectedRow.find("td:eq(1) input").val(code);
    selectedRow.find("td:eq(2) input").val(sizeText).data("value", size);
    selectedRow.find("td:eq(3) input").val(caseText).data("value", caseVal);
    selectedRow.find("td:eq(4) input").val(punitText).data("value", punit);
    selectedRow.find("td:eq(5) input").val(sunitText).data("value", sunit);
    selectedRow.find("td:eq(6) input").val(relation);
    selectedRow
        .find("td:eq(7) input")
        .val(giDetailId)
        .data("value", giDetailId);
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
    const sizeInput = cells.eq(2).find("input");
    $("#size").val(sizeInput.val());
    $("#size").data("selected-size-id", sizeInput.data("value"));
    const caseInput = cells.eq(3).find("input");
    $("#case").val(caseInput.val());
    $("#case").data("selected-case-id", caseInput.data("value"));
    // const caseInput = cells.eq(3).find("input");
    // $("#case").val(caseInput.data("value"));
    const punitInput = cells.eq(4).find("input");
    $("#punit").val(punitInput.data("value"));
    const sunitInput = cells.eq(5).find("input");
    $("#sunit").val(sunitInput.data("value"));
    $("#relation").val(cells.eq(6).find("input").val());
    $("#giDetailId").val(cells.eq(7).find("input").val());
    btnDisabled(false);
}

$(document).on("click", ".deleteBtn", function () {
    $(this).closest("tr").remove();
    renumberRows();
    checkSubmitBtn();
});
