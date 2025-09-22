$(document).on("focus", ".autocomplete", function (e) {
    $("#s_coname")
        .autocomplete({
            minLength: 2,
            autoFocus: true,
            delay: 0,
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
                        console.log(data);

                        response(data.Supplier);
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
});
$(document).ready(function () {
    $(".start_date_picker").datepicker({
        maxDate: new Date(),
        changeMonth: true,
        changeYear: true,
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
    const formData = new FormData(this);
    // console.log(FormData);

    fetch("processPExcel", {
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
                        item.isFound === "Y" ||
                        item.isFound === true ||
                        item.search === "Y";
                    if (isFound || item.search) {
                        foundCount++;
                        totalAMT += Number(item.rate) || 0;
                    } else {
                        notFoundCount++;
                        // console.log(item);
                    }
                    const tr = document.createElement("tr");
                    tr.innerHTML = `
                <td>${item.srNo}</td>
                <td>${item.itemName}</td>
                <td>${item.scmCode || ""}</td>
               <td>${formatExcelDate(item.Mfg)}</td>
                <td>${item.batchNo || ""}</td>
                <td>${item.totalBottle || ""}</td>
                <td class="${isFound ? "text-success" : "text-danger"}">
                  ${isFound ? "Found" : "Not Found"}
                </td>`;
                    tbody.appendChild(tr);
                });

                document.getElementById("totitem").value = foundCount;
                document.getElementById("gr_date").value =
                    document.getElementById("tp_date").value;
                document.getElementById("gr_tpno").value =
                    document.getElementById("tp_No").value;
                document.getElementById("totamt").value = totalAMT;

                document.getElementById("foundCount").textContent = foundCount;
                document.getElementById("notFoundCount").textContent =
                    notFoundCount;

                console.log(notFoundCount);

                // document
                //     .getElementById("previewContainer")
                //     .classList.remove("d-none");
                if (notFoundCount > 0) {
                    document
                        .getElementById("submitbtn")
                        .setAttribute("disabled", true);
                } else {
                    document
                        .getElementById("submitbtn")
                        .removeAttribute("disabled");
                }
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
        if (item.isFound === "Y" || item.search === "Y") {
            const parts = [
                item.GI_Detail_Id,
                item.Size_Id,
                item.batchNo,
                formatExcelDate(item.Mfg),
                parseFloat(item.rate || 0).toFixed(2),
                parseFloat(item.totalBottle).toFixed(2),
                (item.rate * item.totalBottle).toFixed(2),
                item.search === "Y" ? 1 : 0,
                item.GItem_Id || 0,
            ];
            const valueStr = parts.join(":");
            payloads.push(valueStr);

            const hidden = document.createElement("input");
            hidden.type = "hidden";
            hidden.name = "dataStr[]";
            hidden.value = valueStr;
            this.appendChild(hidden);
            // console.log(hidden); 1129::BTBL6-030625/281:May 25:245.00:144.00:35280.00:1:787
        }
    });

    this.submit();
    // const formData = new FormData(this);
    // for (let [key, value] of formData.entries()) {
    //     console.log(`${key}: ${value}`);
    // }
});
