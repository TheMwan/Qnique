// Product data with categories
const productsData = {
    lipolyticsolutions: ["Phosphatidylcholine (PPC)", "Deoxycholic Acid", "L-Carnitine"],
    skinwhitening: ["Tranexamic Acid", "Glutathione", "Vitamin C", "Kojic Acid"],
    antiaging: ["Hyaluronic Acid", "Retinoic Acid", "Collagen Peptides", "Epidermal Growth Factor (EGF)"],
    vitaminsantioxidants: ["Vitamin B1", "Vitamin B5", "Vitamin B6", "Vitamin B12", "Vitamin E", "Ascorbic Acid (Vitamin C)", "Alpha-Lipoic Acid"],
    botulinumtoxin: ["Botox"],
    dermalfillers: ["Hyaluronic Acid Fillers", "Calcium Hydroxylapatite (e.g., Radiesse)"],
    enzymesplantextracts: ["Artichoke Extract", "Organic Silica", "Ginkgo Biloba"],
    depigmentation: ["Arbutin", "Niacinamide", "Azelaic Acid"],
    microneedlingserums: ["Peptide Serums", "Amino Acid Blends"],
};

// Function to load products based on the selected category
function loadProducts(category) {
    const productsSelect = document.getElementById("products");
    productsSelect.innerHTML = "<option value=''>-- Select Product --</option>";

    if (productsData[category]) {
        productsData[category].forEach(product => {
            const option = document.createElement("option");
            option.value = product.toLowerCase();
            option.text = product;
            productsSelect.appendChild(option);
        });
    }
}

// Function to send data to the server
function sendDataToServer() {
    const category = document.getElementById("categories").value;
    const product = document.getElementById("products").value;

    if (category && product) {
        fetch('insert_data.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ category, product })
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
        })
        .catch(error => {
            console.error('Error:', error);
        });
    } else {
        alert("Please select both a category and a product.");
    }
}
