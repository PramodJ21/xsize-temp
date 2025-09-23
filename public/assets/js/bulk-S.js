$("#downloadBtn").on("click", function () {
    const btn = $(this);
    const loadingDiv = $("#loading");
    const saleDate = $("#saleDate").val();

    btn.prop("disabled", true);
    loadingDiv.show();

    $.ajax({
        url: "getSaleSample",
        type: "POST",
        data: { saleDate: saleDate },
        success: function (data) {
            const processedData = data.map((item) => ({
                ...item,
                SaleQty: item.SaleQty || "",
            }));

            const wb = XLSX.utils.book_new();
            const wsData = XLSX.utils.json_to_sheet(processedData);
            XLSX.utils.book_append_sheet(wb, wsData, "Sample Data");
            XLSX.writeFile(wb, "Sample_Data.xlsx");
        },
        error: function (xhr, status, error) {
            console.error("Error:", error);
            alert("Error generating Excel file");
        },
        complete: function () {
            btn.prop("disabled", false);
            loadingDiv.hide();
        },
    });
});

$(document).ready(function () {
    $(".start_date_picker").datepicker({
        maxDate: new Date(),
        dateFormat: "dd-M-yy",
        language: "en",
        autoClose: true,
        onSelect: function (selectedDate) {
            var selected = new Date(selectedDate);
        },
    });
});

$(".start_date_picker").on("change", function () {
    $(this).val($(this).val());
});
function formatExcelDate(serial) {
    const utc_days = Math.floor(serial - 25569);
    const utc_value = utc_days * 86400;
    const date_info = new Date(utc_value * 1000);
    const options = { year: "2-digit", month: "short" };
    return date_info.toLocaleDateString("en-US", options).replace(",", "");
}
document.getElementById("uploadForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const saleDate1 = document.getElementById("date").value;
    const formData = new FormData(this);
    formData.append("saleDate", saleDate1);

    fetch("processSExcel", {
        method: "POST",
        body: formData,
    })
        .then((r) => r.json())
        .then((response) => {
            console.log(response);
            if (response.success) {
                lastResponseData = response.data;
                const tbody = document.getElementById("previewBody");
                tbody.innerHTML = "";
                let foundCount = 0,
                    notFoundCount = 0,
                    totalAMT = 0;
                response.data.forEach((item) => {
                    const isFound =
                        (item.isFound === "Y" || item.isFound === true) &&
                        item.SaleQty != 0;
                    if (isFound) {
                        foundCount++;
                        // totalAMT += Number(item.rate) || 0;
                    } else {
                        notFoundCount++;
                    }
                    const tr = document.createElement("tr");
                    tr.innerHTML = `
                  <td class="${
                      item.SaleQty != 0 ? "text-success" : "text-danger"
                  }">${item.GItem_Name}</td>
                  <td class="${
                      item.SaleQty != 0 ? "text-success" : "text-danger"
                  }">${item.scmCode || ""}</td>
                  <td class="${
                      item.SaleQty != 0 ? "text-success" : "text-danger"
                  }">${item.OpStock}</td>
                  <td class="${
                      item.SaleQty != 0 ? "text-success" : "text-danger"
                  }">${item.SaleQty}</td>
                  <td class="${
                      item.SaleQty != 0 ? "text-success" : "text-danger"
                  }">${item.Size_Name}</td>
                  <td class="${isFound ? "text-success" : "text-danger"}">
                    ${isFound ? "Found" : "Not Found"}
                  </td>`;
                    tbody.appendChild(tr);
                });

                document.getElementById("totitem").value = foundCount;
                document.getElementById("gi_date").value =
                    document.getElementById("date").value;
                document.getElementById("totamt").value = totalAMT;

                document.getElementById("foundCount").textContent = foundCount;
                document.getElementById("notFoundCount").textContent =
                    notFoundCount;
                // document
                //     .getElementById("previewContainer")
                //     .classList.remove("d-none");
            } else if (response.success == 2) {
                alert(response.message);
            } else {
                alert("Error: " + (response.message || "Unknown error"));
            }
        })
        .catch((err) => {
            console.error("Upload/parse error", err);
            alert("An error occurred while uploading the file.");
        });
});

document.getElementById("submitForm").addEventListener("submit", function (e) {
    e.preventDefault();

    // Clear previously appended hidden inputs
    document
        .querySelectorAll('input[name="dataStr[]"]')
        .forEach((i) => i.remove());

    const payloads = [];
    lastResponseData.forEach((item) => {
        if (item.isFound === "Y" && item.SaleQty != 0) {
            const parts = [
                item.GI_Detail_Id,
                item.GItem_Id,
                item.Size_Id,
                parseFloat(item.PurchaseRate).toFixed(2),
                parseFloat(item.SaleRate).toFixed(2),
                parseFloat(item.SaleQty).toFixed(2),
                parseFloat(item.SaleRate).toFixed(2),
                parseFloat(item.SaleQty).toFixed(2),
                (item.SaleRate * item.SaleQty).toFixed(2),
            ];
            const valueStr = parts.join(":");
            payloads.push(valueStr);

            const hidden = document.createElement("input");
            hidden.type = "hidden";
            hidden.name = "dataStr[]";
            hidden.value = valueStr;
            this.appendChild(hidden);
        }
    });
    // console.log('Submitting the following dataStr[] values:', payloads);
    this.submit();
    const formData = new FormData(this);
    // console.log('Full form data:');
    for (let [key, value] of formData.entries()) {
        console.log(`${key}: ${value}`);
    }
});
