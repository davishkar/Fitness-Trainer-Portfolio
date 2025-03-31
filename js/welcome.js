//calander js
document.addEventListener("DOMContentLoaded", function () {
    const monthSelect = document.getElementById("month-select");
    const yearSelect = document.getElementById("year-select");
    const calendarGrid = document.getElementById("calendar-grid");

    // Populate Month and Year Selectors
    const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    const currentYear = new Date().getFullYear();
    const currentMonth = new Date().getMonth();

    months.forEach((month, index) => {
        const option = document.createElement("option");
        option.value = index;
        option.textContent = month;
        if (index === currentMonth) option.selected = true;
        monthSelect.appendChild(option);
    });

    for (let year = currentYear - 10; year <= currentYear + 10; year++) {
        const option = document.createElement("option");
        option.value = year;
        option.textContent = year;
        if (year === currentYear) option.selected = true;
        yearSelect.appendChild(option);
    }

    function generateCalendar(month, year) {
        calendarGrid.innerHTML = "";
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();

        for (let i = 0; i < firstDay; i++) {
            const emptyCell = document.createElement("div");
            calendarGrid.appendChild(emptyCell);
        }

        for (let day = 1; day <= daysInMonth; day++) {
            const dayElement = document.createElement("div");
            dayElement.classList.add("calendar-day");
            dayElement.textContent = day;
            dayElement.addEventListener("click", function () {
                document.querySelectorAll(".calendar-day").forEach(el => el.classList.remove("selected"));
                dayElement.classList.add("selected");
            });
            calendarGrid.appendChild(dayElement);
        }
    }

    monthSelect.addEventListener("change", () => generateCalendar(parseInt(monthSelect.value), parseInt(yearSelect.value)));
    yearSelect.addEventListener("change", () => generateCalendar(parseInt(monthSelect.value), parseInt(yearSelect.value)));

    generateCalendar(currentMonth, currentYear);
});
//chart
document.addEventListener("DOMContentLoaded", function () {
    const ctx = document.getElementById("goalChart").getContext("2d");

    new Chart(ctx, {
        type: "line", // You can change to 'line', 'doughnut', etc.
        data: {
            labels: ["January", "February", "March", "April", "May"],
            datasets: [
                {
                    label: "Progress",
                    data: [20, 40, 60, 80, 100],
                    backgroundColor: "rgba(54, 162, 235, 0.5)",
                    borderColor: "rgba(54, 162, 235, 1)",
                    borderWidth: 2,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: { beginAtZero: true },
            },
        },
    });
});

//cal
