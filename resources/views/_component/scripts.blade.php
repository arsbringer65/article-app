<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('js/bootstrap.js') }}" />
</script>

{{-- Petching Cities --}}
{{-- <script>
    document.getElementById('province').addEventListener('change', function() {
        let selectedProvince = this.value;
        fetchCities(selectedProvince);
    });

    function fetchCities(selectedProvince) {
        $.ajax({
            type: 'POST',
            // url: 'https://countriesnow.space/api/v0.1/countries/state/cities',
            url: "{{ env('COUNTRY_API').'/state/cities' }}",
            data: {
                country: 'Philippines',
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
                cityDropdown.innerHTML = '<option disabled selected>Select City</option>';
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
</script> --}}
