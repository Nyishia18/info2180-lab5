document.addEventListener('DOMContentLoaded', function() {
    const lookupBtn = document.getElementById('lookup');
    const lookupCitiesBtn = document.getElementById('lookup-cities');
    const resultDiv = document.getElementById('result');
    const countryInput = document.getElementById('country');

    function performLookup(type) {
        const country = countryInput.value.trim();
        
        fetch(`world.php?country=${encodeURIComponent(country)}&lookup=${type}`)
            .then(response => response.text())
            .then(data => {
                resultDiv.innerHTML = data;
            })
            .catch(error => {
                console.error('Error:', error);
                resultDiv.innerHTML = '<p>Error fetching data. Please try again.</p>';
            });
    }

    lookupBtn.addEventListener('click', function() {
        performLookup('countries');
    });

    lookupCitiesBtn.addEventListener('click', function() {
        performLookup('cities');
    });

    // Allow pressing Enter to trigger country lookup
    countryInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            performLookup('countries');
        }
    });
});