<script type="text/javascript">
function initAutocompleteMain() {
    var country_code = 'in';





    if (document.getElementById('gelocation_address_main') != "undefined") {
        autocomplete = new google.maps.places.Autocomplete(document.getElementById('gelocation_address_main'), {
            types: ['geocode']
        });
        autocomplete.addListener('place_changed', fillInAddressMain);

    }


    if (document.getElementById('main_address') != "undefined") {
        autocompleteInvite = new google.maps.places.Autocomplete(document.getElementById('main_address'), {
            types: ['geocode']
        });
        autocompleteInvite.addListener('place_changed', fillInAddressMainInSearch);
    }


    if (document.getElementById('gelocation_address') != "undefined") {
        autocompleteInvitePlace = new google.maps.places.Autocomplete(document.getElementById('gelocation_address'), {
            types: ['geocode']
        });
        autocompleteInvitePlace.addListener('place_changed', initialize);
    }

    if (document.getElementById('gelocation_address_signup') != "undefined") {
        autocompleteUsersignupAddress = new google.maps.places.Autocomplete(document.getElementById(
            'gelocation_address_signup'), {
            types: ['geocode']
        });
        autocompleteUsersignupAddress.addListener('place_changed', fillUsersignupAddress);

    }


}


function fillUsersignupAddress() {

    var place = autocompleteUsersignupAddress.getPlace();
    var lat = place.geometry.location.lat();
    var lng = place.geometry.location.lng();
    var lat_lng = lat + "_" + lng;
    if (lat) {
        $("#center_lat_lon").val(lat_lng);
    }
 
    var location = place.address_components;
    var state, city, address, full_address;
    if (location.length > 1) {

        var formatted_location = place.formatted_address;
        var loc_array = formatted_location.split(", ");
        var loc_length = loc_array.length;
        var country = loc_array[loc_length - 1];
        full_address = country;
        if (loc_length > 1) {
            state = loc_array[loc_length - 2];
            address = state + ", " + country;
            full_address = "," + state + "," + country;
        }
        if (loc_length > 2) {
            city = loc_array[loc_length - 3];
            address = city + ", " + country;
            full_address = city + "," + state + "," + country;;
        }
    } else {
        address = location[0].long_name;
        var formatted_location = address;
        full_address = address;
    }
    //s_location(lat_lng);

    $('#addressSignup').val(address);
    $('#country').val(country);
    $('#state').val(state);
    $('#city').val(city);
    $('#latitude').val(lat);
    $('#longitude').val(lng);

    if (!address) {
        $("#add_view").text(full_address);
        $("#add_view_link").text(full_address);
    } else {
        $("#add_view").text(address);
        $("#add_view_link").text(address);
    }

    $("#add_view").text(address);
    $("#add_view_link").text(address);
    $("#form_add_detail").hide();
    $("#view_add_detail").show();
    var search_type = $("#search_type").val();
    
}




function initialize() {
    //var input = document.getElementById('gelocation_address');
    //new google.maps.places.Autocomplete(input);

    var place = autocompleteInvitePlace.getPlace();
    var lat = place.geometry.location.lat();
    var lng = place.geometry.location.lng();
    var lat_lng = lat + "_" + lng;
    if (lat) {
        $("#center_lat_lon").val(lat_lng);
    }

    var location = place.address_components;
    var state, city, address, full_address;
    if (location.length > 1) {

        var formatted_location = place.formatted_address;
        var loc_array = formatted_location.split(", ");
        var loc_length = loc_array.length;
        var country = loc_array[loc_length - 1];
        full_address = country;
        if (loc_length > 1) {
            state = loc_array[loc_length - 2];
            address = state + ", " + country;
            full_address = "," + state + "," + country;
        }
        if (loc_length > 2) {
            city = loc_array[loc_length - 3];
            address = city + ", " + country;
            full_address = city + "," + state + "," + country;;
        }
    } else {
        address = location[0].long_name;
        var formatted_location = address;
        full_address = address;
    }
    //s_location(lat_lng);

    $('#address_gaje').val(address);
    $('#leagueCountry').val(country);
    $('#leagueState').val(state);
    $('#leagueCity').val(city);
    $('#latitude').val(lat);
    $('#longitude').val(lng);
    if (!address) {
        $("#add_view").text(full_address);
        $("#add_view_link").text(full_address);
    } else {
        $("#add_view").text(address);
        $("#add_view_link").text(address);
    }

    $("#add_view").text(address);
    $("#add_view_link").text(address);
    $("#form_add_detail").hide();
    $("#view_add_detail").show();
    var search_type = $("#search_type").val();
    //$("#gelocation_address_main").val('');
    //get_location_address(address);
    //get_location_full_address(full_address);
    if (search_type == 'league') {
        updateLeagueStepAddress();
    } else {
        updateTeamStepAddress();
    }
}





function fillInAddressMainsetting() {
    // Get the place details from the autocomplete object.
    var place = autocomplete.getPlace();
    var lat = place.geometry.location.lat();
    var lng = place.geometry.location.lng();
    var lat_lng = lat + "_" + lng;
    if (lat) {
        $("#center_lat_lon").val(lat_lng);
    }

    var location = place.address_components;
    var state, city, address, full_address;
    if (location.length > 1) {

        var formatted_location = place.formatted_address;
        var loc_array = formatted_location.split(", ");
        var loc_length = loc_array.length;
        var country = loc_array[loc_length - 1];
        full_address = ",," + country;
        if (loc_length > 1) {
            state = loc_array[loc_length - 2];
            address = state + ", " + country;
            full_address = "," + state + "," + country;
        }
        if (loc_length > 2) {
            city = loc_array[loc_length - 3];
            address = city + ", " + country;
            full_address = city + "," + state + "," + country;;
        }
    } else {
        address = location[0].long_name;
        var formatted_location = address;
        full_address = ",," + address;
    }
    s_location(lat_lng);
    $("#curAddress").text(address);
    $("#simple-location").hide();
    $("#gelocation_address_main").val('');
    //get_location_address(address);
    //get_location_full_address(full_address);
}







function fillInAddressMain() {
    // Get the place details from the autocomplete object.
    var place = autocomplete.getPlace();
    var lat = place.geometry.location.lat();
    var lng = place.geometry.location.lng();
    var lat_lng = lat + "_" + lng;
    if (lat) {
        $("#center_lat_lon").val(lat_lng);
    }

    var location = place.address_components;
    var state, city, address, full_address;
    if (location.length > 1) {

        var formatted_location = place.formatted_address;
        var loc_array = formatted_location.split(", ");
        var loc_length = loc_array.length;
        var country = loc_array[loc_length - 1];
        full_address = ",," + country;
        if (loc_length > 1) {
            state = loc_array[loc_length - 2];
            address = state + ", " + country;
            full_address = "," + state + "," + country;
        }
        if (loc_length > 2) {
            city = loc_array[loc_length - 3];
            address = city + ", " + country;
            full_address = city + "," + state + "," + country;;
        }
    } else {
        address = location[0].long_name;
        var formatted_location = address;
        full_address = ",," + address;
    }
    s_location(lat_lng);
    $("#curAddress").text(address);
    $("#simple-location").hide();
    $("#gelocation_address_main").val('');
    //get_location_address(address);
    //get_location_full_address(full_address);
}



function fillInAddressMainInSearch() {
    // Get the place details from the autocompleteInvite object.
    var place = autocompleteInvite.getPlace();
    var lat = place.geometry.location.lat();
    var lng = place.geometry.location.lng();
    var lat_lng = lat + "_" + lng;
    if (lat) {
        $("#center_lat_lon").val(lat_lng);
    }

    var location = place.address_components;
    var state, city, address, full_address;
    if (location.length > 1) {

        var formatted_location = place.formatted_address;
        var loc_array = formatted_location.split(", ");
        var loc_length = loc_array.length;
        var country = loc_array[loc_length - 1];
        full_address = ",," + country;
        if (loc_length > 1) {
            state = loc_array[loc_length - 2];
            address = state + ", " + country;
            full_address = "," + state + "," + country;
        }
        if (loc_length > 2) {
            city = loc_array[loc_length - 3];
            address = city + ", " + country;
            full_address = city + "," + state + "," + country;;
        }
    } else {
        address = location[0].long_name;
        var formatted_location = address;
        full_address = ",," + address;
    }
    //*get_team(lat_lng);
    $("#longitude_city").val(lng);
    $("#latitude_city").val(lat);
    $("#cityresults").text(address);
    $("#city_dropdown").hide();
    $("#main_address").val('');
    var key = $('#join_league_search').val();
    var keyword = $('#search_reg_user_input').val();
    if (key) {
        search_team(key);
    } else if (keyword) {
        get_reg_user(keyword);
    }
    //get_location_address(address);
    //get_location_full_address(full_address);
}


var options = {
    enableHighAccuracy: true,
    timeout: 5000,
    maximumAge: 0
};

function success(pos) {
    var crd = pos.coords;
    // console.log(pos);
    $("#center_lat_lon").val(crd.latitude + '_' + crd.longitude);
    //$('#latitude').val(crd.latitude);
    //$('#longitude').val(crd.longitude);

    $.ajax({
        url: "<?php echo base_url('site/getCurrentLocation/'); ?>" + crd.latitude + '/' + crd.longitude,
        type: "GET",
        cache: false,
        contentType: false,
        processData: false,
        dataType: 'json',
        async: false,
        success: function(data) {

            const componentFormOrder = {
                country: "long_name",
                locality: "short_name",
                postal_code: "short_name",
                administrative_area_level_1: "long_name",
            };

            var places = data.results;
            //console.log(places);
            var postalcode, city, state, country;
            for (const component of places) {
                for (const address of component.address_components) {
                    const addressType = address.types[0];

                    if (componentFormOrder[addressType]) {
                        const val = address[componentFormOrder[addressType]];


                        if (addressType == 'postal_code') {
                            postalcode = val;
                            //console.log(val);
                        }
                        if (addressType == 'locality') {
                            city = val;
                            //console.log(val);

                        }
                        if (addressType == 'administrative_area_level_1') {
                            state = val;
                            //console.log(val);
                        }
                        if (addressType == 'country') {
                            country = val;
                            //console.log(val);
                        }
                    }
                }
            }

            const addressData = {
                "postcode": postalcode,
                "city": city,
                "state": state,
                "country": country,
                "lat": crd.latitude,
                "long": crd.longitude,
            };

            getCurrentLocation(addressData);
            //console.log(addressData);  

        }
    });

}

function getCurrentLocation(addressData) {
    $.ajax({
        url: "<?php echo base_url('site/setCurrentLocation/'); ?>",
        type: "POST",
        data: addressData,
        async: false,
        success: function(data) {

        }
    });
}

function error(err) {
    console.warn(`ERROR(${err.code}): ${err.message}`);
}

navigator.geolocation.getCurrentPosition(success, error, options);
</script>
<script
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBiqTjSlEPLcGcun2aV8mPFve06fmYIRFc&libraries=places&callback=initAutocompleteMain"
    defer></script>