
window.onload = function() {
    const lookBtn = document.getElementById("lookup");
    const resultDiv = document.getElementById("result");

    lookBtn.addEventListener("click", function() {
        const country = document.getElementById("country").value;

        fetch(`world.php?country=${encodeURIComponent(country)}`)
            .then(response => response.text())
            .then(data => {
                resultDiv.innerHTML = data;
            })
            .catch(error => {
                resultDiv.innerHTML = "Error! Unable to fetch data. Please try again.";
                console.error("Error:", error);
            });
    });
};
