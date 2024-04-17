<script>
    // document.addEventListener('DOMContentLoaded', function() {
    //     fetchCities();
        
    // });

    $(document).ready(function() {
    // Your code here
    // This code will execute when the DOM is fully loaded
        fetchProvinces();
        // console.log('hi');
    });

    function fetchProvinces() {
        $.ajax({
            type: 'POST',
            // url: 'https://countriesnow.space/api/v0.1/countries/state/cities',
            url: "{{ env('COUNTRY_API').'/states' }}",
            data: {
                country: 'Philippines'
            },
            dataType: 'json',
            success: function(response) {
                const res = response.data.states
                console.log("states retrieve: ", res)
                const province_dropdown = document.getElementById('province');
                // province_dropdown.innerHTML = '<option disabled selected>Select Province</option>';
                res.forEach(province => {
                    let option = document.createElement('option');
                    option.value = province.name;
                    option.textContent = province.name;
                    province_dropdown.appendChild(option);
                });


            },


            error: function(error) {
                console.error('Error fetching cities:', error);
            }
        });
    }
    
</script>