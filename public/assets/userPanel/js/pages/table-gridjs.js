class GridDatatable {
  init() {
    this.GridjsTableInit();
  }
  GridjsTableInit() {
    document.getElementById("table-gridjs") &&
      new gridjs.Grid({
        columns: [
          {
            name: "ID",
            formatter: function (e) {
              return gridjs.html('<span class="fw-semibold">' + e + "</span>");
            },
          },
          "Name",
          {
            name: "Email",
            formatter: function (e) {
              return gridjs.html('<a href="">' + e + "</a>");
            },
          },
          "Position",
          "Company",
          "Country",
          {
            name: "Actions",
            width: "120px",
            formatter: function (e) {
              return gridjs.html(
                "<button type='button' class='btn btn-sm btn-light'>Details</button>"
              );
            },
          },
        ],
        pagination: { limit: 5 },
        sort: !0,
        // search: !0,
        data: [
          [
            "11",
            "Alice",
            "alice@example.com",
            "Software Engineer",
            "ABC Company",
            "United States",
          ],
          [
            "12",
            "Bob",
            "bob@example.com",
            "Product Manager",
            "XYZ Inc",
            "Canada",
          ],
          [
            "13",
            "Charlie",
            "charlie@example.com",
            "Data Analyst",
            "123 Corp",
            "Australia",
          ],
          [
            "14",
            "David",
            "david@example.com",
            "UI/UX Designer",
            "456 Ltd",
            "United Kingdom",
          ],
          [
            "15",
            "Eve",
            "eve@example.com",
            "Marketing Specialist",
            "789 Enterprises",
            "France",
          ],
          [
            "16",
            "Frank",
            "frank@example.com",
            "HR Manager",
            "ABC Company",
            "Germany",
          ],
          [
            "17",
            "Grace",
            "grace@example.com",
            "Financial Analyst",
            "XYZ Inc",
            "Japan",
          ],
          [
            "18",
            "Hannah",
            "hannah@example.com",
            "Sales Representative",
            "123 Corp",
            "Brazil",
          ],
          [
            "19",
            "Ian",
            "ian@example.com",
            "Software Developer",
            "456 Ltd",
            "India",
          ],
          [
            "20",
            "Jane",
            "jane@example.com",
            "Operations Manager",
            "789 Enterprises",
            "China",
          ],
        ],
      }).render(document.getElementById("table-gridjs"))
     
  }
}
document.addEventListener("DOMContentLoaded", function (e) {
  new GridDatatable().init();
});
