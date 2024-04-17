<script>
    document.addEventListener('DOMContentLoaded', function() {
        // fetchCities();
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
                console.log(res)
                const province_dropdown = document.getElementById('province');
                province_dropdown.innerHTML = '<option disabled selected>Select Province</option>';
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
    });

    // function fetchProvinces() {
    //     $.ajax({
    //         type: 'POST',
    //         // url: 'https://countriesnow.space/api/v0.1/countries/state/cities',
    //         url: "{{ env('COUNTRY_API').'/state' }}",
    //         data: {
    //             country: 'Philippines'
    //         },
    //         dataType: 'json',
    //         success: function(response) {
    //             const res = response.data
    //             console.log(res)
    //             const province_dropdown = document.getElementById('province');
    //             province_dropdown.innerHTML = '<option disabled selected>Select Province</option>';
    //             res.forEach(province => {
    //                 let option = document.createElement('option');
    //                 option.value = province;
    //                 option.textContent = province;
    //                 province_dropdown.appendChild(option);
    //             });


    //         },


    //         error: function(error) {
    //             console.error('Error fetching cities:', error);
    //         }
    //     });
    // }
</script>