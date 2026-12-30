
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('attendanceSearch');
    const resetButton = document.getElementById('attendanceReset');
    const table = document.getElementById('attendanceTable');
    const noResults = document.getElementById('attendanceNoResults');

    if (!searchInput || !resetButton || !table || !noResults) {
        return;
    }

    const rows = Array.from(
        table.querySelectorAll('.attendance-data-row')
    );

    function filterAttendance() {
        const searchValue = searchInput.value.trim().toLowerCase();
        let visibleCount = 0;

        rows.forEach(function (row) {
            const rowText = row.textContent.toLowerCase();
            const matches = rowText.includes(searchValue);

            row.hidden = !matches;

            if (matches) {
                visibleCount++;
            }
        });

        noResults.hidden = visibleCount !== 0;
    }

    searchInput.addEventListener('input', filterAttendance);

    resetButton.addEventListener('click', function () {
        searchInput.value = '';
        filterAttendance();
        searchInput.focus();
    });
});
