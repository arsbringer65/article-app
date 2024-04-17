<script>
    // document.getElementById('province').addEventListener('change', function() {
    //     let selectedProvince = this.value;
    //     fetchCities(selectedProvince);
    // });

    $(document).ready(function() {
    // Your code here
    // This code will execute when the DOM is fully loaded
    var selectedProvince = $('#province').val();
        fetchCities(selectedProvince);
        console.log(selectedProvince);
    });


    function fetchCities(selectedProvince) {
        $('#city').empty();
        $.ajax({
            type: 'POST',
            // url: 'https://countriesnow.space/api/v0.1/countries/state/cities',
            url: "{{ env('COUNTRY_API').'/state/cities' }}",
            data: {
                country: 'Philippines',
                // state: selectedProvince
                state: selectedProvince
            },
            dataType: 'json',
            success: function(response) {
                const res = response.data
                console.log(res)
                if (res.length <= 0) {
                    document.getElementById('cityDropdownContainer').style.display = 'none';

                } else {
                    document.getElementById('cityDropdownContainer').style.display = 'block';

                }
                const cityDropdown = document.getElementById('city');
                // cityDropdown.innerHTML = '<option disabled selected>Select City</option>';
                res.forEach(city => {
                    let option = document.createElement('option');
                    option.value = city;
                    option.textContent = city;
                    cityDropdown.appendChild(option);
                });


            },


            error: function(error) {
                console.error('Error fetching cities:', error);
            }
        });
    }
</script>