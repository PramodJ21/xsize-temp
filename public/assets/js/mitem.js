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
                        console.log(res.data);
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
            console.log(res.data);

            let tbody = $("#tbody");
            tbody.empty(); // clear old rows if needed

            res.data.forEach((item, index) => {
                let row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td class="px-1 col-2">
                            <div><label>${item.size.sizeName} ml</label></div>
                        </td>
                        <td class="px-1 col-2">
                            <div><label>${item.scmCode}</label></div>
                        </td>
                        <td class="px-1 col-2">
                            <div><label>   1 ${item.p_unit.unitName} = ${
                    item.relation
                } ${item.s_unit.unitName}</label></div>
                        </td>
                        <td class="px-1">
                            <div><input type="text" class="form-control form-control-sm" value="0.00"  /></div>
                        </td>
                        <td class="px-1">
                            <div><input type="text" class="form-control form-control-sm" value="0.00"  /></div>
                        </td>
                        <td class="px-1">
                            <div><input type="text" class="form-control form-control-sm" value="0.00"  /></div>
                        </td>
                        <td class="text-nowrap">
                            <input class="btn btn-warning btn-sm delete_btn" value="Delete" type="button">
                        </td>
                    </tr>`;
                tbody.append(row);
            });
        },
        error: function () {
            alert("Failed to fetch Item!");
        },
    });
}
$(document).on("click", ".delete_btn", function () {
    $(this).closest("tr").remove();
});
