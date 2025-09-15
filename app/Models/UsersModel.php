<?php

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\Files\File;

class UsersModel extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'u_id';
    protected $allowedFields = [
        'name', 'dob', 'gender', 'country', 'state', 'city', 'image', 'lat', 'lon', 
        'uri', 'u_pass', 'u_basePass', 'u_email', 'u_uname', 'desc', 'facebook_id', 
        'google_id', 'apple_id', 'u_address', 'is_deleted','u_lang','device_token','device_type',
    ];

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Send email
     */
 public function sendMail(string $to_email, string $subject, string $message): bool
{
    log_message('debug', 'sendMail() called');
    log_message('debug', "Recipient: {$to_email}, Subject: {$subject}");

    // Basic validation
    if (empty($to_email) || !is_string($to_email) || empty($subject) || !is_string($subject)) {
        log_message('error', 'Validation failed - empty or invalid parameters');
        return false;
    }

    // Get email service
    $email = \Config\Services::email();
    log_message('debug', 'Email service initialized');

    // Get sender details
    $fromEmail = env('sendgrid.from') ?: env('email.SMTPUser') ?: 'no-reply@example.com';
    $fromName = env('app.siteName') ?: 'Canchita';
    log_message('debug', "From: {$fromEmail} <{$fromName}>");

    try {
        // Configure email
        $email->setFrom($fromEmail, $fromName);
        $email->setTo($to_email);
        $email->setSubject($subject);
        $email->setMessage($message);
        log_message('debug', 'Email headers and content set');

        // Attempt SMTP send
        log_message('debug', 'Attempting SMTP send');
        if ($email->send(false)) {  // false prevents auto-clear
            log_message('debug', 'Email sent successfully via SMTP');
            return true;
        }

        // SMTP failed - log detailed error
        $debugOutput = $email->printDebugger(['headers', 'body']);
        log_message('error', 'SMTP Send failed. Debug output: ' . $debugOutput);

        // Try SendGrid fallback
        $sendgridKey = env('sendgrid.api_key');
        if (empty($sendgridKey)) {
            log_message('error', 'SendGrid fallback attempted but no API key configured');
            return false;
        }

        log_message('debug', 'Attempting SendGrid fallback');
        $payload = [
            "personalizations" => [
                [
                    "to" => [["email" => $to_email]]
                ]
            ],
            "from" => ["email" => $fromEmail],
            "subject" => $subject,
            "content" => [
                ["type" => "text/html", "value" => $message]
            ]
        ];

        $ch = curl_init('https://api.sendgrid.com/v3/mail/send');
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $sendgridKey,
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_VERBOSE => true
        ]);

        log_message('debug', 'Executing SendGrid API request');
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        $curlInfo = curl_getinfo($ch);
        curl_close($ch);

        log_message('debug', "SendGrid response - HTTP code: {$httpCode}");
        log_message('debug', "SendGrid response body: " . print_r($result, true));
        log_message('debug', "CURL info: " . print_r($curlInfo, true));

        if ($httpCode >= 200 && $httpCode < 300) {
            log_message('debug', 'Email sent successfully via SendGrid');
            return true;
        }

        log_message('error', 'SendGrid fallback failed. HTTP code: ' . $httpCode);
        log_message('error', 'SendGrid error: ' . $curlErr);
        return false;

    } catch (\Exception $e) {
        log_message('error', 'Exception in sendMail: ' . $e->getMessage());
        log_message('error', 'Stack trace: ' . $e->getTraceAsString());
        return false;
    }
}
    /**
     * Get user profile
     */
    public function myProfile($uid = null)
    {
        if (!$uid) {
            $uid = session()->get('u_id');
        }
        return $this->where('u_id', $uid)->first();
    }

    /**
     * Update user profile
     */
    public function updateProfile($postData, $files)
    {
        $uid = session()->get('u_id');
        $upic = session()->get('image');
        
        $city = $postData['city'] ?? '';
        $latlon = $this->db->table('cities')->where('name', $city)->get()->getRow();
        $lat = $latlon->lat ?? 0;
        $lon = $latlon->lng ?? 0;
        
        $image = $files['uimage']['name'] ?? '';
        if ($image == '') {
            $image = $upic;
        } else {
            $image = $uid . time() . $files['uimage']['name'];
            $this->do_upload($files, $image, $upic);
            
            $user240 = WRITEPATH . '../public/assets/users_pic/240x190/' . $upic;
            $user80 = WRITEPATH . '../public/assets/users_pic/80x80/' . $upic;
            $user30 = WRITEPATH . '../public/assets/users_pic/30x30/' . $upic;
            
            if (file_exists($user240)) unlink($user240);
            if (file_exists($user80)) unlink($user80);
            if (file_exists($user30)) unlink($user30);
            
            $this->do_upload($files, $image, $upic);
            
            $imageService = \Config\Services::image();
            
            // Resize to 240x190
            $imageService->withFile(WRITEPATH . '../public/assets/users_pic/' . $image)
                ->fit(240, 190, 'center')
                ->save(WRITEPATH . '../public/assets/users_pic/240x190/' . $image);
            
            // Resize to 80x80
            $imageService->withFile(WRITEPATH . '../public/assets/users_pic/' . $image)
                ->fit(80, 80, 'center')
                ->save(WRITEPATH . '../public/assets/users_pic/80x80/' . $image);
                
            // Resize to 30x30
            $imageService->withFile(WRITEPATH . '../public/assets/users_pic/' . $image)
                ->fit(30, 30, 'center')
                ->save(WRITEPATH . '../public/assets/users_pic/30x30/' . $image);
        }
        
        $data = [
            'name' => $postData['name'],
            'dob' => $postData['dob'],
            'gender' => $postData['gender'],
            'country' => $postData['country'],
            'state' => $postData['state'],
            'city' => $city,
            'image' => $image,
            'lat' => $lat,
            'lon' => $lon
        ];
        
        // Generate URI slug
        $config = [
            'table' => 'user',
            'id' => 'u_id',
            'field' => 'uri',
            'title' => 'name',
            'replacement' => 'dash'
        ];
        
        $slug = \Config\Services::slug($config);
        $data['uri'] = $slug->create_uri($data, $uid);
        
        // Update user data
        $this->where('u_id', $uid)->set($data)->update();
        
        // Update player data if exists
        $playerData = ['pname' => $postData['name']];
        $this->db->table('lac_players')->where('uid', $uid)->update($playerData);
        
        // Update session
        session()->set('image', $image);
        if (isset($postData['language']) && $postData['language']) {
            session()->set('lang', $postData['language']);
        }
    }

    /**
     * Get player ID
     */
    public function get_player_id($uid)
    {
        $result = $this->db->table('lac_players')
            ->select('playerId')
            ->where('uid', $uid)
            ->get()
            ->getRowArray();
            
        return $result['playerId'] ?? null;
    }

    /**
     * Handle file upload
     */
    public function do_upload($files, $image, $oldpic)
    {
        if ($files['uimage']['error'] === 0) {
            $file = new File($files['uimage']['tmp_name']);
            $newName = $image;
            $file->move(WRITEPATH . '../public/assets/users_pic/', $newName);
            
            if ($oldpic && file_exists(WRITEPATH . '../public/assets/users_pic/' . $oldpic)) {
                unlink(WRITEPATH . '../public/assets/users_pic/' . $oldpic);
            }
            
            return $newName;
        }
        return false;
    }

    /**
     * Get states by country
     */
    public function changeStates($cid)
    {
        $states = $this->db->table('states')
            ->orderBy('stateName', 'asc')
            ->where('countryId', trim(strtolower($cid)))
            ->get()
            ->getResult();
            
        $options = '';
        foreach ($states as $st) {
            $options .= "<option value='{$st->stateId}'>{$st->stateName}</option>";
        }
        
        return $options;
    }

    /**
     * Get cities by state
     */
    public function changeCities($sid)
    {
        $cities = $this->db->table('cities')
            ->orderBy('cityName', 'asc')
            ->where('stateId', $sid)
            ->get()
            ->getResult();
            
        $options = '';
        foreach ($cities as $ct) {
            $options .= "<option value='{$ct->cityId}'>{$ct->cityName}</option>";
        }
        
        return $options;
    }

    /**
     * Change password
     */
    public function changePassword($currentPass, $newPass)
    {
        $uid = session()->get('u_id');
        $user = $this->where(['u_id' => $uid, 'u_pass' => md5($currentPass)])->first();
        
        if ($user) {
            $this->where('u_id', $uid)
                ->set(['u_pass' => md5($newPass), 'u_basePass' => $newPass])
                ->update();
                
            // Send email notification
            $email = $user['u_email'];
            $name = $user['name'] ?? $user['u_uname'];
            
            $subject = 'Canchita Password Reset Notification';
            $message = view('site/reset_pass_success_tpl', ['udata' => ['name' => $name]]);
            
            $this->sendMail($email, $subject, $message);
            
            session()->setFlashdata('success_message', lang('App.change_password_succesfully'));
            return true;
        }
        
        return false;
    }

    /**
     * Get user by ID
     */
    public function select_user($uid)
    {
        return $this->where('u_id', $uid)->first();
    }

    /**
     * Get user posts
     */
    public function selectPosts($user_id)
    {
        return $this->db->table('lac_post')
            ->where('user_id', $user_id)
            ->get()
            ->getResult();
    }

    /**
     * Get all user posts including shared posts
     */
    public function userPosts($user_id)
    {
        // Get original posts
        $lacPost = $this->db->table('lac_post P')
            ->select('*, P.post_time as san, P.post_type as postType, P.user_id as san_user, P.t_type as type')
            ->where('P.post_status', '1')
            ->whereIn('P.user_id', $user_id)
            ->orderBy('P.post_time', 'desc')
            ->get()
            ->getResult();
            
        // Get shared posts
        $sharePost = $this->db->table('lac_post_share S')
            ->select('*, S.share_tym as san, S.share_type as postType, S.user_id as san_user, S.con_type as type')
            ->join('lac_post P', 'P.post_id=S.post_id')
            ->where('P.post_status', '1')
            ->whereIn('S.user_id', $user_id)
            ->orderBy('P.post_time', 'desc')
            ->get()
            ->getResult();
            
        // Merge and sort posts
        $totalPost = array_merge($lacPost, $sharePost);
        usort($totalPost, function($a, $b) {
            return strtotime($b->san) - strtotime($a->san);
        });
        
        return $totalPost;
    }

    /**
     * Search function
     */
    public function search_tlp1($keyword)
    {
        $key = strtoupper($keyword);
        
        if (($key == 'LEAGUE' || $key == 'LEAGUES') || ($key == 'TEAM' || $key == 'TEAMS') || 
            ($key == 'ORGANIZATION' || $key == 'ORGANIZATIONS') || ($key == 'PLAYER' || $key == 'PLAYERS')) {
            
            if ($key == 'LEAGUE' || $key == 'LEAGUES') {
                return $this->db->query("
                    SELECT L.lid as id, L.league_name as name, L.league_image as image, 
                    L.league_create_time as create_time, L.countryId as address, L.lat as lat, 
                    L.lon as lng, L.cityId as city, M.leagueRules as description, 'league' as type 
                    FROM lac_league as L
                    INNER JOIN lac_leagueStep as M ON L.lid=M.leagueId
                ")->getResult();
            } elseif ($key == 'TEAM' || $key == 'TEAMS') {
                return $this->db->query("
                    SELECT T.t_id as id, T.t_name as name, T.t_image as image, 
                    T.t_insertedTime as create_time, T.t_country as address, T.lat as lat, 
                    T.lon as lng, T.t_city as city, T.t_desc as description, 'team' as type 
                    FROM lac_team as T
                ")->getResult();
            } elseif ($key == 'ORGANIZATION' || $key == 'ORGANIZATIONS') {
                return $this->db->query("
                    SELECT O.oid as id, O.name as name, O.image as image, 
                    O.create_time as create_time, O.country as address, O.lat as lat, 
                    O.lon as lng, O.cityName as city, O.desc as description, 'organization' as type 
                    FROM lac_organization as O
                ")->getResult();
            } else {
                return $this->db->query("
                    SELECT P.playerId as id, P.pname as name, U.image as image, 
                    P.created as create_time, Cn.countryName as address, C.latitude as lat, 
                    C.longitude as lng, C.cityName as city, U.desc as description, 'player' as type 
                    FROM lac_players as P 
                    INNER JOIN user as U ON P.uId = U.u_Id
                    INNER JOIN countries as Cn ON Cn.countryId = U.country	
                    INNER JOIN cities as C ON C.cityId = U.city
                    INNER JOIN states as S ON C.stateId = S.stateId
                ")->getResult();
            }
        } else {
            return $this->db->query("
                SELECT L.lid as id, L.league_name as name, L.league_image as image, 
                L.league_create_time as create_time, L.countryId as address, L.lat as lat, 
                L.lon as lng, L.cityId as city, M.leagueRules as description, 'league' as type 
                FROM lac_league as L
                INNER JOIN lac_leagueStep as M ON L.lid=M.leagueId
                WHERE L.league_name LIKE '%$keyword%' OR L.countryId LIKE '$keyword' OR L.cityId LIKE '$keyword'
                
                UNION 
                
                SELECT T.t_id as id, T.t_name as name, T.t_image as image, 
                T.t_insertedTime as create_time, T.t_country as address, T.lat as lat, 
                T.lon as lng, T.t_city as city, T.t_desc as description, 'team' as type 
                FROM lac_team as T
                WHERE T.t_name LIKE '%$keyword%' OR T.t_country LIKE '$keyword' OR T.t_city LIKE '$keyword'
                
                UNION
                
                SELECT O.oid as id, O.name as name, O.image as image, 
                O.create_time as create_time, O.country as address, O.lat as lat, 
                O.lon as lng, O.cityName as city, O.desc as description, 'organization' as type 
                FROM lac_organization as O 
                WHERE O.name LIKE '%$keyword%' OR O.country LIKE '$keyword' OR O.cityName LIKE '$keyword'
                
                UNION
                
                SELECT P.playerId as id, P.pname as name, U.image as image, 
                P.created as create_time, Cn.countryName as address, C.latitude as lat, 
                C.longitude as lng, C.cityName as city, U.desc as description, 'player' as type 
                FROM lac_players as P 
                INNER JOIN user as U ON P.uId = U.u_Id
                INNER JOIN countries as Cn ON Cn.countryId = U.country
                INNER JOIN cities as C ON C.cityId = U.city 
                INNER JOIN states as S ON C.stateId = S.stateId
                WHERE P.pname LIKE '%$keyword%' OR Cn.countryName LIKE '$keyword' OR C.cityName LIKE '$keyword'
            ")->getResult();
        }
    }

    /**
     * Search leagues
     */
    public function search_user_league($searchVal)
    {
        $key = strtoupper($searchVal);
        if ($key == 'LEAGUE' || $key == 'LEAGUES') {
            return $this->db->query("
                SELECT L.lid as id, L.league_name as name, L.league_image as image, 
                L.league_create_time as create_time, L.countryId as address, L.lat as lat, 
                L.lon as lng, L.cityId as city, M.leagueRules as description, 'league' as type 
                FROM lac_league as L
                INNER JOIN lac_leagueStep as M ON L.lid=M.leagueId
            ")->getResult();
        } else {
            return $this->db->query("
                SELECT L.lid as id, L.league_name as name, L.league_image as image, 
                L.league_create_time as create_time, L.countryId as address, L.lat as lat, 
                L.lon as lng, L.cityId as city, M.leagueRules as description, 'league' as type 
                FROM lac_league as L
                INNER JOIN lac_leagueStep as M ON L.lid=M.leagueId
                WHERE L.league_name LIKE '%$searchVal%' OR L.countryId LIKE '$searchVal' OR L.cityId LIKE '$searchVal'
            ")->getResult();
        }
    }

    /**
     * Search teams
     */
    public function search_user_team($searchVal)
    {
        $key = strtoupper($searchVal);
        if ($key == 'TEAM' || $key == 'TEAMS') {
            return $this->db->query("
                SELECT T.t_id as id, T.t_name as name, T.t_image as image, 
                T.t_insertedTime as create_time, T.t_country as address, T.lat as lat, 
                T.lon as lng, T.t_city as city, T.t_desc as description, 'team' as type 
                FROM lac_team as T
            ")->getResult();
        } else {
            return $this->db->query("
                SELECT T.t_id as id, T.t_name as name, T.t_image as image, 
                T.t_insertedTime as create_time, T.t_country as address, T.lat as lat, 
                T.lon as lng, T.t_city as city, T.t_desc as description, 'team' as type 
                FROM lac_team as T
                WHERE T.t_name LIKE '%$searchVal%' OR T.t_country LIKE '$searchVal' OR T.t_city LIKE '$searchVal'
            ")->getResult();
        }
    }

    /**
     * Search players
     */
    public function search_user_player($searchVal)
    {
        $key = strtoupper($searchVal);
        if ($key == 'PLAYER' || $key == 'PLAYERS') {
            return $this->db->query("
                SELECT P.playerId as id, P.pname as name, U.image as image, 
                P.created as create_time, Cn.countryName as address, C.latitude as lat, 
                C.longitude as lng, C.cityName as city, U.desc as description, 'player' as type 
                FROM lac_players as P 
                INNER JOIN user as U ON P.uId = U.u_Id
                INNER JOIN countries as Cn ON Cn.countryId = U.country
                INNER JOIN cities as C ON C.cityId = U.city
                INNER JOIN states as S ON C.stateId = S.stateId
            ")->getResult();
        } else {
            return $this->db->query("
                SELECT P.playerId as id, P.pname as name, U.image as image, 
                P.created as create_time, Cn.countryName as address, C.latitude as lat, 
                C.longitude as lng, C.cityName as city, U.desc as description, 'player' as type 
                FROM lac_players as P 
                INNER JOIN user as U ON P.uId = U.u_Id
                INNER JOIN countries as Cn ON Cn.countryId = U.country
                INNER JOIN cities as C ON C.cityId = U.city	
                INNER JOIN states as S ON C.stateId = S.stateId
                WHERE P.pname LIKE '%$searchVal%' OR Cn.countryName LIKE '$searchVal' OR C.cityName LIKE '$searchVal'
            ")->getResult();
        }
    }

    /**
     * Update user info
     */
    public function updateUserInfo($uid, $data)
    {
        return $this->where('u_id', $uid)->set($data)->update();
    }

    /**
     * Get user ID by URI
     */
    public function get_user_id($uri)
    {
        $result = $this->select('u_id')
            ->where('uri', $uri)
            ->first();
            
        return $result['u_id'] ?? null;
    }

    /**
     * Check user (legacy)
     */
    public function checkUser($data = [])
    {
        $userID = [];
        $prevQuery = $this->where('facebook_id', $data['facebook_id'])->first();
        
        if ($prevQuery) {
            $this->where('u_id', $prevQuery['u_id'])->set($data)->update();
            $userID['u_id'] = $prevQuery['u_id'];
            $userID['type'] = 'LOGIN';
        } else {
            $userID['type'] = 'REGISTER';
        }
        
        return $userID ?: [];
    }

    /**
     * Check Facebook user
     */
    public function checkFacebookUser($data = [])
    {
        $userID = [];
        
        $this->groupStart()
            ->where('facebook_id', $data['facebook_id']);
            
        if (!empty($data['u_email'])) {
            $this->orWhere('u_email', $data['u_email']);
        }
        
        $this->groupEnd()
            ->where('is_deleted', 0);
            
        $prevQuery = $this->first();
        
        if ($prevQuery) {
            $filteredData = array_filter($data, function($value) {
                return !empty($value);
            });
            
            if (!empty($filteredData)) {
                $this->where('u_id', $prevQuery['u_id'])->set($filteredData)->update();
            }
            
            $userID['u_id'] = $prevQuery['u_id'];
            $userID['type'] = 'LOGIN';
        } else {
            $userID['u_id'] = $this->insert($data);
            $userID['type'] = 'REGISTER';
        }
        
        return $userID ?: [];
    }

    /**
     * Check Google user (App)
     */
    public function checkGoogleUserApp($data = [])
    {
        $userID = [];
        
        $this->groupStart()
            ->where('google_id', $data['google_id']);
            
        if (!empty($data['u_email'])) {
            $this->orWhere('u_email', $data['u_email']);
        }
        
        $this->groupEnd()
            ->where('is_deleted', 0);
            
        $prevQuery = $this->first();
        
        if ($prevQuery) {
            $filteredData = array_filter($data, function($value) {
                return !empty($value);
            });
            
            if (!empty($filteredData)) {
                $this->where('u_id', $prevQuery['u_id'])->set($filteredData)->update();
            }
            
            $userID['u_id'] = $prevQuery['u_id'];
            $userID['type'] = 'LOGIN';
        } else {
            $userID['u_id'] = $this->insert($data);
            $userID['type'] = 'REGISTER';
        }
        
        return $userID ?: [];
    }

    /**
     * Check Google user
     */
    public function checkGoogleUser($data = [])
    {
        $userID = [];
        $prevQuery = $this->where('google_id', $data['google_id'])
            ->where('is_deleted', 0)
            ->first();
            
        if ($prevQuery) {
            $this->where('u_id', $prevQuery['u_id'])->set($data)->update();
            $userID['u_id'] = $prevQuery['u_id'];
            $userID['type'] = 'LOGIN';
        } else {
            $userID['type'] = 'REGISTER';
        }
        
        return $userID ?: [];
    }

    /**
     * Check Apple user (App)
     */
    public function checkAppleUserApp($data = [])
    {
        $userID = [];
        
        $this->groupStart()
            ->where('apple_id', $data['apple_id']);
            
        if (!empty($data['u_email'])) {
            $this->orWhere('u_email', $data['u_email']);
        }
        
        $this->groupEnd()
            ->where('is_deleted', 0);
            
        $prevQuery = $this->first();
        
        if ($prevQuery) {
            $filteredData = array_filter($data, function($value) {
                return !empty($value);
            });
            
            if (!empty($filteredData)) {
                $this->where('u_id', $prevQuery['u_id'])->set($filteredData)->update();
            }
            
            $userID['u_id'] = $prevQuery['u_id'];
            $userID['type'] = 'LOGIN';
        } else {
            $userID['u_id'] = $this->insert($data);
            $userID['type'] = 'REGISTER';
        }
        
        return $userID ?: [];
    }

    /**
     * Check Apple user
     */
    public function checkAppleUser($data = [])
    {
        $userID = [];
        $prevQuery = $this->where('apple_id', $data['apple_id'])->first();
        
        if ($prevQuery) {
            $this->where('u_id', $prevQuery['u_id'])->set($data)->update();
            $userID['u_id'] = $prevQuery['u_id'];
            $userID['type'] = 'LOGIN';
        } else {
            $userID['type'] = 'REGISTER';
        }
        
        return $userID ?: [];
    }

    /**
     * Update profile field
     */
    public function update_profile_field($field_name, $field_value)
    {
        $uid = session()->get('u_id');
        
        if ($field_name == 'dob') {
            $currentdate = date('d-m-Y');
            if (strtotime($field_value) > strtotime($currentdate)) {
                return 'date_error';
            }
        }
        
        return $this->where('u_id', $uid)->set([$field_name => $field_value])->update();
    }

    /**
     * Update user location
     */
    public function updateUsersLocation($countryId, $stateId, $cityId, $address, $latitude, $longitude)
    {
        $uid = session()->get('u_id');
        $data = [
            'country' => $countryId,
            'state' => $stateId,
            'city' => $cityId,
            'u_address' => $address,
            'lat' => $latitude,
            'lon' => $longitude
        ];
        
        return $this->where('u_id', $uid)->set($data)->update();
    }
}