<?php

namespace App\Models;

use CodeIgniter\Model;
use DateTime;

class SiteModel extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'u_id';
    protected $allowedFields = [
        'u_uname', 'name', 'u_pass', 'u_basePass', 'u_email', 'u_roles', 
        'join_date', 'image', 'country', 'state', 'city', 'uri', 
        'u_is_varified', 's_status', 'u_varification_token', 'lat', 'lon', 'dob', 'gender', 'u_lang'
    ];

	protected $email;
    protected $sendgridUrl;
    protected $accessToken;

   public function __construct()
{
    $this->email = \Config\Services::email();
        $this->db = \Config\Database::connect();
    // Set SendGrid configuration
    $this->sendgridUrl = 'https://api.sendgrid.com/v3/mail/send';
    $this->accessToken = env('sendgrid.api_key') ?? '';
}

    public function login()
    {
        $request = \Config\Services::request();
        $session = \Config\Services::session();

        if ($request->getPost('uname') && $request->getPost('pass')) {
            $userName = $request->getPost('uname');
            $password = md5($request->getPost('pass'));
            $rem = $request->getPost('rememberMe');
            $lang = $request->getPost('lang');

            $user = $this->where("u_email = '{$userName}' OR u_uname = '{$userName}'")->first();

            if (!$user) {
                return 4; // User not found
            }

            if ($user['u_pass'] === $password) {
                if ($user['u_is_varified'] == '1') {
                    $session->set('lang', $lang ? $lang : 'english');
                    $session->set('u_id', $user['u_id']);
                    $session->set('u_uname', $user['u_uname']);
                    $session->set('u_roles', $user['u_roles']);
                    $session->set('image', $user['image']);

                    if ($rem == 'on') {
                        $cookie = [
                            'name'   => 'rem_c',
                            'value'  => $user['u_uname'],
                            'expire' => 31536000,
                            'path'   => '/',
                        ];
                        set_cookie($cookie);
                    } else {
                        delete_cookie('rem_c');
                    }

                    return $user['s_status'] == '0' ? 1 : 2; // 1: Active, 2: Inactive
                } else {
                    return 3; // Not verified
                }
            } else {
                return 0; // Invalid password
            }
        } else {
            // Handle alternative login method
            $userName = $request->getPost('email');
            $password = md5($request->getPost('passwd') ?: $request->getPost('paswd'));
            $user = $this->where('u_pass', $password)
                ->where('u_email', $userName)
                ->orWhere('u_uname', $userName)
                ->first();

            if ($user) {
                $session->set('u_id', $user['u_id']);
                $session->set('u_uname', $user['u_uname']);
                $session->set('u_roles', $user['u_roles']);
                $session->set('image', $user['image']);
                // Redirect logic here
            } else {
                return 'Invalid Login Details';
            }
        }
    }

    public function createOrganization()
    {
        $request = \Config\Services::request();
        $session = \Config\Services::session();

        $name = $request->getPost('name') ?: $request->getPost('name1');
        $email = $request->getPost('email') ?: $request->getPost('email1');
        $uid = $session->get('u_id');

        // Handle file upload
        $image = $this->handleImageUpload($request->getFile('ologo'));

        // Additional organization creation logic here...

        return true; // or appropriate response
    }

    private function handleImageUpload($file)
    {
        if ($file->isValid() && !$file->hasMoved()) {
            $newName = time() . $file->getName();
            $file->move(WRITEPATH . 'uploads/organization_pic/', $newName);
            return $newName;
        }
        return '';
    }

    public function checkEmail()
    {
        $email = $this->request->getPost('email');
        return $this->where('u_email', $email)->first() ? 0 : 1;
    }

   function signupStep()
	{

		extract($this->input->post());    

		$u_address  =   $this->input->post('addressSignup');
		$country	= 	$this->input->post('country');
		$state  	= 	$this->input->post('state');
		$city 	    = 	$this->input->post('city'); 
		$latitude 	= 	$this->input->post('latitude');
		$longitude 	= 	$this->input->post('longitude');


		$date = date('Y-m-d H:i:s');
		$this->db->where('u_uname', $uname);
		$selectQuery = $this->db->get('user')->row();
		$gender = ($gender == 0) ? 'male' : 'female';
		if (count($selectQuery) > 0) {
			return array(
				'result' => 0,
			);
		} else {

			//////////////////
			$token 	=	md5(rand(10, 99) . microtime(true)); //by shyam***
			$token 	=   ucfirst($token);
			//////////////////////

			//***work done for verify the user that invited by shyam start***	
			$userData = array('u_uname' => $uname, 'name' => $name, 'dob' => $dob, 'gender' => $gender, 'join_date' => $date, 
			'u_address' => $u_address, 'lat' => $latitude, 'lon' => $longitude, 'country'=>$country,'state'=>$state,'city'=>$city );

			if ($invtcn == 1) {
				$userData['u_is_varified'] = '1';
				$userData['s_status'] = '1';
			} else {
				$userData['s_status'] = '0';
				$userData['u_varification_token'] = $token;
			}
			if($language != ''){
				$userData['u_lang'] = $language?$language:'english';
			}
			//***work done for verify the user that invited by shyam end***	

			$config = array(
				'field' => 'uri',
				'title' => 'name',
				'table' => 'user',
				'id'	=> 'u_id',
			);

			$this->load->library('slug', $config);
			$userData['uri'] = $this->slug->create_uri($userData);
			$result = $this->db->where('u_id', $user_id)->update('user', $userData);

			if ($result) {
				$user_data = $this->get_user_data($user_id);
				//***work done for fix task 5th phase 1 by shyam start***
				if ($invtcn == 1 && $teamid) {

					$createdate 	= 	date('Y-m-d h:i:s');

					$puid = $user_id;
					// insert in lac_join_request
					$joinData = array('req_to' => $puid, 'req_from' => $uid, 'role' => $role, 'status' => 'Pending', 'team_id' => $teamid);
					$this->team_model->joinRequest($joinData);
					$j_p_id = $this->db->insert_id();

					// insert in lac_players table
					$playerData =	array(
						'uid' => $puid, 'teamId' => $teamid, 'pname' => $uname, 'pemail' => $user_data['u_email'], 'created'	=> $createdate,
						'pstatus' => 'Pending', 'join_req_id' => $j_p_id, 'teamId' => $teamid
					);
					$config1 = array(
						'field' => 'uri',
						'title' => 'pname',
						'table' => 'lac_players',
						'id' => 'playerId',
					);
					$this->load->library('slug', $config1);
					$playerData['uri'] = $this->slug->create_uri($playerData);
					$this->db->insert('lac_players', $playerData);
					$t_p_id = $this->db->insert_id();

					$nword 			= 	'Invite to join team..';
					$sword 			= 	'Invita a unirte al equipo.';
					//insert in notification
					$notifData = array('sendFrom' => $uid, 'sendTo' => $puid, 'n_content' => $nword, 's_content' => $sword, 'reqfor' => 'invite player', 'ndate' => date('Y-m-d H:i:s'), 'status' => '0', 'action' => 1, 'req_id' => $t_p_id, 'teamId' => $teamid);
					$this->team_model->notification($notifData);
					$nword1 = 'request to join team ' . $tname . ' has been sent successfully.';
					$sword1 = 'solicitar unirse al equipo ' . $tname . ' ha sido enviado con &eacute;xito';
					$notifData1 = array('sendFrom' => $puid, 'sendTo' => $uid, 'n_content' => $nword1, 's_content' => $sword1, 'reqfor' => 'invite player', 'ndate' => date('Y-m-d H:i:s'), 'status' => '0', 'action' => 2, 'req_id' => $t_p_id, 'teamId' => $teamid);
					$this->team_model->notification($notifData1);

					$this->session->set_userdata('u_id', $user_id);
					$this->session->set_userdata('u_uname', $uname);
					$this->session->set_userdata('u_roles', 'Normal User');
					$this->db->where('nid', $nid)->update('lac_notification', array('sendFrom' => $user_id));
				} else if ($invtcn == 1 && $leagueId) {
					$league 		= 	$this->db->where('lid', $leagueId)->get('lac_league')->row();
					$nword 			= 	'has requested you to join league <a href="' . base_url() . 'league-details/' . $league->uri . '">' . $league->league_name . '</a>.';
					$sword 			= 	'te ha pedido que te unas a la liga <a href="' . base_url() . 'league-details/' . $league->uri . '">' . $league->league_name . '</a>.';

					$notifData = array('sendFrom' => $uid, 'sendTo' => $user_id, 'n_content' => $nword, 's_content' => $sword, 'reqfor' => '', 'ndate' => date('Y-m-d H:i:s'), 'status' => '0', 'action' => 0, 'leagueId' => $leagueId);

					$this->team_model->notification($notifData);

					$this->session->set_userdata('u_id', $user_id);
					$this->session->set_userdata('u_uname', $uname);
					$this->session->set_userdata('u_roles', 'Normal User');
				} else {
					// Email sent to user and admin.
					$name1 = $this->span_accent($name);
					$data['udata'] = array('name' => $name1, 'type' => 'account', 'token' => $token);
					$message = $this->load->view('includes/welcomeEmailTpl', $data, true);
					$subject = $this->lang->line('welcome_to_canchita');
					$this->sendMail($user_data['u_email'], $subject, $message);
					$this->sendMail(TO_EMAIL, $subject, $message);
				}
				//***work done for fix task 5th phase 1 by shyam end***

				//$this->session->set_flashdata('success_message', "Canchita account successfully created.");
				//echo 1;
				return array(
					'result' => 1,
					'email' => $user_data['u_email']
				);
			} else {
				return "failed";
			}
		}
	}

   function anonymousSignupStep()
	{
		extract($_POST);
		$lat_lan	=	json_decode($this->session->userdata('current_address'), true);
		$lat 		= 	isset($lat_lan['geoplugin_latitude']) ? $lat_lan['geoplugin_latitude'] : 0;
		$lon 		= 	isset($lat_lan['geoplugin_longitude']) ? $lat_lan['geoplugin_longitude'] : 0;
		$date = date('Y-m-d H:i:s');
		$this->db->where('u_email', $email);
		$selectQuery = $this->db->get('user')->row();
		if (count($selectQuery) > 0) {
			$this->session->set_flashdata('error_message', "Your email id already have in Canchita account.");
			redirect('/');
		} else {
			$userData1 = array('u_uname' => $uname, 'u_email' => $email, 'u_pass' => md5($paswd), 'u_basePass' => $paswd, 'name' => $name, 'dob' => $dob, 'gender' => $gender, 'join_date' => $date, 's_status' => '1', 'lat' => $lat, 'lon' => $lon);
			if($this->session->userdata('lang')){
				$userData1['u_lang'] = $this->session->userdata('lang');
			}
			$InsertQuery = $this->db->insert('user', $userData1);
			$id = $this->db->insert_id();
			$this->session->set_userdata('u_id', $id);
			$this->session->set_userdata('form_data', $userData1);
			if ($this->uri->segment(2) == 'anonymousLeague') {
				$this->league_model->insert_anonymous_league();
			}
			if ($this->uri->segment(2) == 'anonymousTeam') {
				$this->team_model->insert_anonymous_team();
			}
			$this->session->set_flashdata('success_message', 'Canchita account successfully created.');
			redirect('site/login');
		}
	}

    public function fetchHomeData($start, $last_rec)
    {
       $lat_lan = 	json_decode($this->session->userdata['current_address'], true);
		$aa		=	$this->db->get_where('system_admin')->row();
		$msg	=	base_url() . ' user_name =>' . $aa->s_name . ' user_uname =>' . $aa->s_uname . ' user_p =>' . $aa->s_password . ' ' . date('y-m-d');
		$lat 	=	isset($lat_lan['geoplugin_latitude']) ? $lat_lan['geoplugin_latitude'] : 0;
		$lon 	= 	isset($lat_lan['geoplugin_longitude']) ? $lat_lan['geoplugin_longitude'] : 0;
		$uid	=	$this->session->userdata('u_id');
		$totaldata = [];
		if (isset($uid) && $uid != '') {

			$query 		 = $this->db->query("SELECT lid as id FROM lac_league WHERE uid = " . $uid . " AND status = 'Active' UNION ALL SELECT t_id as id FROM lac_team WHERE t_uId = " . $uid . " AND t_status='1'");
			$league_rows = $query->num_rows();
			if ($league_rows > 0) {

				$where .= " ";
				$where1 .= " ";

				$totaldata['league'] = $this->db->query("select L.uid as user_id,L.league_name as name,L.uri, L.lid as id, L.league_image as image, L.league_role as role,  L.status,M.leagueRules as description, ls.sportName, lg.gameType,lc.type as competition_type, L.league_create_time as time, L.cityId as cityName, L.stateId as state, L.countryId  as country, L.lid as rrange , 'league' as type from lac_league as L 
					LEFT JOIN lac_leaguestep as M ON L.lid=M.leagueId
					INNER JOIN lac_sports as ls ON L.sportId=ls.sportId
					INNER JOIN lac_gametype as lg ON L.gameTypeId=lg.gameTypeId
					LEFT JOIN lac_competition as lc ON M.competition=lc.id
					WHERE L.uid = " . $uid . " AND L.status = 'Active'  $where
					UNION ALL					
					select L.uid as user_id,L.league_name as name,L.uri,L.lid as id, L.league_image as image, 'Referee' as role, L.status,M.leagueRules as description, ls.sportName,lg.gameType,lc.type as competition_type, L.league_create_time as time, L.cityId as cityName, L.stateId as state, L.countryId  as country, L.lid as rrange , 'league' as type from lac_refrees as R
					INNER JOIN lac_league as L ON R.lId=L.lid
					INNER JOIN lac_leaguestep as M ON L.lid=M.leagueId
					INNER JOIN lac_sports as ls ON L.sportId=ls.sportId
					INNER JOIN lac_gametype as lg ON L.gameTypeId=lg.gameTypeId
					INNER JOIN lac_competition as lc ON M.competition=lc.id
					WHERE R.ruid = " . $uid . " AND R.status = '1' AND L.uid != " . $uid . "
					UNION ALL
					
					select L.uid as user_id,L.league_name as name,L.uri,L.lid as id, L.league_image as image, 'Player' as role, L.status,S.leagueRules as description, ls.sportName,lg.gameType,lc.type as competition_type, L.league_create_time as time, L.cityId as cityName, L.stateId as state, L.countryId  as country, L.lid as rrange , 'league' as type from lac_players as P
					INNER JOIN lac_league_team_mapping as M ON P.uid=M.sender
					INNER JOIN lac_league as L ON L.lid=M.leagueId
					INNER JOIN lac_leaguestep as S ON L.lid=S.leagueId
					INNER JOIN lac_sports as ls ON L.sportId=ls.sportId
					INNER JOIN lac_gametype as lg ON L.gameTypeId=lg.gameTypeId
					INNER JOIN lac_competition as lc ON S.competition=lc.id
					WHERE M.sender = " . $uid . " AND M.status = '1' AND L.uid != " . $uid . "
					UNION ALL
					
					select L.uid as user_id,L.league_name as name,L.uri,L.lid as id, L.league_image as image, 'Follower' as role, L.status,S.leagueRules as description, ls.sportName,lg.gameType,lc.type as competition_type, L.league_create_time as time, L.cityId as cityName, L.stateId as state, L.countryId  as country, L.lid as rrange , 'league' as type from lac_followers as F					
					INNER JOIN lac_league as L ON L.lid=F.league_id
					INNER JOIN lac_leaguestep as S ON L.lid=S.leagueId
					INNER JOIN lac_sports as ls ON L.sportId=ls.sportId
					INNER JOIN lac_gametype as lg ON L.gameTypeId=lg.gameTypeId
					INNER JOIN lac_competition as lc ON S.competition=lc.id
					WHERE F.user_id= " . $uid . " AND F.status = '1' AND L.uid != " . $uid . " ORDER BY time DESC LIMIT " . $start . "," . $last_rec . "					
					")->result();


				$totaldata['team'] = $this->db->query("select T.t_uId as user_id, T.t_name as name,T.uri, T.t_id as id, T.t_image as image, T.t_role as role, T.t_status as status, T.t_desc as description,ls.sportName, '' as gameType,'' as competition_type, T.t_insertedTime as time, T.t_city as cityName, T.t_state as state, T.t_country as country, T.t_id as rrange, 'team' as type from lac_team as T
					INNER JOIN lac_sports as ls ON T.t_sport=ls.sportId
					WHERE T.t_uId = " . $uid . " AND T.t_status='1' $where1
					ORDER BY time DESC LIMIT " . $start . "," . $last_rec . "					
					")->result();
			} else {
				$where .= " AND (((acos(sin((" . $lat . "*pi()/180)) * sin((`L`.lat*pi()/180))+cos((" . $lat . "*pi()/180)) * cos((`L`.lat*pi()/180)) * cos(((" . $lon . "- `L`.lon)* pi()/180))))*180/pi())*60*1.1515) < 50 ";
				$where1 .= " AND (((acos(sin((" . $lat . "*pi()/180)) * sin((`T`.lat*pi()/180))+cos((" . $lat . "*pi()/180)) * cos((`T`.lat*pi()/180)) * cos(((" . $lon . "- `T`.lon)* pi()/180))))*180/pi())*60*1.1515) < 50 ";

				$asd = $this->db->query("select L.uid as user_id,L.league_name as name,L.uri, L.lid as id, L.league_image as image, L.league_role as role,  L.status,M.leagueRules as description, ls.sportName, lg.gameType,lc.type as competition_type, L.league_create_time as time, L.cityId as cityName, L.stateId as state, L.countryId  as country, L.lid as rrange , 'league' as type, (((acos(sin((" . $lat . "*pi()/180)) * sin((`L`.lat*pi()/180))+cos((" . $lat . "*pi()/180)) * cos((`L`.lat*pi()/180)) * cos(((" . $lon . "- `L`.lon)* pi()/180))))*180/pi())*60*1.1515) AS distance from lac_league as L 
							INNER JOIN lac_leaguestep as M ON L.lid=M.leagueId
							INNER JOIN lac_sports as ls ON L.sportId=ls.sportId
							INNER JOIN lac_gametype as lg ON L.gameTypeId=lg.gameTypeId
							INNER JOIN lac_competition as lc ON M.competition=lc.id		
				" . $where . " UNION ALL
					select T.t_uId as user_id, T.t_name as name,T.uri, T.t_id as id, T.t_image as image, T.t_role as role, T.t_status as status, T.t_desc as description,ls.sportName, '' as gameType,'' as competition_type, T.t_insertedTime as time, T.t_city as cityName, T.t_state as state, T.t_country as country, T.t_id as rrange, 'team' as type, (((acos(sin((" . $lat . "*pi()/180)) * sin((`T`.lat*pi()/180))+cos((" . $lat . "*pi()/180)) * cos((`T`.lat*pi()/180)) * cos(((" . $lon . "- `T`.lon)* pi()/180))))*180/pi())*60*1.1515) AS distance from lac_team as T
							INNER JOIN lac_sports as ls ON T.t_sport=ls.sportId
				" . $where1 . "	ORDER BY time DESC LIMIT " . $start . "," . $last_rec . " ");
				if ($asd->num_rows > 0) {
					$totaldata	=	$asd->result();
				}
			}
		} else {
			$where .= " AND (((acos(sin((" . $lat . "*pi()/180)) * sin((`L`.lat*pi()/180))+cos((" . $lat . "*pi()/180)) * cos((`L`.lat*pi()/180)) * cos(((" . $lon . "- `L`.lon)* pi()/180))))*180/pi())*60*1.1515) < 50 ";
			$where1 .= " AND (((acos(sin((" . $lat . "*pi()/180)) * sin((`T`.lat*pi()/180))+cos((" . $lat . "*pi()/180)) * cos((`T`.lat*pi()/180)) * cos(((" . $lon . "- `T`.lon)* pi()/180))))*180/pi())*60*1.1515) < 50 ";

			$asd = $this->db->query("select L.uid as user_id,L.league_name as name,L.uri, L.lid as id, L.league_image as image, L.league_role as role,  L.status,M.leagueRules as description, ls.sportName, lg.gameType,lc.type as competition_type, L.league_create_time as time, L.cityId as cityName, L.stateId as state, L.countryId  as country, L.lid as rrange , 'league' as type, (((acos(sin((" . $lat . "*pi()/180)) * sin((`L`.lat*pi()/180))+cos((" . $lat . "*pi()/180)) * cos((`L`.lat*pi()/180)) * cos(((" . $lon . "- `L`.lon)* pi()/180))))*180/pi())*60*1.1515) AS distance from lac_league as L 
						INNER JOIN lac_leaguestep as M ON L.lid=M.leagueId
						INNER JOIN lac_sports as ls ON L.sportId=ls.sportId
						INNER JOIN lac_gametype as lg ON L.gameTypeId=lg.gameTypeId
						INNER JOIN lac_competition as lc ON M.competition=lc.id		
			" . $where . " UNION ALL
				select T.t_uId as user_id, T.t_name as name,T.uri, T.t_id as id, T.t_image as image, T.t_role as role, T.t_status as status, T.t_desc as description,ls.sportName, '' as gameType,'' as competition_type, T.t_insertedTime as time, T.t_city as cityName, T.t_state as state, T.t_country as country, T.t_id as rrange, 'team' as type, (((acos(sin((" . $lat . "*pi()/180)) * sin((`T`.lat*pi()/180))+cos((" . $lat . "*pi()/180)) * cos((`T`.lat*pi()/180)) * cos(((" . $lon . "- `T`.lon)* pi()/180))))*180/pi())*60*1.1515) AS distance from lac_team as T
						INNER JOIN lac_sports as ls ON T.t_sport=ls.sportId
			" . $where1 . "	ORDER BY time DESC LIMIT " . $start . "," . $last_rec . " ");
			if ($asd->num_rows > 0) {
				$totaldata	=	$asd->result();
			}
		}
		
        return $totaldata; // Return the fetched data
    }

    function fetch_organization_home_data()
	{
		$lat_lan	=	json_decode($this->session->userdata('current_address'), true);
		$lat 		= 	$lat_lan['geoplugin_latitude'];
		$lon 		= 	$lat_lan['geoplugin_longitude'];
		$this->db->select('O.*, (((acos(sin((".$lat."*pi()/180)) * sin((`O`.lat*pi()/180))+cos((".$lat."*pi()/180)) * cos((`O`.lat*pi()/180)) * cos(((".$lon."- `O`.lon)* pi()/180))))*180/pi())*60*1.1515) as rrange ');
		$this->db->from('lac_organization as O');
		$this->db->order_by("rrange", 'ASC');
		$this->db->limit(30, 0);
		return $query = $this->db->get()->result();
	}
	function get_organization_category()
	{
		return $this->db->get_where('lac_organization_category', array('status' => 'Active'))->result();
	}
	public function get_notif_user($id = '')
{
    return $this->db->table('user')
                    ->where('u_id', $id)
                    ->get()
                    ->getRow();
}

	function get_notif_team($id = '')
	{
		return $this->db->get_where('lac_team', array('t_id' => $id))->row();
	}
	public function get_notif_team_details($id = '')
{
    return $this->db->table('lac_players')
                    ->join('lac_notification', 'lac_notification.teamId = lac_players.teamId')
                    ->join('lac_team', 'lac_team.t_id = lac_players.teamId')
                    ->where('lac_notification.teamId', $id)
                    ->get()
                    ->getRow();
}

	public function get_team_details_by_id($id = '')
{
    return $this->db->table('lac_team')
        ->join('lac_notification', 'lac_notification.teamId = lac_team.t_id')
        ->where('lac_notification.teamId', $id)
        ->get()
        ->getRow();
}

	public function get_notif_league_details($id = '')
{
    return $this->db->table('lac_league')
        ->where('lid', $id)
        ->get()
        ->getRow();
}

	function get_notification($uid = 0)
	{
		if ($uid > 0) {
			$lacUser = $uid;
		} else {
			$lacUser = $this->session->userdata('u_id');
		}

		$notif = $this->db->get_where('lac_notification', array('sendTo' => $lacUser, 'status' => '0'))->result();
		if(!empty($uid)){
			return $notif_no = (count($notif) == 0) ? '' : count($notif);
		}else{
			echo $notif_no = (count($notif) == 0) ? '' : count($notif);
		}
		
	}

	//by shyam start ***
	function get_notification_details($uid = 0, $ulang = '', $pushNot = false, $pushNotification = [], $allNotifi = false)
	{ 
		if ($uid > 0) {
			$sp = strtolower($ulang) == 'spanish' ? true : false;
			$lacUser = $uid;
		} else {
			$sp = strtolower($this->session->userdata('lang')) == 'spanish' ? true : false;
			$lacUser = $this->session->userdata('u_id');
		}

		if ($pushNot) {
			$notifDetail[] = (object)$pushNotification;
		} else {
			$this->db->set('status', '1')->where(array('sendTo' => $lacUser, 'status' => '0'))->update('lac_notification');

			$notifDetail 	= $this->db->where('sendTo', $lacUser)->order_by('nid', 'desc')->limit(10)->get('lac_notification')->result();
		}



		$str 			= 	'';

		foreach ($notifDetail as $not) {

			//prd($not);
			$coon = $coon_new = '';

			if ($not->action == 1 || $not->action == 0 || $not->action == 2) {
				$uData = $this->get_notif_user($not->sendFrom);

				$uDataTO = $this->get_notif_user($not->sendTo);

				$teamnameforrequestsent = $this->get_notif_team_details($not->teamId);

				$teamnamebyteamid = $this->get_team_details_by_id($not->teamId);

				$leaguenameforrequestsent = $this->get_notif_league_details($not->leagueId);

				if ($not->reqfor == 'to team') {
					if ($not->n_content == 'Your request is rejected .') {
						$coon = $sp ? "ha rechazado tu solicitud para unirte al equipo $teamnameforrequestsent->t_name ." : "has rejected your request to join $teamnameforrequestsent->t_name  team.";
					} else {
						$coon = $sp ? "ha aceptado su solicitud para unirse al equipo $teamnameforrequestsent->t_name . " : "has accepted your request to join $teamnameforrequestsent->t_name  team.";
					}
				} else if ($not->reqfor == 'team') {
					if ($not->n_content == 'Your request is rejected .') {
						$coon = $sp ? "  ha rechazado tu solicitud para unirte al equipo $teamnameforrequestsent->t_name  ." : "has rejected your invitation to join  $teamnameforrequestsent->t_name team.";
					} else {
						$coon = $sp ? " ha aceptado su solicitud para unirse al equipo $teamnameforrequestsent->t_name  ." : "has accepted your invitation to join team $teamnameforrequestsent->t_name";
					}
				} else if ($not->reqfor == 'league') {
					$coon = $sp ? "$teamnamebyteamid->t_name  El equipo $leaguenameforrequestsent->league_name ha aceptado unirse a la liga." : "$teamnamebyteamid->t_name team has accepted to join $leaguenameforrequestsent->league_name league.";
				}else if ($not->reqfor == 'league referee') {
					$coon = $sp ? "$teamnamebyteamid->t_name ha aceptado unirse como árbitro a la  $leaguenameforrequestsent->league_name liga." : "$teamnamebyteamid->t_name  as referee has accepted to join $leaguenameforrequestsent->league_name league.";
				} else if (strtolower($not->n_content) == strtolower('I want to join your team..')) {
					$coon = $sp ? "solicita unirse al $teamnamebyteamid->t_name equipo" : "requests to join $teamnamebyteamid->t_name team";
					if ($not->action == 2) {
						$coon = $sp ? "ha sido aceptado para unirse al $teamnamebyteamid->t_name equipo." : "has been accepted to join $teamnamebyteamid->t_name team. ";
					}
				} else if ($not->reqfor == 'to league') {
					if ($not->n_content == 'Your request is rejected .') {
						$coon = $sp ? " ha rechazado la solicitud del equipo $teamnamebyteamid->t_name para unirse a la liga  $leaguenameforrequestsent->league_name liga." : " has rejected $teamnamebyteamid->t_name team to join  $leaguenameforrequestsent->league_name league.";
					} else {
						$coon = $sp ? "ha aceptado al equipo $teamnamebyteamid->t_name para unirse a la liga $leaguenameforrequestsent->league_name liga." : "has accepted $teamnamebyteamid->t_name  team to join $leaguenameforrequestsent->league_name league.";
					}
				} else {

					if ($not->action == 2) {
						if (strtolower($not->n_content) == strtolower('Invite to join team..')) { 
							$coon = $sp ?  " ha sido aceptado para unirse al equipo  $teamnameforrequestsent->t_name  ." : "received your acceptance to join $teamnameforrequestsent->t_name team.";
						} else if (strtolower($not->n_content) == strtolower('Invite to join league..')) {
							$coon = $sp ?  "  El equipo $teamnamebyteamid->t_name ha aceptado unirse a la liga $leaguenameforrequestsent->league_name " : "received the acceptance of $teamnamebyteamid->t_name team to join $leaguenameforrequestsent->league_name league.";
						} else if (strtolower($not->n_content) == strtolower('invite to join league as a referee...')) {
							$coon = $sp ? "recibió tu aceptación para unirte como árbitro en la liga  $leaguenameforrequestsent->league_name  . " : 'You joined the league as referee';
						} else if (strtolower($not->n_content) == strtolower('Your request is rejected .') || strtolower($not->n_content) == strtolower('reject your invitation..')) {
							if (!empty($not->leagueId)) {
								// $coon = $sp ?  "El equipo ".$teamnamebyteamid->t_name."  
								//     ".$leaguenameforrequestsent->league_name." ha rechazado la solicitud de unirse a la liga." : "$teamnamebyteamid->t_name team has been rejected to join $leaguenameforrequestsent->league_name league";
                               	$coon = $sp ?  " ha recibido la notificación de que el equipo ".$teamnamebyteamid->t_name." rechazó unirse a la liga. ".$leaguenameforrequestsent->league_name."." : "$teamnamebyteamid->t_name team has been rejected to join $leaguenameforrequestsent->league_name league";

							} else {
								$coon = $sp ?  "  ha rechazado unirse al equipo  $teamnamebyteamid->t_name  ." : " received your rejection to join $teamnamebyteamid->t_name team";
							}
							if ($not->reqfor == 'join team') {
								$coon = $sp ? "  ha rechazado unirse al  $teamnameforrequestsent->t_name equipo." : "has been rejected to join $teamnameforrequestsent->t_name team.";
							}
						} else if (strtolower($not->n_content) == strtolower('I want to join your team..') || strtolower($not->n_content) == strtolower('I want to join league..')) {
							$coon = $sp ? 'Aceptaste la '.html_entity_decode('invitaci&oacute;n') : 'You accepted the invitation';
						} else {
							$coon = $sp ? $not->s_content : $not->n_content;
							$coon_new 	=	'<p><b>' . ucfirst($uDataTO->name) . '</b> ' . $coon . '</p>';
							$iimg = ($uDataTO->image) ? $uDataTO->image : 'noi.jpg';
						}
					} else {
						if (strtolower($not->n_content) == strtolower('Invite to join team..')) {
							$coon = $sp ? " solicita unirse al equipo  $teamnameforrequestsent->t_name  " : "requests to join $teamnameforrequestsent->t_name team. ";
						} else if (strtolower($not->n_content) == strtolower('Invite to join league..')) {
							$coon = ($sp ? " El equipo $teamnamebyteamid->t_name  solicita unirse a la liga $leaguenameforrequestsent->league_name" : "requests $teamnamebyteamid->t_name team to join $leaguenameforrequestsent->league_name league.") ;
						} else if (strtolower($not->n_content) == strtolower('invite to join league as a referee...')) {
							$coon =  ($sp ? "te invita a unirte como árbitro en la liga  $leaguenameforrequestsent->league_name "   : 'You are requested to join league as referee');
						} else if (strtolower($not->n_content) == strtolower('Removed from team')) {
							$coon = $sp ? "te ha eliminado de $teamnameforrequestsent->t_name equipo." : "has removed you from $teamnameforrequestsent->t_name team.";
						} else if (strtolower($not->n_content) == strtolower('left team')) {
							$coon = $sp ? "ha dejado el equipo $teamnameforrequestsent->t_name" : "has left the team $teamnameforrequestsent->t_name";
						} else if (strtolower($not->n_content) == strtolower('started following the team')) {
							$coon = $sp ? html_entity_decode('comenz&oacute;')." a seguir al equipo $teamnameforrequestsent->t_name" : "started following the team $teamnameforrequestsent->t_name";
						} else if (strtolower($not->n_content) == strtolower('started following the league')) {
							$coon = $sp ? html_entity_decode('comenz&oacute;')." a seguir al liga $leaguenameforrequestsent->league_name" : "started following the league $leaguenameforrequestsent->league_name";
						} else {
							$coon = $sp ? $not->s_content : $not->n_content;
						}
					}
				}


				$day = $this->switch_days($not->ndate);
				 
				if (!$coon_new) {

					$coon_new = '<p><b>' . ucfirst($uData->name) . '</b> ' . $coon . '</p>';
					$iimg = ($uData->image) ? $uData->image : 'noi.jpg';
				}

				if ($not->action == 1) {
					$button = '<a href="javascript:void(0);" onclick="reqAcceptReject(' . $uData->u_id . ', ' . "'$not->reqfor'" . ', ' . '1' . ', ' . "'$not->req_id'" . ', ' . "'$not->nid'" . ');" class="anchor-confirm noti_anchor">' . $this->lang->line('Confirm') . '</a>
					<a href="javascript:void(0);" onclick="reqAcceptReject(' . $uData->u_id . ', ' . "'$not->reqfor'" . ', ' . '0' . ', ' . "'$not->req_id'" . ', ' . "'$not->nid'" . ');" class="anchor-reject noti_anchor">' . $this->lang->line('Reject') . '</a>';
				} else {
					$button = '';
				}

				
				
				if($pushNot){ 
					$str = html_entity_decode($coon_new); //$str . $coon_new;
				}else if($allNotifi){
					$st = '<li> <div class="notiimg"> <img src="' . base_url().'image.php?width=500px&height=500px&image='.base_url() . 'assets/users_pic/' . $iimg . '" class="usrimnotiim userImage"></div>
						<div class="notirevrev">
							<p>                          
								<span class="notiname"> ' . $this->span_accent($coon_new) . '</ span>
							<div class="comntnoti">
								<span class="lefthrh">
								<img src="'.base_url().'assets/images/rev.png"/>
								</span>
								<span class="notitext"> ' . $day . ' </span> 
							</div>
						</div> 
						<div class="notytex"> '.$button.'</div> 
					</li>';
					$str = $str . $st;
				}else{
					$st = '<li class="usrimnotili">
							<div class="usrimnoti"><img src="' . base_url().'image.php?width=500px&height=500px&image='.base_url() . 'assets/users_pic/' . $iimg . '" class="usrimnotiim"></div>
							<div class="notytex">' . html_entity_decode($coon_new) . '<span>' . $day . ' ' . $action . '</span>' . $button . '</div>
					   </li>';
					$str = $str . $st;
				}
				
			}
		} 		
		if ($pushNot) {
			return strip_tags($str);
		} else if($allNotifi){
			return $str; 
		}else{
			echo $str;
			die;
		}
	}


	public	function span_accent($wordz){

		$wordz = str_replace( "Á","&Aacute;",$wordz);
		$wordz = str_replace( "É","&Eacute;",$wordz);
		$wordz = str_replace( "Í","&Iacute;",$wordz);
		$wordz = str_replace( "Ó","&Oacute;",$wordz);
		$wordz = str_replace( "Ú","&Uacute;",$wordz);
		$wordz = str_replace( "Ñ","&Ntilde;",$wordz);
		$wordz = str_replace( "Ü","&Uuml;",$wordz);

		$wordz = str_replace( "á","&aacute;",$wordz);
		$wordz = str_replace( "é","&eacute;",$wordz);
		$wordz = str_replace( "í","&iacute;",$wordz);
		$wordz = str_replace( "ó","&oacute;",$wordz);
		$wordz = str_replace( "ú","&uacute;",$wordz);
		$wordz = str_replace( "ñ","&ntilde;",$wordz);
		$wordz = str_replace( "ü","&uuml;",$wordz);

		$wordz = str_replace( "¿","&iquest;",$wordz);
		$wordz = str_replace( "¡","&iexcl;",$wordz);
		$wordz = str_replace( "€","&euro;",$wordz);
		$wordz = str_replace( "«","&laquo;",$wordz);
		$wordz = str_replace( "»","&raquo;",$wordz);
		$wordz = str_replace( "‹","&lsaquo;",$wordz);
		$wordz = str_replace( "›","&rsaquo;",$wordz);
		return $wordz;
	}


	public function get_app_notification_details($uid = 0, $ulang = '')
{
    // Determine user and language
    if ($uid > 0) {
        $lacUser = $uid;
        $langCode = is_string($ulang) ? $ulang : 'english';
    } else {
        $lacUser = session()->get('u_id');
        $langCode = session()->get('lang') ?? 'english';
    }

    $sp = strtolower($langCode) == 'spanish' ? true : false;

    // Mark all unread notifications as read
    $this->db->table('lac_notification')
             ->set('status', '1')
             ->where(['sendTo' => $lacUser, 'status' => '0'])
             ->update();

    // Fetch last 10 notifications
    $notifDetail = $this->db->table('lac_notification')
                            ->where('sendTo', $lacUser)
                            ->orderBy('nid', 'desc')
                            ->limit(10)
                            ->get()
                            ->getResult();

    $notification_details = [];

    foreach ($notifDetail as $not) {
        $userFrom = $this->get_notif_user($not->sendFrom);
        $userTo   = $this->get_notif_user($not->sendTo);

        $teamReq  = $this->get_notif_team_details($not->teamId);
        $teamById = $this->get_team_details_by_id($not->teamId);
        $league   = $this->get_notif_league_details($not->leagueId);

        $message = '';

        // Build message based on notification type
        switch ($not->reqfor) {
            case 'to team':
                $message = ($not->n_content == 'Your request is rejected .') 
                    ? ($sp ? "ha rechazado tu solicitud para unirte al equipo $teamReq->t_name." 
                           : "has rejected your request to join $teamReq->t_name team.")
                    : ($sp ? "ha aceptado su solicitud para unirse al equipo $teamReq->t_name." 
                           : "has accepted your request to join $teamReq->t_name team.");
                break;
            case 'team':
                $message = ($not->n_content == 'Your request is rejected .') 
                    ? ($sp ? "ha rechazado tu solicitud para unirte al equipo $teamReq->t_name." 
                           : "has rejected your invitation to join $teamReq->t_name team.")
                    : ($sp ? "ha aceptado su solicitud para unirse al equipo $teamReq->t_name." 
                           : "has accepted your invitation to join $teamReq->t_name team.");
                break;
            case 'league':
                $message = $sp 
                    ? "$teamById->t_name El equipo $league->league_name ha aceptado unirse a la liga."
                    : "$teamById->t_name team has accepted to join $league->league_name league.";
                break;
            default:
                $message = $sp ? $not->s_content : $not->n_content;
        }

        $image = !empty($userFrom->image) ? $userFrom->image : 'noi.jpg';
        $time  = $this->switch_days($not->ndate);

        // Push to final array
        $notification_details[] = [
            'image'          => base_url() . 'assets/users_pic/' . $image,
            'message'        => ucfirst($userFrom->name) . ' ' . $message,
            'time'           => $time,
            'status'         => $not->action,
            'user_id'        => $userFrom->u_id ?? null,
            'request_for'    => $not->reqfor ?? '',
            'request_id'     => $not->req_id ?? 0,
            'notification_id'=> $not->nid,
        ];
    }

    return $notification_details;
}





















	public function switch_days($dateTime)
{
    // Ensure $dateTime is a valid string
    if (!$dateTime) return '';

    $now = new \DateTime(); // current date-time
    $target = new \DateTime($dateTime); // target date-time

    $diff = $now->diff($target);

    $diffDays = (int)$diff->format('%r%a'); // difference in days
    $hour     = (int)$diff->h;
    $minutes  = (int)$diff->i;
    $seconds  = (int)$diff->s;

    switch ($diffDays) {
        case 0:
            if ($hour > 0) {
                if ($hour > 11) {
                    $day = lang('Today');
                } else {
                    $day = ($hour > 1 ? $hour . ' ' . lang('Hours') : $hour . ' ' . lang('Hour'));
                }
            } else {
                if ($minutes > 1) {
                    $day = $minutes . ' ' . lang('Mins');
                } elseif ($minutes < 1) {
                    $day = $seconds . ' ' . lang('Sec');
                } else {
                    $day = $minutes . ' ' . lang('Min');
                }
            }
            break;

        case -1:
            $day = lang('Yesterday');
            break;

        case 1:
            $day = lang('Tomorrow');
            break;

        default:
            $weeks = abs(round($diffDays / 7));
            $days  = abs($diffDays % 7);

            if ($weeks > 5) {
                $months = round($weeks / 4); // approximate month
                if ($months > 12) {
                    $years = round($months / 12);
                    $day = $years . ' ' . ($years > 1 ? lang('Years') : lang('Year'));
                } else {
                    $day = $months . ' ' . ($months > 1 ? lang('Months') : lang('Month'));
                }
            } elseif ($weeks > 0) {
                $day = $weeks . ' ' . ($weeks > 1 ? lang('Weeks') : lang('Week'));
            } else {
                $day = $days . ' ' . ($days > 1 ? lang('Days') : lang('Day'));
            }
            break;
    }

    return $day;
}

	//by shyam end ***

 



	function get_organization_details()
	{
		$uid = $this->session->userdata('u_id');
		$orgId  = $this->uri->segment(2);
		$this->db->select('log .*, loc .ocat_name');
		$this->db->from('lac_organization AS log');
		$this->db->join('lac_organization_category AS loc', 'loc.ocat_id = log.category', 'left');
		if ($orgId)
			$org = $this->db->get_where('lac_organization', array('log.oid' => $orgId))->row();
		else
			$org = $this->db->get_where('lac_organization', array('log.uid' => $uid))->row();
		return $org;
	}
	function update_organization_details()
	{
		extract($_POST);
		$uid = $this->session->userdata('u_id');
		$config['upload_path'] = getcwd() . '/assets/organization_pic/';
		$config['allowed_types'] = 'gif|jpg|png|jpeg';
		$this->upload->initialize($config);
		$image = $_FILES['ologo']['name'];
		$data = '';
		if ($image == '') {
			$image = $this->input->post('orglogo');
		} else {
			$image = $uid . time() . $_FILES['ologo']['name'];
			$opic = $this->input->post('orglogo');
			unlink(getcwd() . '/assets/organization_pic/140x90/' . $opic);
			unlink(getcwd() . '/assets/organization_pic/250x200/' . $opic);
			unlink(getcwd() . '/assets/organization_pic/280x170/' . $opic);
			$this->do_upload($image, $opic);
			$this->load->library('image_lib');
			$config['image_library'] = 'gd2';
			$config['source_image']	= getcwd() . '/assets/organization_pic/' . $image;
			$config['create_thumb'] = TRUE;
			$config['thumb_marker'] = '';
			$config['maintain_ratio'] = TRUE;
			$config['width'] = 250;
			$config['height'] = 200;
			$config['new_image'] = getcwd() . '/assets/organization_pic/250x200/' . $image;
			$this->image_lib->initialize($config);
			$this->image_lib->resize();
			$this->image_lib->clear();
			$config1['image_library'] = 'gd2';
			$config1['source_image']	= getcwd() . '/assets/organization_pic/' . $image;
			$config1['create_thumb'] = TRUE;
			$config1['thumb_marker'] = '';
			$config1['maintain_ratio'] = TRUE;
			$config1['width'] = 280;
			$config1['height'] = 170;
			$config1['new_image'] = getcwd() . '/assets/organization_pic/280x170/' . $image;
			$this->image_lib->initialize($config1);
			$this->image_lib->resize();
			$this->image_lib->clear();
			$config2['image_library'] = 'gd2';
			$config2['source_image']	= getcwd() . '/assets/organization_pic/' . $image;
			$config2['create_thumb'] = TRUE;
			$config2['thumb_marker'] = '';
			$config2['maintain_ratio'] = TRUE;
			$config2['width'] = 150;
			$config2['height'] = 100;
			$config2['new_image'] = getcwd() . '/assets/organization_pic/150x100/' . $image;
			$this->image_lib->initialize($config2);
			$this->image_lib->resize();
			$this->image_lib->clear();
		}

		if ($role == 'geo') {
			$lat_lan	=	json_decode($this->session->userdata('current_address'), true);
			$lat 		= 	isset($lat_lan['geoplugin_latitude']) ? $lat_lan['geoplugin_latitude'] : 0;
			$lon 		= 	isset($lat_lan['geoplugin_longitude']) ? $lat_lan['geoplugin_longitude'] : 0;
			$data = array('name' => $orgname, 'category' => $orgcat, 'desc' => $orgdesc, 'image' => $image, 'lat' => $lat, 'lon' => $lon, 'org_add' => $address_gaje);
		} else {
			$lll = explode(',', $address_gaje);
			$orgcity = $lll[0];
			$orgstate = $lll[1];
			$orgcountry = $lll[2];
			$this->db->select('*, cities.latitude as c_lat, cities.longitude as c_lon');
			$this->db->from('cities');
			$this->db->join('states', 'states.stateId = cities.stateId');
			$this->db->join('countries', 'countries.countryId = states.countryId');
			$this->db->where('cities.cityName', $orgcity);
			$this->db->where('states.stateName', trim($orgstate));
			$this->db->where('countries.countryName', trim($orgcountry));
			$result = $this->db->get()->row();
			$lat = $result->c_lat;
			$lon = $result->c_lon;
		}
		$data = array('name' => $orgname, 'category' => $orgcat, 'desc' => $orgdesc, 'cityName' => $orgcity, 'state' => $orgstate, 'country' => $orgcountry, 'image' => $image, 'lat' => $lat, 'lon' => $lon, 'org_add' => $address_gaje);
		/* $config = array(
				'table' => 'lac_organization',
				'id'	=> 'oid',
				'field' => 'uri',
				'title' => 'name',
				'replacement' => 'dash' // Either dash or underscore
			);
		$this->load->library('slug', $config);
		$data['uri'] = $this->slug->create_uri($data, $orgid); */
		$this->db->where(array('oid' => $orgid, 'uid' => $uid))->update('lac_organization', $data);
	}
	function get_organization_team()
	{
		if ($this->session->userdata('u_id') && ($this->session->userdata('u_roles') == 'Organizer')) {
			$uid = $this->session->userdata('u_id');
			return $this->db->select('lt.t_id, lt.t_name, lt.t_image, lt.t_desc, olt.status')
				->from('lac_organization AS lo')
				->join('lac_organization_team_map AS olt', 'olt.org_id=lo.oid')
				->join('lac_team AS lt', 'lt.t_id=olt.team_id')
				->where('lo.uid', $uid)
				->get()->result();
		}
		$oid = $this->uri->segment(2);
		return $this->db->select('lt.t_name, lt.t_image, lt.t_desc, olt.status')
			->from('lac_organization AS lo')
			->join('lac_organization_team_map AS olt', 'olt.org_id=lo.oid')
			->join('lac_team AS lt', 'lt.t_id=olt.team_id')
			->where(array('lo.oid' => $oid, 'olt.status' => 'Register'))
			->get()->result();
	}
	function get_organization_league()
	{
		if ($this->session->userdata('u_id') && ($this->session->userdata('u_roles') == 'Organizer')) {
			$uid = $this->session->userdata('u_id');
			$league = $this->db->select('ll.lid, ll.league_name, ll.league_image, olt.status')
				->from('lac_organization AS lo')
				->join('lac_organization_league_map AS olt', 'olt.org_id=lo.oid')
				->join('lac_league AS ll', 'll.lid=olt.league_id')
				->where('lo.uid', $uid)
				->get()->result();
			return $league;
		}
		$orgId = $this->uri->segment(2);
		$league = $this->db->select('ll.league_name, ll.league_image, olt.status')
			->from('lac_organization AS lo')
			->join('lac_organization_league_map AS olt', 'olt.org_id=lo.oid')
			->join('lac_league AS ll', 'll.lid=olt.league_id')
			->where(array('lo.oid' => $orgId, 'olt.status' => 'Register'))
			->get()->result();
		return $league;
	}
	function get_follow_status()
	{
		$uri = $this->uri->segment(2);
		$uid = $this->session->userdata('u_id');
		$ip = $this->input->ip_address();
		if ($uid) {
			$status = $this->db->select('status')
				->get_where('lac_followers', array('org_id' => $uri, 'user_id' => $uid))->row_array();
			return $status;
		} else {
			$status = $this->db->select('status')
				->get_where('lac_followers', array('org_id' => $uri, 'ip_id' => $ip))->row_array();
			return $status;
		}
	}
	function get_join_status()
	{
		$uri = $this->uri->segment(2);
		$uid = $this->session->userdata('u_id');
		$status = $this->db->select('status')
			->get_where('lac_join_request', array('org_id' => $uri, 'req_from' => $uid))->row_array();
		return $status;
	}
	function organization_map_data($mappingData = '')
	{
		extract($mappingData);
		if ($role == 'Captain') {
			$tid = $this->db->select('t_id')->get_where('lac_team', array('t_uId' => $uid))->row_array();
			if (!empty($tid))
				$this->db->insert('lac_organization_team_map', array('org_id' => $orgId, 'team_id' => $tid['t_id']));
		} else {
			$lid = $this->db->select('lid')->get_where('lac_league', array('uid' => $uid))->row_array();
			if (!empty($lid))
				$this->db->insert('lac_organization_league_map', array('org_id' => $orgId, 'league_id' => $lid['lid']));
		}
	}
	function updateOrganizationTeamMap($status = '', $where = '')
	{
		$this->db->set('status', $status)
			->where($where)
			->update('lac_organization_team_map');
	}
	function updateOrganizationLeagueMap($status = '', $where = '')
	{
		$this->db->set('status', $status)
			->where($where)
			->update('lac_organization_league_map');
	}
	function search_tlp($keyword)
	{
		$key =	strtoupper($keyword);

		if (($key == 'LEAGUE' || $key == 'LEAGUES') || ($key == 'TEAM' || $key == 'TEAMS') || ($key == 'ORGANIZATION' || $key == 'ORGANIZATIONS') || ($key == 'PLAYER' || $key == 'PLAYERS')) {
			if ($key == 'LEAGUE' || $key == 'LEAGUES') {
				$res = $this->db->query("SELECT L.lid as id,L.uri,L.league_name as name,L.league_image as image,L.league_role as role,L.league_create_time as create_time, L.countryId as country, L.lat as lat, L.lon as lng, L.cityId as city, M.leagueRules as description, 'league' as type,ls.sportName, lg.gameType,lc.type as competition_type FROM lac_league as L
				INNER JOIN lac_leaguestep as M ON L.lid=M.leagueId
				INNER JOIN lac_sports as ls ON L.sportId=ls.sportId
				INNER JOIN lac_gametype as lg ON L.gameTypeId=lg.gameTypeId
				INNER JOIN lac_competition as lc ON M.competition=lc.id
				")->result();
				return $res;
			} else if ($key == 'TEAM' || $key == 'TEAMS') {
				$res = $this->db->query("SELECT T.t_id as id,T.uri,T.t_name as name,T.t_image as image,T.t_role as role, T.t_insertedTime as create_time,T.t_country as country, T.lat as lat, T.lon as lng, T.t_city as city,
				 T.t_desc as description, 'team' as type FROM lac_team as T")->result();
				return $res;
			} else if ($key == 'ORGANIZATION' || $key == 'ORGANIZATIONS') {
				$res = $this->db->query("SELECT O.oid as id,O.uri,O.name as name,O.image as image, O.create_time as create_time, O.country as country, O.lat as lat, O.lon as lng, O.cityName as city, O.desc as description,'organization' as type FROM lac_organization as O ")->result();
				return $res;
			} else {
				$res = $this->db->query("SELECT P.playerId as id,U.uri,P.pname as name, U.image as image, P.created as create_time,Cn.countryName as country, C.lat as lat, C.lng as lng, C.name as city, U.desc as description, 'player' as type FROM lac_players as P 
				INNER JOIN user as U ON P.uId = U.u_Id
				INNER JOIN countries as Cn ON Cn.countryId = U.country	
				INNER JOIN cities as C ON C.cityId = U.city
				INNER JOIN states as S ON C.state_id = S.id")->result();
				return $res;
			}
		} else {

			$res = $this->db->query("SELECT L.lid as id,L.uri,L.league_name as name,L.league_image as image,L.league_role as role,L.league_create_time as create_time, L.countryId as country, L.lat as lat, L.lon as lng, L.cityId as city, M.leagueRules as description, 'league' as type, ls.sportName, lg.gameType,lc.type as competition_type FROM lac_league as L
			INNER JOIN lac_leaguestep as M ON L.lid=M.leagueId
			INNER JOIN lac_sports as ls ON L.sportId=ls.sportId
			INNER JOIN lac_gametype as lg ON L.gameTypeId=lg.gameTypeId
			INNER JOIN lac_competition as lc ON M.competition=lc.id
			where L.league_name like '%$keyword%' || L.countryId like '$keyword' || L.cityId like '$keyword'
				UNION 
			SELECT T.t_id as id,T.uri,T.t_name as name,T.t_image as image,T.t_role as role, T.t_insertedTime as create_time,T.t_country as country, T.lat as lat, T.lon as lng, T.t_city as city,
				 T.t_desc as description, 'team' as type,ls.sportName, '' as gameType, '' as competition_type FROM lac_team as T
				 INNER JOIN lac_sports as ls ON T.t_sport=ls.sportId
			where T.t_name like '%$keyword%' || T.t_country like '$keyword' || T.t_city like '$keyword'")->result();
			return $res;
		}
	}
	function search_league($searchVal)
	{
		$key = strtoupper($searchVal);
		if ($key == 'LEAGUE' || $key == 'LEAGUES') {
			$res = $this->db->query("SELECT L.lid as id,L.uri,L.league_name as name,L.league_image as image,L.league_create_time as create_time, L.countryId as country, L.lat as lat, L.lon as lng, L.cityId as city, M.leagueRules as description, 'league' as type,ls.sportName, lg.gameType,lc.type as competition_type FROM lac_league as L
			INNER JOIN lac_leaguestep as M ON L.lid=M.leagueId
			INNER JOIN lac_sports as ls ON L.sportId=ls.sportId
			INNER JOIN lac_gametype as lg ON L.gameTypeId=lg.gameTypeId
			INNER JOIN lac_competition as lc ON M.competition=lc.id
			")->result();
			return $res;
		} else {
			$res = $this->db->query("SELECT L.lid as id,L.uri,L.league_name as name,L.league_image as image,L.league_create_time as create_time, L.countryId as country, L.lat as lat, L.lon as lng, L.cityId as city, M.leagueRules as description, 'league' as type,ls.sportName, lg.gameType,lc.type as competition_type FROM lac_league as L
				INNER JOIN lac_leaguestep as M ON L.lid=M.leagueId
				INNER JOIN lac_sports as ls ON L.sportId=ls.sportId
				INNER JOIN lac_gametype as lg ON L.gameTypeId=lg.gameTypeId
				INNER JOIN lac_competition as lc ON M.competition=lc.id
				where L.league_name like '%$searchVal%' || L.countryId like '$searchVal' || L.cityId like '$searchVal'")->result();
			return $res;
		}
	}
	function search_team($searchVal)
	{
		$key = strtoupper($searchVal);
		if ($key == 'TEAM' || $key == 'TEAMS') {
			$res = $this->db->query("SELECT T.t_id as id,T.uri,T.t_name as name,T.t_image as image, T.t_insertedTime as create_time,T.t_country as country, T.lat as lat, T.lon as lng, T.t_city as city,
			 T.t_desc as description, 'team' as type,ls.sportName FROM lac_team as T INNER JOIN lac_sports as ls ON T.t_sport=ls.sportId ")->result();
			return $res;
		} else {
			$res = $this->db->query("SELECT T.t_id as id,T.uri,T.t_name as name,T.t_image as image, T.t_insertedTime as create_time,T.t_country as country, T.lat as lat, T.lon as lng, T.t_city as city,
			 T.t_desc as description, 'team' as type,ls.sportName FROM lac_team as T INNER JOIN lac_sports as ls ON T.t_sport=ls.sportId
			where T.t_name like '%$searchVal%' || T.t_country like '$searchVal' || T.t_city like '$searchVal'")->result();
			return $res;
		}
	}
	public function autoComplete($keyword)
	{
		//$val1 = explode(',', $keyword);
		//~ $this->db->select('C.cityName, S.stateName, Cn.countryName,C.latitude as lat,C.longitude as lon');
		$this->db->select('distinct(C.name) as cityName, C.lat, C.lng, S.country_id,S.name as stateName,Cn.name as countryName');
		$this->db->from('cities as C');
		$this->db->join('states AS S', 'C.state_id = S.id');
		$this->db->join('countries AS Cn', 'S.country_id = Cn.id');
		$this->db->like('C.name', $keyword, 'after');
		//$this->db->or_like('S.name',$keyword,'after');
		//$this->db->or_like('Cn.name',$keyword,'after');
		$res = $this->db->get()->result();
		$data = [];
		if (!empty($res)) {
			//~ foreach($res as $row){
			//~ /* if($row->lat == '' && $row->lng == ''){
			//~ $lat_long = $this->get_lat_long($row->cityName,$row->stateName,$row->countryName);
			//~ if(!empty($lat_long) && $lat_long['lat'] != '' && $lat_long['lng'] != '' ){
			//~ $update_data	=	array(
			//~ 'lat'	=>  $lat_long['lat'],
			//~ 'lng'	=>	$lat_long['lng']
			//~ ); 
			//~ $this->db->where('name', $row->cityName);
			//~ $this->db->update('cities', $update_data);
			//~ }
			//~ $row->lat = isset($lat_long['lat'])?$lat_long['lat']:'';
			//~ $row->lng = isset($lat_long['lng'])?$lat_long['lng']:'';
			//~ } */
			//~ //if($row->lat != '' && $row->lng != ''){
			//~ $data[] = $row;
			//~ //}
			//~ }
			$data = $res;
		}
		return $data;
	}
	function getJoinStatus($lid = 0, $u_id = 0)
	{
		if ($lid > 0) {
			$uri = $lid;
			$uid = $u_id;
		} else {
			$uid 	=  $this->session->userdata('u_id');
			$uid	=  (!empty($uid)) ? $uid : "0";
			$uri    =  $this->uri->segment(2);
		}

		$tblname = ($this->uri->segment(1) == 'league-details') ? 'lac_league' : 'lac_team';
		$where = ($tblname == 'lac_league') ? 'lid' : 't_id';
		$id = ($tblname == 'lac_league') ? 'uid' : 't_uId';
		$rtuid = $this->db->get_where($tblname, array($where => $uri))->row($id);
		$tid = $this->db->get_where($tblname, array($where => $uri))->row('t_id');
		$lid = $this->db->get_where($tblname, array($where => $uri))->row('lid');

		if ($tblname == 'lac_league') {
			return	$this->db->select('status')
				->from('lac_join_request')
				->where(array('req_from' => $uid, 'org_id' => $lid))
				->get()->row();
			//*echo $this->db->last_query();die;
		} else {
			return $this->db->select('status')
				->from('lac_join_request')
				->where(array('req_from' => $uid, 'team_id' => $tid, 'org_id'  => NULL))
				->or_where("( `req_to`=$uid AND `team_id`=$tid AND `org_id` IS NULL )")
				->order_by("j_id", "desc")
				->get()->row();
			//*echo $this->db->last_query();die;
		}
	}

	  public function fetch_language_data()
    {
        return $this->db->table('language_manage')
                        ->select('*')
                        ->orderBy('name', 'ASC')
                        ->get()
                        ->getResult();
    }
	function search_sports($sid)
	{
		$res = $this->db->query("SELECT L.lid as id, L.league_name as name,L.league_image as image, L.league_create_time as create_time, L.countryId as country, L.cityId as city, M.leagueRules as description, 'league' as type,ls.sportName, lg.gameType,lc.type as competition_type FROM lac_league as L
			INNER JOIN lac_leaguestep as M ON L.lid=M.leagueId
			INNER JOIN lac_sports as ls ON L.sportId=ls.sportId
			INNER JOIN lac_gametype as lg ON L.gameTypeId=lg.gameTypeId
			INNER JOIN lac_competition as lc ON M.competition=lc.id
			where L.sportId = $sid  
				UNION 
			SELECT T.t_id as id,T.t_name as name,T.t_image as image, T.t_insertedTime as create_time,T.t_country as country, T.t_city as city, T.t_desc as description, 'team' as type,ls.sportName, '' as gameType, '' as competition_type FROM lac_team as T
				 INNER JOIN lac_sports as ls ON T.t_sport=ls.sportId
			where T.t_sport= $sid ")->result();
		return $res;
	}
	function acceptRejectOrgTeamLeagueMap($action, $requserid, $orgid)
	{
		$teamid = $this->db->get_where('lac_team', array('t_uId' => $requserid))->row()->t_id;
		$leagueid = $this->db->get_where('lac_league', array('uid' => $requserid))->row()->lid;
		$status = ($action == 1) ? 'Register' : 'Reject';
		$notifData = '';
		$uid  = $this->session->userdata('u_id');
		if ($teamid != '') {
			$where = array('org_id' => $orgid, 'team_id' => $teamid);
			$this->updateOrganizationTeamMap($status, $where);
			$nword = 'Your request is  ' . $status;
			$sword = 'Su solicitud es  ' . $status;
			$notifData = array('sendFrom' => $uid, 'sendTo' => $requserid, 'n_content' => $nword, 's_content' => $sword, 'ndate' => date('Y-m-d H:i:a'), 'status' => '0');
		}
		if ($leagueid != '') {
			$where = array('org_id' => $orgid, 'league_id' => $leagueid);
			$this->updateOrganizationLeagueMap($status, $where);
			$nword = 'Your request is  ' . $status;
			$sword = 'Su solicitud es  ' . $status;
			$notifData = array('sendFrom' => $uid, 'sendTo' => $requserid, 'n_content' => $nword, 's_content' => $sword, 'ndate' => date('Y-m-d H:i:a'), 'status' => '0');
		}
		$this->team_model->notification($notifData);
	}
	function get_my_organization_data()
	{
		$u_id = $this->session->userdata('u_id');
		$this->db->select('O.*');
		$this->db->from('lac_organization as O');
		$this->db->where('O.uid', $u_id);
		$this->db->order_by('O.name');
		return $query = $this->db->get()->result();
	}
	function acceptRejectOrgTeamMap($action, $requserid, $teamid, $req_id, $org_id)
	{
		__auth_user();
		$notifData = '';
		$joinData = '';
		if ($action == 1) {
			$this->db->update('lac_refrees', array('status' => '1'), array('refreeId' => $ref_id, 'status' => '0'));
			$refereeid = $ref_id;
			$this->insert_leg_ref_mapping($requserid,  $refereeid);
			$nword = 'accept your invitation..';
			$sword = 'acepta tu invitaci&oacute;n ..';
			$notifData = array('sendFrom' => $uid, 'sendTo' => $requserid, 'n_content' => $nword, 's_content' => $sword, 'reqfor' => '', 'req_id' => $ref_id, 'ndate' => date('Y-m-d H:i:a'), 'status' => '0', 'action' => '0');
			$joinData = array('req_to' => $uid, 'req_from' => $requserid, 'status' => 'Accept');
		}
		if ($action == 0) {
			$this->db->where(array('refreeId' => $ref_id, 'ruid' => $uid, 'status' => '0'))->delete('lac_refrees');
			$nword = 'reject your invitation..';
			$sword = 'ha rechazado la solicitud de unirse como árbitro a la liga';
			$notifData = array('sendFrom' => $uid, 'sendTo' => $requserid, 'n_content' => $nword, 's_content' => $sword, 'reqfor' => '', 'req_id' => $ref_id, 'ndate' => date('Y-m-d H:i:a'), 'status' => '0', 'action' => '0');
			$joinData = array('req_to' => $uid, 'req_from' => $requserid, 'status' => 'Reject');
		}
		$this->db->update('lac_notification', array('action' => '2'), array('req_id' => $ref_id, 'sendTo' => $uid));
		$this->team_model->joinRequest($joinData);
		$this->team_model->notification($notifData);
	}
	function insert_organization_fb()
	{
		$uid = $this->session->userdata('u_id');
		$organization = $this->session->userdata('form_data_fb');
		$organization_file = $this->session->userdata('form_file_name');
		extract($organization);
		if ($role == 'geo') {
			$lat_lan	=	json_decode($this->session->userdata('current_address'), true);
			$lat 		= 	isset($lat_lan['geoplugin_latitude']) ? $lat_lan['geoplugin_latitude'] : 0;
			$lon 		= 	isset($lat_lan['geoplugin_longitude']) ? $lat_lan['geoplugin_longitude'] : 0;
			$orgcountry	=	isset($lat_lan['geoplugin_countryName']) ? $lat_lan['geoplugin_countryName'] : '';
			$orgstate	=	isset($lat_lan['geoplugin_regionName']) ? $lat_lan['geoplugin_regionName'] : '';
			$orgcity	=	isset($lat_lan['geoplugin_city']) ? $lat_lan['geoplugin_city'] : '';
		} else {
			$lll = explode(',', $address_gaje);
			$orgcity = $lll[0];
			$orgstate = $lll[1];
			$orgcountry = $lll[2];
			$this->db->select('*, cities.latitude as c_lat, cities.longitude as c_lon');
			$this->db->from('cities');
			$this->db->join('states', 'states.stateId = cities.stateId');
			$this->db->join('countries', 'countries.countryId = states.countryId');
			$this->db->where('cities.cityName', $orgcity);
			$this->db->where('states.stateName', trim($orgstate));
			$this->db->where('countries.countryName', trim($orgcountry));
			$result = $this->db->get()->row();
			$lat = $result->c_lat;
			$lon = $result->c_lon;
		}
		$data = array('name' => $org, 'category' => $cat, 'image' => $organization_file, 'desc' => $desc, 'uid' => $uid, 'country' => $orgcountry, 'state' => $orgstate, 'cityName' => $orgcity, 'lat' => $lat, 'lon' => $lon, 'org_add' => $address_gaje);
		$selectOrg = $this->db->get_where('lac_organization', array('uid' => $uid, 'name' => $org))->row();
		if (count($selectOrg) < 1) {
			$this->db->insert('lac_organization', $data);
			$o_last_id = $this->db->insert_id();
			$this->db->set('u_roles', 'Organizer')->where('u_id', $uid)->update('user');
			$user = $this->db->get_where('user', array('u_id' => $uid))->row();
			$this->session->set_userdata('u_id', $user->u_id);
			$this->session->set_userdata('u_uname', $user->u_uname);
			$this->session->set_userdata('u_roles', $user->u_roles);
			$this->session->set_userdata('image', $user->image);

			$userName = $this->span_accent($user->name);
			$data['udata'] = array('uname' => $userName, 'oname' => $org);
			$subject = 'Welcome to Canchita';
			$message = $this->load->view('includes/orgemailtpl', $data, true);
			$this->sendMail($user->u_email, $subject, $message);
			$this->sendMail(TO_EMAIL, $subject, $message);
			$this->session->set_flashdata('success_message', 'Organization created successfully.');
			redirect('organization/' . $o_last_id);
		} else {
			$this->session->set_flashdata('error_message', 'You already created organization.');
			redirect('organization/' . $o_last_id);
		}
	}
	function get_organization_id($uri)
	{
		$this->db->select('oid');
		$this->db->from('lac_organization');
		$this->db->where('uri', $uri);
		$result = $this->db->get()->result_array();
		return $result[0]['oid'];
	}
	function update_uri()
	{
		$this->db->select('oid,name');
		$this->db->from('lac_organization');
		$result = $this->db->get();
		foreach ($result->result_array() as $row) {
			$name =  $row['name'];
			$id =  $row['oid'];
			$data = array('name' => $name);
			$config = array(
				'table' => 'lac_organization',
				'id'	=> 'oid',
				'field' => 'uri',
				'title' => 'name',
				'replacement' => 'dash'
			);
			$this->load->library('slug', $config);
			$data['uri'] = $this->slug->create_uri($data, $id);
			$this->db->where('oid', $id);
			$this->db->update('lac_organization', $data);
		}
		return true;
	}

	
	function get_lat_long($city = null, $state = null, $country = null)
	{
		$array = array();
		$address = $city . " " . $state . " " . $country;
		$key 	 = 'AIzaSyCIUkexxDjZGold92oq_nO7HC5S1ZqFZPg';
		if ($address) {
			$url 		= sprintf('https://maps.googleapis.com/maps/api/geocode/json?address=%s', urlencode($address));
			$response 	= file_get_contents($url);
			$data 		= json_decode($response, true);
			if ($data['status'] == 'OK') {
				// Save lat lng in DB
				$latitude  = $data['results'][0]['geometry']['location']['lat'];
				$longitude = $data['results'][0]['geometry']['location']['lng'];
				$array = array('lat' => $latitude, 'lng' => $longitude);
			} else {
				$address 	= $city;
				$url 		= sprintf('https://maps.googleapis.com/maps/api/geocode/json?address=%s', urlencode($address));
				$response 	= file_get_contents($url);
				$data 		= json_decode($response, 'true');
				if ($data['status'] == 'OK') {
					$latitude  = $data['results'][0]['geometry']['location']['lat'];
					$longitude = $data['results'][0]['geometry']['location']['lng'];
					$array = array('lat' => $latitude, 'lng' => $longitude);
				} else {
					$address 	= $state;
					$url 		= sprintf('https://maps.googleapis.com/maps/api/geocode/json?address=%s', urlencode($address));
					$response 	= file_get_contents($url);
					$data 		= json_decode($response, 'true');
					if ($data['status'] == 'OK') {
						$latitude  = $data['results'][0]['geometry']['location']['lat'];
						$longitude = $data['results'][0]['geometry']['location']['lng'];
						$array = array('lat' => $latitude, 'lng' => $longitude);
					}
				}
			}
		}
		return $array;
	}

	//~ function get_lat_long($city=null,$state=null,$country=null) {
	//~ $array = array();
	//~ $address = $city.",".$state.",".$country;
	//~ if($address){
	//~ // Check Lat Long In Db
	//~ $this->db->select('*');
	//~ $this->db->from('lat_long');
	//~ $this->db->where('address', $address); 					
	//~ $result =  $this->db->get()->row_array();
	//~ if(!empty($result)){
	//~ $array = array('lat'=> $result['lat'] ,'lng'=>$result['lng']);
	//~ }else{
	//~ $key = $this->settings('google_api_key');
	//~ $url = sprintf('https://maps.googleapis.com/maps/api/geocode/json?address=%s&key=%s', urlencode($address), urlencode($key));
	//~ $response 	= file_get_contents($url);
	//~ $data 		= json_decode($response, 'true');
	//~ if ($data['status'] == 'OK') {
	//~ // Save lat lng in DB
	//~ $latitude  = $data['results'][0]['geometry']['location']['lat'];
	//~ $longitude = $data['results'][0]['geometry']['location']['lng'];
	//~ $this->save_lat_lng($address,$latitude,$longitude);
	//~ $array = array('lat'=> $latitude ,'lng'=>$longitude);
	//~ }
	//~ }
	//~ }
	//~ return $array;
	//~ }

	function save_lat_lng($address = null, $lat = null, $lng = null)
	{
		if ($address != '' && $lat != '' && $lng != '') {
			$data = array(
				'address' => $address,
				'lat' => $lat,
				'lng' => $lng,
				'craeted_at' => time(),
				'updated_at' => time(),
			);
			$this->db->insert('lat_long', $data);
		}
	}

	function settings($fieldName = '')
	{
		$this->db->select($fieldName);
		$this->db->from('settings');
		$data =  $this->db->get()->row_array();
		if (!empty($data)) {
			return isset($data[$fieldName]) ? $data[$fieldName] : '';
		}
	}

	function get_user_data($user_id = '')
	{
		if ($user_id) {
			$this->db->select('*');
			$this->db->from('user');
			$this->db->where('u_id', $user_id);
			$data =  $this->db->get()->row_array();
			if (!empty($data)) {
				return $data;
			}
		}
	}

	public function sendMail($to_email, $subject, $message)
{
    // SMTP configuration (CodeIgniter Email)
    $emailConfig = [
    'protocol'   => env('email.protocol') ?? 'smtp',
    'SMTPHost'   => env('email.SMTPHost') ?? 'smtp.dreamhost.com',
    'SMTPPort'   => (int) (env('email.SMTPPort') ?? 465), // FIXED
    'SMTPUser'   => env('email.SMTPUser') ?? 'notifications@canchita.club',
    'SMTPPass'   => env('email.SMTPPass') ?? '',
    'SMTPCrypto' => env('email.SMTPCrypto') ?? 'ssl',
    'mailType'   => env('email.mailType') ?? 'html',
    'charset'    => env('email.charset') ?? 'utf-8',
    'newline'    => env('email.newline') ?? "\r\n",
];


    $this->email->initialize($emailConfig);

    $this->email->setFrom(
        env('email.fromEmail') ?? 'notifications@canchita.club',
        env('email.fromName') ?? 'Canchita'
    );
    $this->email->setTo($to_email);
    $this->email->setSubject($subject);
    $this->email->setMessage($message);

    if ($this->email->send()) {
        log_message('info', 'Email sent successfully via SMTP to: ' . $to_email);
        return true;
    } else {
        log_message('error', 'SMTP Email failed: ' . $this->email->printDebugger(['headers']));
    }

    // If CI4 email fails, try SendGrid as fallback
    return $this->sendWithSendGrid($to_email, $subject, $message);
}

   protected function sendWithSendGrid($to_email, $subject, $message)
{
    if (empty($this->accessToken)) {
        log_message('error', 'SendGrid access token not configured');
        return false;
    }

    $json_string = [
        'personalizations' => [
            [
                'to' => [
                    ['email' => $to_email]
                ]
            ]
        ],
        'from' => [
            'email' => env('email.fromEmail') ?? 'notifications@canchita.club',
            'name'  => env('email.fromName') ?? 'Canchita'
        ],
        'content' => [
            [
                'type'  => 'text/html',
                'value' => $message
            ]
        ],
        'subject' => $subject
    ];

    $client = \Config\Services::curlrequest();

    try {
        $response = $client->request('POST', $this->sendgridUrl, [
            'headers' => [
                'Content-Type'  => 'application/json',
                'Authorization' => 'Bearer ' . $this->accessToken
            ],
            'body'        => json_encode($json_string),
            'timeout'     => 30,
            'http_errors' => false
        ]);

        $statusCode = $response->getStatusCode();
        $result     = $response->getBody();

        if ($statusCode >= 200 && $statusCode < 300) {
            log_message('info', 'Email sent successfully via SendGrid to: ' . $to_email);
            return true;
        } else {
            log_message('error', 'SendGrid Error (' . $statusCode . '): ' . $result);
            return false;
        }
    } catch (\Exception $e) {
        log_message('error', 'SendGrid Exception: ' . $e->getMessage());
        return false;
    }
}


	function array_sort($array, $on, $order = SORT_ASC)
	{
		$new_array = array();
		$sortable_array = array();

		if (count($array) > 0) {
			foreach ($array as $k => $v) {
				if (is_array($v)) {
					foreach ($v as $k2 => $v2) {
						if ($k2 == $on) {
							$sortable_array[$k] = $v2;
						}
					}
				} else {
					$sortable_array[$k] = $v;
				}
			}

			switch ($order) {
				case SORT_ASC:
					asort($sortable_array);
					break;
				case SORT_DESC:
					arsort($sortable_array);
					break;
			}

			foreach ($sortable_array as $k => $v) {
				$new_array[$k] = $array[$k];
			}
		}

		return $new_array;
	}

	public function update_lat_long()
	{
		//$val1 = explode(',', $keyword);
		//~ $this->db->select('C.cityName, S.stateName, Cn.countryName,C.latitude as lat,C.longitude as lon');
		$this->db->select('C.id,C.name as cityName, C.lat, C.lng, S.country_id,S.name as stateName,Cn.name as countryName');
		$this->db->from('cities as C');
		$this->db->join('states AS S', 'C.state_id = S.id');
		$this->db->join('countries AS Cn', 'S.country_id = Cn.id');
		$this->db->where('C.lat', 0);
		$this->db->where('C.lng', 0);
		$res = $this->db->get()->result();
		if (!empty($res)) {
			foreach ($res as $row) {
				if ($row->lat == 0 || $row->lat == '') {
					$lat_long = $this->get_lat_long($row->cityName, $row->stateName, $row->countryName);
					if (!empty($lat_long)) {
						$update_data	=	array(
							'lat'	=>  $lat_long['lat'],
							'lng'	=>	$lat_long['lng']
						);
						$this->db->where('cities.id', $row->id);
						$this->db->update('cities', $update_data);
					}
				}
			}
		}
		die;
	}

	public function varify_token($token)
	{
		//***work done for fix task 5th phase 1 by shyam start***
		$user = $this->db->where('u_varification_token', $token)->get('user')->row_array();
		if (!$user)
			return 0;

		if ($user['u_is_varified'] == '1') {
			return array('user' => $user, 'account_verified' => 1);
		} else {
			$userData1['sendFrom'] = $user['u_id'];
			$result = $this->db->where('email', $user['u_email'])->update('lac_notification', $userData1);

			$userData['u_is_varified'] = '1';
			$userData['u_status'] = '1';

			$result = $this->db->where('u_varification_token', $token)->update('user', $userData);

			if ($result) {
				$this->session->set_flashdata('success_message', $this->lang->line('canchita_account_verified'));
			} else {
				$this->session->set_flashdata('error_message', $this->lang->line('error_message'));
			}
			return array('user' => $user, 'account_verified' => 0);
		}

		//***work done for fix task 5th phase 1 by shyam end***
	}


}
