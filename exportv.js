async function exportData() {
    const from = document.getElementById("from").value;
    const to   = document.getElementById("to").value;
    const format = document.getElementById("format").value;
    

    // === Έλεγχος αν λείπουν ημερομηνίες ===
    if (!from || !to) {
        alert("Πρέπει να συμπληρώσεις και τις δύο ημερομηνίες.");
        return;
    }

    // === Έλεγχος λογικής σειράς ημερομηνιών ===
    if (from > to) {
        alert("Μη αποδεκτό εύρος!");
        return;
    }

    // Φέρε μέχρι 5000 μετρήσεις
    const res = await fetch("api.php?action=get&limit=5000");
    const json = await res.json();

    if (json.status !== "ok") {
        alert("API Error");
        return;
    }

    let data = json.data;

    // ---- ΦΙΛΤΡΟ ΗΜΕΡΟΜΗΝΙΩΝ ----
    data = data.filter(r => {
        const d = r.ts.split(" ")[0]; // YYYY-MM-DD
        return d >= from && d <= to;
    });

    // === Έλεγχος αν δεν υπάρχουν μετρήσεις στο εύρος ===
    if (data.length === 0) {
        alert(`Δεν υπάρχουν μετρήσεις από ${from} έως ${to}.`);
        return;
    }

    // ---- ΦΙΛΤΡΟ ΑΙΣΘΗΤΗΡΩΝ ----
   
    // ---- FORMAT: JSON ----
    if (format === "json") {
        const blob = new Blob([JSON.stringify(data, null, 2)], {
            type: "application/json"
        });
        downloadBlob(blob, "export.json");
        return;
    }

    // ---- FORMAT: CSV ----
    if (format === "csv") {
        let csv = "date,time,temperature,humidity,CO\n";

        data.forEach(r => {
            const [date, time] = r.ts.split(" ");
            csv += `${date},${time},${r.temperature ?? ""},${r.humidity ?? ""},${r.CO ?? ""}\n`;
        });

        const blob = new Blob([csv], {type: "text/csv"});
        downloadBlob(blob, "export.csv");
        return;
    }

    // ---- FORMAT: XLSX ----
    if (format === "xlsx") {

        const rows = data.map(r => {
            const [date, time] = r.ts.split(" ");

            return {
                date: date,
                time: time,
                temperature: r.temperature !== null ? String(r.temperature) : "",
                humidity: r.humidity !== null ? String(r.humidity) : "",
                CO: r.CO !== null ? String(r.CO) : ""
            };
        });

        const ws = XLSX.utils.json_to_sheet(rows);

        // === TRUE AUTOFIT COLUMN WIDTH (Excel-like) ===
        const keys = Object.keys(rows[0]);

        const colWidths = keys.map(key => {
            let maxLen = key.length;

            rows.forEach(row => {
                const v = row[key] ? row[key].toString() : "";
                if (v.length > maxLen) maxLen = v.length;
            });

            return { wch: maxLen + 1 };  // +1 small padding
        });

        ws["!cols"] = colWidths;

        

        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, "Data");

        XLSX.writeFile(wb, "export.xlsx");
    }
}

function downloadBlob(blob, filename) {
    const a = document.createElement("a");
    a.href = URL.createObjectURL(blob);
    a.download = filename;
    a.click();
}
