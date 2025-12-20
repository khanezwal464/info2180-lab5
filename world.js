window.onload = function () {

    var lookBtn = document.getElementById("lookup");
    var lookCitiesBtn = document.getElementById("lookupCities");
    var resDiv = document.getElementById("result");

    /* ---------- LOOKUP COUNTRIES ---------- */
    lookBtn.addEventListener("click", function () {
        var country = document.getElementById("country").value;

        fetch("world.php?country=" + encodeURIComponent(country))
            .then(function (response) {
                return response.text();
            })
            .then(function (data) {
                resDiv.innerHTML = data;
            })
            .catch(function (error) {
                resDiv.innerHTML = "Error! Unable to fetch data. Please try again.";
                console.error(error);
            });
    });

    /* ---------- LOOKUP CITIES ---------- */
    lookCitiesBtn.addEventListener("click", function () {
        var country = document.getElementById("country").value;

        fetch("world.php?country=" + encodeURIComponent(country) + "&lookup=cities")
            .then(function (response) {
                return response.text();
            })
            .then(function (data) {
                resDiv.innerHTML = data;
            })
            .catch(function (error) {
                resDiv.innerHTML = "Error! Unable to find city at the moment. Please try again.";
                console.error(error);
            });
    });
};