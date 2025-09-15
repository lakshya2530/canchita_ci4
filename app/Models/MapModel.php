<?php

namespace App\Models;

use CodeIgniter\Model;

class MapModel extends Model
{
    /**
     * Get client IP address
     */
    public function getClientIp(): string
    {
        $ipaddress = '';

        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED'])) {
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        } elseif (!empty($_SERVER['HTTP_FORWARDED_FOR'])) {
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        } elseif (!empty($_SERVER['HTTP_FORWARDED'])) {
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        } else {
            $ipaddress = 'UNKNOWN';
        }

        return $ipaddress;
    }

    /**
     * Get client country code using freegeoip (deprecated).
     * Replace with ipinfo/ipapi if needed.
     */
    public function getClientLocation(): string
    {
        $PublicIP = $this->getClientIp();
        $ch = curl_init("https://freegeoip.app/json/$PublicIP");
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $head = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode == 200 && !empty($head)) {
            $result1 = json_decode($head, true);
            return $result1['country_code'] ?? '';
        }

        return '';
    }

    /**
     * Get location info (city, region, country...) from IP
     */
    public function ip2loc(): array
    {
        $PublicIP = $this->getClientIp();
        $locations_array = [];

        // Demo override for localhost/dev
        if ($_SERVER['HTTP_HOST'] === 'canchita.obtech.inet') {
            $PublicIP = '103.88.54.250';
        }

        $typeofNumberIP = strlen(inet_pton($PublicIP));

        $geopluginURL = "https://ipinfo.io/{$PublicIP}/json";
        $locations = @file_get_contents($geopluginURL);

        if ($locations) {
            $result = json_decode($locations, true);
            $locations_array = [
                'geoplugin_request'     => $PublicIP,
                'geoplugin_city'        => $result['city'] ?? '',
                'geoplugin_region'      => $result['region'] ?? '',
                'geoplugin_countryCode' => $result['country'] ?? '',
                'geoplugin_countryName' => $result['country'] ?? '',
                'geoplugin_latitude'    => '',
                'geoplugin_longitude'   => '',
                'geoplugin_regionCode'  => $result['region'] ?? '',
                'geoplugin_regionName'  => '',
                'geoplugin_currencyCode'=> '',
                'geoplugin_continentCode'=> $result['country'] ?? '',
                'geoplugin_areaCode'    => $result['postal'] ?? '',
                'geoplugin_timezone'    => $result['timezone'] ?? '',
            ];
        }

        return $locations_array;
    }

    /**
     * Get latitude/longitude from address using Google Maps API
     */
    public function loc2latlng(string $address): ?object
    {
        $key = 'YOUR_GOOGLE_API_KEY';
        $url = "https://maps.googleapis.com/maps/api/geocode/json?address=" . urlencode($address) . "&key={$key}";

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($result);

        return $result->results[0]->geometry->location ?? null;
    }

    /**
     * Save current lat/lng in session
     */
    public function loc2CurLatLng(string $address): bool
    {
        $location = $this->loc2latlng($address);
        if ($location) {
            session()->set('curLatLng', $location->lat . ', ' . $location->lng);
            session()->set('curAddress', $address);
            return true;
        }
        return false;
    }

    /**
     * Find distance between two points in miles
     */
    public function getDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2))
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;
        return $miles;
    }
}
