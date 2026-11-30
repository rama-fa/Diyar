const button = document.getElementById("locate-btn");
const message = document.getElementById("location-msg");

// المسافة بالكيلومتر بين نقطتين
function getDistance(lat1, lng1, lat2, lng2) {
    const toRad = Math.PI / 180;
    const dLat = (lat2 - lat1) * toRad;
    const dLng = (lng2 - lng1) * toRad;
    const a = Math.sin(dLat / 2) ** 2 +
        Math.cos(lat1 * toRad) * Math.cos(lat2 * toRad) * Math.sin(dLng / 2) ** 2;
    return 6371 * 2 * Math.asin(Math.sqrt(a));
}

function showNearest(position) {
    const grid = document.querySelector(".places-grid");
    const cards = Array.from(document.querySelectorAll(".place-card"));

    cards.forEach(function (card) {
        card.dataset.distance = getDistance(
            position.coords.latitude, position.coords.longitude,
            Number(card.dataset.lat), Number(card.dataset.lng)
        );

        let label = card.querySelector(".distance");
        if (!label) {
            label = document.createElement("p");
            label.className = "distance";
            card.appendChild(label);
        }
        label.textContent = "يبعد " + Number(card.dataset.distance).toFixed(1) + " كم تقريبًا";
    });

    cards.sort(function (a, b) {
        return a.dataset.distance - b.dataset.distance;
    });
    cards.forEach(function (card) {
        grid.appendChild(card);
    });

    message.textContent = "تم ترتيب الأماكن من الأقرب";
}

button.addEventListener("click", function () {
    if (!navigator.geolocation) {
        message.textContent = "المتصفح لا يدعم تحديد الموقع";
        return;
    }

    message.textContent = "جاري تحديد موقعك...";

    navigator.geolocation.getCurrentPosition(showNearest, function () {
        message.textContent = "تعذر تحديد الموقع، تأكد من السماح للمتصفح";
    });
});