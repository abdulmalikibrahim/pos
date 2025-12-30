/**
 * Build logical table matrix that accounts for rowspan & colspan.
 * Returns array-of-arrays: matrix[rowIndex][colIndex] = cellText
 */
function buildTableMatrix(tableId) {
    const table = document.getElementById(tableId);
    if (!table) return [];
    const trs = Array.from(table.querySelectorAll("tbody tr"));
    const rowCount = trs.length;
    const grid = Array.from({
        length: rowCount
    }, () => []);
    trs.forEach((tr, rIdx) => {
        let colIdx = 0;
        const cells = Array.from(tr.children); // td / th in the row
        cells.forEach(cell => {
            // find next free col index for this physical row
            while (grid[rIdx][colIdx] !== undefined) colIdx++;
            const rowspan = parseInt(cell.getAttribute("rowspan")) || 1;
            const colspan = parseInt(cell.getAttribute("colspan")) || 1;
            const text = cell.textContent.trim();
            for (let rr = 0; rr < rowspan; rr++) {
                for (let cc = 0; cc < colspan; cc++) {
                    const rTarget = rIdx + rr;
                    const cTarget = colIdx + cc;
                    if (!grid[rTarget]) grid[rTarget] = [];
                    grid[rTarget][cTarget] = text;
                }
            }
            colIdx += colspan;
        });
    });
    return grid;
}
/**
 * Populate select options from logical matrix column
 */
function populateFilterFromMatrix(matrix, columnIndex, selectId) {
    const select = document.getElementById(selectId);
    if (!select) return;
    // clear existing options
    select.innerHTML = "";
    // default option
    const def = document.createElement("option");
    def.value = "";
    def.textContent = "All";
    select.appendChild(def);
    const values = new Set();
    matrix.forEach(row => {
        const v = (row[columnIndex] || "").trim();
        if (v) values.add(v.toLowerCase()); // store lowercase for consistency
    });
    // preserve original case for display: take first matching original
    const displayMap = {};
    matrix.forEach(row => {
        const raw = (row[columnIndex] || "").trim();
        if (!raw) return;
        const key = raw.toLowerCase();
        if (!displayMap[key]) displayMap[key] = raw;
    });
    Array.from(values).sort().forEach(lowerVal => {
        const option = document.createElement("option");
        option.value = lowerVal; // compare lowercase
        option.textContent = displayMap[lowerVal] || lowerVal;
        select.appendChild(option);
    });
}
/**
 * Filter table rows using the matrix (handles rowspan)
 * shopCol, itemCol are logical column indexes
 */
function filterTableUsingMatrix(tableId, matrix, shopCol, itemCol, shopSelectId, itemSelectId) {
    const table = document.getElementById(tableId);
    if (!table) return;
    const shopVal = (document.getElementById(shopSelectId).value || "").toLowerCase();
    const itemVal = (document.getElementById(itemSelectId).value || "").toLowerCase();
    const trs = Array.from(table.querySelectorAll("tbody tr"));
    trs.forEach((tr, rIdx) => {
        const logicalRow = matrix[rIdx] || [];
        const tdShop = ((logicalRow[shopCol] || "") + "").trim().toLowerCase();
        const tdItem = ((logicalRow[itemCol] || "") + "").trim().toLowerCase();
        const okShop = (shopVal === "" || tdShop === shopVal);
        const okItem = (itemVal === "" || tdItem === itemVal);
        tr.style.display = (okShop && okItem) ? "" : "none";
    });
}
/* ------------- INIT ------------- */
/* Sesuaikan ID dan kolom logis di sini */
document.addEventListener("DOMContentLoaded", function() {
    const TABLE_ID = "datatable";
    const SHOP_COL = 2; // logical index kolom Shop
    const ITEM_COL = 4; // logical index kolom Item
    const SHOP_SEL = "filterShop";
    const ITEM_SEL = "filterItem";
    // build logical matrix
    let matrix = buildTableMatrix(TABLE_ID);
    // populate selects
    populateFilterFromMatrix(matrix, SHOP_COL, SHOP_SEL);
    populateFilterFromMatrix(matrix, ITEM_COL, ITEM_SEL);
    // add listeners
    const selShop = document.getElementById(SHOP_SEL);
    const selItem = document.getElementById(ITEM_SEL);
    const doFilter = () => {
        // jika tabel dinamis (baris ditambah/hapus), rebuild matrix tiap filter:
        matrix = buildTableMatrix(TABLE_ID);
        filterTableUsingMatrix(TABLE_ID, matrix, SHOP_COL, ITEM_COL, SHOP_SEL, ITEM_SEL);
    };
    if (selShop) selShop.addEventListener("change", doFilter);
    if (selItem) selItem.addEventListener("change", doFilter);
});
