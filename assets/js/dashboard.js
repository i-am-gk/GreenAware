/* ==========================================================================
   GreenAware — Dashboard Interactions, Live Table Filter & amCharts 5 Visuals
   ========================================================================== */
document.addEventListener("DOMContentLoaded", function () {
    // 1. Sidebar accordion toggles
    var sidebarBtns = document.querySelectorAll(".sidebar-btn");
    sidebarBtns.forEach(function (btn) {
        btn.addEventListener("click", function () {
            var item = btn.closest(".sidebar-item");
            if (!item) return;
            item.classList.toggle("open");
        });
    });

    // 2. Live search filter across tables and item cards
    var searchInput = document.getElementById("globalSearchInput");
    if (searchInput) {
        searchInput.addEventListener("input", function () {
            var term = searchInput.value.trim().toLowerCase();
            var rows = document.querySelectorAll(".data-table tbody tr");
            rows.forEach(function (row) {
                var text = row.textContent.toLowerCase();
                row.style.display = text.indexOf(term) !== -1 ? "" : "none";
            });

            var cards = document.querySelectorAll(".cards-grid .item-card");
            cards.forEach(function (card) {
                var text = card.textContent.toLowerCase();
                card.style.display = text.indexOf(term) !== -1 ? "" : "none";
            });
        });
    }

    // 3. Confirmation prompt for destructive POST forms
    var confirmForms = document.querySelectorAll("form[data-confirm]");
    confirmForms.forEach(function (form) {
        form.addEventListener("submit", function (e) {
            var msg = form.getAttribute("data-confirm") || "Are you sure?";
            if (!window.confirm(msg)) {
                e.preventDefault();
            }
        });
    });

    // 4. Initialize amCharts 5 widgets if present on the dashboard page
    var chartHost = document.getElementById("dashboardChartsRoot");
    if (chartHost && typeof am5 !== "undefined") {
        var statsUrl = chartHost.getAttribute("data-stats-url");
        initGlobeChart();
        initWorldFocusMap();
        if (statsUrl) {
            loadLiveBarChart(statsUrl);
        }
    }
});

function initGlobeChart() {
    var el = document.getElementById("globeChart");
    if (!el || typeof am5map === "undefined") return;

    am5.ready(function () {
        var root = am5.Root.new("globeChart");
        root.setThemes([am5themes_Animated.new(root)]);

        var chart = root.container.children.push(
            am5map.MapChart.new(root, {
                panX: "rotateX",
                panY: "rotateY",
                projection: am5map.geoOrthographic(),
                paddingBottom: 12,
                paddingTop: 12,
                paddingLeft: 12,
                paddingRight: 12
            })
        );

        var backgroundSeries = chart.series.push(am5map.MapPolygonSeries.new(root, {}));
        backgroundSeries.mapPolygons.template.setAll({
            fill: am5.color(0xd8f3dc),
            fillOpacity: 0.7,
            strokeOpacity: 0
        });
        backgroundSeries.data.push({
            geometry: am5map.getGeoRectangle(90, 180, -90, -180)
        });

        var graticuleSeries = chart.series.push(am5map.GraticuleSeries.new(root, {}));
        graticuleSeries.mapLines.template.setAll({
            strokeOpacity: 0.12,
            stroke: am5.color(0x2d6a4f)
        });

        var polygonSeries = chart.series.push(
            am5map.MapPolygonSeries.new(root, {
                geoJSON: am5geodata_worldLow
            })
        );

        polygonSeries.mapPolygons.template.setAll({
            tooltipText: "{name}",
            fill: am5.color(0x2eb82e),
            stroke: am5.color(0xffffff),
            strokeWidth: 0.5,
            interactive: true
        });

        polygonSeries.mapPolygons.template.states.create("hover", {
            fill: am5.color(0x1b5e20)
        });

        chart.animate({
            key: "rotationX",
            from: 0,
            to: 360,
            duration: 32000,
            loops: Infinity
        });

        chart.appear(800, 100);
    });
}

function initWorldFocusMap() {
    var el = document.getElementById("mapChart");
    if (!el || typeof am5map === "undefined") return;

    am5.ready(function () {
        var focusRegions = [
            { id: "US", name: "United States", value: 74, focus: "Urban Recycling & Clean Energy" },
            { id: "GB", name: "United Kingdom", value: 68, focus: "Zero-Waste Communities" },
            { id: "CN", name: "China", value: 86, focus: "Reforestation & Air Quality" },
            { id: "IN", name: "India", value: 82, focus: "Water Conservation & Tree Drives" },
            { id: "PK", name: "Pakistan", value: 88, focus: "Billion Tree & Climate Resilience" },
            { id: "BR", name: "Brazil", value: 91, focus: "Amazon Forest Conservation" },
            { id: "AU", name: "Australia", value: 71, focus: "Coastal & Wildlife Protection" },
            { id: "ZA", name: "South Africa", value: 65, focus: "Water Stewardship" }
        ];

        var root = am5.Root.new("mapChart");
        root.setThemes([am5themes_Animated.new(root)]);

        var chart = root.container.children.push(
            am5map.MapChart.new(root, {
                panX: "none",
                panY: "none",
                wheelY: "none",
                projection: am5map.geoNaturalEarth1()
            })
        );

        var polygonSeries = chart.series.push(
            am5map.MapPolygonSeries.new(root, {
                geoJSON: am5geodata_worldLow,
                exclude: ["AQ"]
            })
        );

        polygonSeries.mapPolygons.template.setAll({
            fill: am5.color(0xddebe0),
            stroke: am5.color(0xffffff)
        });

        var bubbleSeries = chart.series.push(
            am5map.MapPointSeries.new(root, {
                valueField: "value",
                calculateAggregates: true,
                polygonIdField: "id"
            })
        );

        var circleTemplate = am5.Template.new({});

        bubbleSeries.bullets.push(function (root) {
            var container = am5.Container.new(root, {});
            container.children.push(
                am5.Circle.new(
                    root,
                    {
                        radius: 14,
                        fillOpacity: 0.78,
                        fill: am5.color(0x2eb82e),
                        stroke: am5.color(0xffffff),
                        strokeWidth: 1.5,
                        cursorOverStyle: "pointer",
                        tooltipText: "[bold]{name}[/]\nPriority Index: {value}/100\nFocus: {focus}"
                    },
                    circleTemplate
                )
            );

            container.children.push(
                am5.Label.new(root, {
                    text: "{value}",
                    fill: am5.color(0xffffff),
                    fontSize: 10,
                    fontWeight: "600",
                    populateText: true,
                    centerX: am5.p50,
                    centerY: am5.p50
                })
            );

            return am5.Bullet.new(root, { sprite: container, dynamic: true });
        });

        bubbleSeries.set("heatRules", [
            {
                target: circleTemplate,
                dataField: "value",
                min: 11,
                max: 22,
                minValue: 50,
                maxValue: 100,
                key: "radius"
            },
            {
                target: circleTemplate,
                dataField: "value",
                min: am5.color(0x4caf50),
                max: am5.color(0xd93025),
                minValue: 60,
                maxValue: 95,
                key: "fill"
            }
        ]);

        bubbleSeries.data.setAll(focusRegions);
        chart.appear(800, 100);
    });
}

function loadLiveBarChart(statsUrl) {
    var el = document.getElementById("barChart");
    if (!el || typeof am5xy === "undefined") return;

    fetch(statsUrl, { credentials: "same-origin" })
        .then(function (res) {
            if (!res.ok) throw new Error("Failed to load stats");
            return res.json();
        })
        .then(function (payload) {
            var rows = Array.isArray(payload.chart) ? payload.chart : [];
            if (rows.length === 0) {
                el.innerHTML = "<div class='empty-state'><i class='fas fa-chart-bar'></i><p>No eco-points recorded yet. Join activities or challenges to see live analytics!</p></div>";
                return;
            }
            renderLiveBarChart(rows, payload.chartLabel || "Eco-Points");
        })
        .catch(function () {
            el.innerHTML = "<div class='empty-state'><i class='fas fa-exclamation-circle'></i><p>Unable to load live chart data.</p></div>";
        });
}

function renderLiveBarChart(rows, valueLabel) {
    am5.ready(function () {
        var root = am5.Root.new("barChart");
        root.setThemes([am5themes_Animated.new(root)]);

        var chart = root.container.children.push(
            am5xy.XYChart.new(root, {
                panX: false,
                panY: false,
                wheelX: "none",
                wheelY: "none",
                paddingLeft: 0,
                paddingRight: 20
            })
        );

        var yRenderer = am5xy.AxisRendererY.new(root, { inversed: true, minGridDistance: 24 });
        yRenderer.grid.template.set("visible", false);

        var yAxis = chart.yAxes.push(
            am5xy.CategoryAxis.new(root, {
                categoryField: "label",
                renderer: yRenderer
            })
        );

        var xAxis = chart.xAxes.push(
            am5xy.ValueAxis.new(root, {
                min: 0,
                renderer: am5xy.AxisRendererX.new(root, {})
            })
        );

        var series = chart.series.push(
            am5xy.ColumnSeries.new(root, {
                name: valueLabel,
                xAxis: xAxis,
                yAxis: yAxis,
                valueXField: "value",
                categoryYField: "label",
                tooltip: am5.Tooltip.new(root, {
                    labelText: "{categoryY}: [bold]{valueX}[/] pts"
                })
            })
        );

        series.columns.template.setAll({
            cornerRadiusTR: 8,
            cornerRadiusBR: 8,
            strokeOpacity: 0,
            maxHeight: 36,
            fillOpacity: 0.9
        });

        series.set("heatRules", [
            {
                dataField: "valueX",
                min: am5.color(0x81c784),
                max: am5.color(0x1b5e20),
                target: series.columns.template,
                key: "fill"
            }
        ]);

        series.bullets.push(function () {
            return am5.Bullet.new(root, {
                locationX: 1,
                sprite: am5.Label.new(root, {
                    text: "{valueX} pts",
                    fill: am5.color(0x263238),
                    fontSize: 12,
                    fontWeight: "600",
                    centerY: am5.p50,
                    dx: 6,
                    populateText: true
                })
            });
        });

        yAxis.data.setAll(rows);
        series.data.setAll(rows);

        series.appear(800);
        chart.appear(800, 100);
    });
}
