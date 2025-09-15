<?php namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;
use App\Models\SiteModel;

class TeamModel extends Model
{
    protected $table = 'lac_team';
    protected $primaryKey = 't_id';
    protected $allowedFields = [
        't_name', 't_image', 't_sport', 't_desc', 't_status', 't_uId', 't_role',
        't_city', 't_state', 't_country', 'lat', 'lon', 'team_add', 't_insertedTime', 'uri'
    ];

    protected $useTimestamps = false;
    
    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
		        $this->site_model = new SiteModel();
    }

    public function insertTeam($image = null)
    {
        $post = service('request')->getPost();
        $uid = session('u_id');
        
        $selectQuery = $this->db->table('lac_team')
            ->where(['t_uId' => $uid, 't_name' => $post['teamName']])
            ->get()
            ->getRow();
            
        $t_country = $post['teamcountry'] ?? '';
        $t_state = $post['teamstate'] ?? '';
        $t_city = $post['teamcity'] ?? '';

        $team_data = [
            't_name' => $post['teamName'],
            't_image' => $image,
            't_sport' => $post['teamSport'],
            't_desc' => $post['desc'],
            't_status' => '1',
            't_uId' => $uid,
            't_role' => 'Captain',
            't_city' => $t_city,
            't_state' => $t_state,
            't_country' => $t_country,
            'lat' => $post['latitude'],
            'lon' => $post['longitude'],
            'team_add' => $post['address_gaje'],
            't_insertedTime' => time()
        ];

        // Generate slug/uri
        $slug = $this->createSlug($team_data['t_name'], 'lac_team', 't_id', 'uri');
        $team_data['uri'] = $slug;

        $res['url'] = base_url('team-details/' . $team_data['uri']);
        
        $this->db->table('lac_team')->insert($team_data);
        $tid = $this->db->insertID();

        // Insert player as captain
        $res1 = $this->db->table('user')
            ->where('u_id', session('u_id'))
            ->get()
            ->getRow();
            
        $name = $res1->name;
        $email = $res1->u_email;
        
        $player_data = [
            'uid' => $uid,
            'teamId' => $tid,
            'pname' => $name,
            'pemail' => $email,
            'pstatus' => 'Active',
            'schedule_status' => '1'
        ];
        
        $this->db->table('lac_players')->insert($player_data);

        $res['id'] = $tid;
        
        $orgId = $this->db->table('lac_organization')
            ->where('uid', $uid)
            ->get()
            ->getRow();
            
        if ($orgId) {
            $data = [
                'org_id' => $orgId->oid,
                'team_id' => $tid,
                'status' => 'Register'
            ];
            
            $this->db->table('lac_organization_team_map')->insert($data);
            
            if (session('u_roles') != 'Organizer') {
                $this->db->table('user')
                    ->where('u_id', $uid)
                    ->update(['u_roles' => 'Captain']);
                    
                $this->db->table('lac_players')
                    ->where('uid', $uid)
                    ->delete();
            }
        }
        
        $res['t'] = 0;
        return $res;
    }

	function get_my_team_data($uid = 0)
{
    $session = \Config\Services::session();
    $u_id = $uid > 0 ? $uid : $session->get('u_id');
    
    $builder = $this->db->table('lac_team as T');
    $builder->select('T.uri, T.t_name, T.t_image, T.t_desc, T.t_role, T.t_insertedTime, T.t_id, T.team_add, T.t_city, T.t_state, T.t_country, T.t_uId, ls.sportName');
    $builder->join('user as U', 'T.t_uId = U.u_id');
    $builder->join('lac_sports as ls', 'T.t_sport = ls.sportId');
    $builder->where('T.t_uId', $u_id);
    $builder->orderBy('T.t_id', 'DESC');
    
    return $builder->get()->getResult();
}
    public function doUpload($image, $oldpic = null)
    {
        $file = service('request')->getFile('teamLogo');
        
        if ($file->isValid() && !$file->hasMoved()) {
            $fileDetail = $file->store();
            
            if ($oldpic) {
                @unlink(WRITEPATH . 'uploads/' . $oldpic);
            }
            
            rename(WRITEPATH . 'uploads/' . $fileDetail, WRITEPATH . 'uploads/' . $image);
            return true;
        }
        
        return false;
    }

    public function getMyTeamData($uid = 0)
    {
        $u_id = $uid > 0 ? $uid : session('u_id');
        
        return $this->db->table('lac_team as T')
            ->select('T.uri, T.t_name, T.t_image, T.t_desc, T.t_role, T.t_insertedTime, T.t_id, T.team_add, T.t_city, T.t_state, T.t_country, T.t_uId, ls.sportName')
            ->join('user as U', 'T.t_uId = U.u_id')
            ->join('lac_sports as ls', 'T.t_sport=ls.sportId')
            ->where('T.t_uId', $u_id)
            ->orderBy('T.t_id', 'DESC')
            ->get()
            ->getResult();
    }
   public function all_sports()
{
    // Use CI4 query builder
    return $this->db->table('lac_sports')
                    ->get()
                    ->getResult();
}



    public function getMyTeamDataPlayers($uid = 0, $app = false)
    {
        $u_id = $uid > 0 ? $uid : session('u_id');
        
        $query = $this->db->table('lac_players as P')
            ->select("T.uri, T.t_name, T.t_image, T.t_desc, 'player' as t_role, T.t_insertedTime, T.t_id, T.team_add, T.t_city, T.t_state, T.t_country, T.t_uId, ls.sportName")
            ->join('lac_team as T', 'P.teamId=T.t_id')
            ->join('user as U', 'P.uid = U.u_id')
            ->join('lac_sports as ls', 'T.t_sport=ls.sportId')
            ->where('P.uid', $u_id)
            ->where('P.schedule_status', 1)
            ->where('P.pstatus', 'Active')
            ->orderBy('T.t_name')
            ->get()
            ->getResult();
            
        return $query;
    }

   public function getMyTeamFollowData($uid = null)
{
    $u_id = $uid ?? session('u_id');
    
    return $this->db->table('lac_followers as F')
        ->select("T.uri, T.t_name, T.t_image, T.t_desc, 'Follower' as t_role, T.t_insertedTime, T.t_id, T.team_add, T.t_city, T.t_state, T.t_country, T.t_uId, ls.sportName")
        ->join('lac_team as T', 'F.team_id=T.t_id')
        ->join('user as U', 'F.user_id = U.u_id', 'left')
        ->join('lac_sports as ls', 'T.t_sport=ls.sportId', 'left')
        ->where('F.user_id', $u_id)
        ->where('F.status', '1')
        ->orderBy('T.t_name')
        ->get()
        ->getResult();
}

public function getPlayer($uid, $teamId)
{
    return $this->db->table('lac_players')
        ->where('uid', $uid)
        ->where('teamId', $teamId)
        ->get()
        ->getRow();
}

//    public function getTeamDetails($u_id = null, $teamId)
// {
//     $u_id = $u_id ?? session('u_id');
//         $team = $this->db->table('lac_team')
//         ->select('t_id, uri, t_uId, t_name, t_image, t_desc, t_role, t_status, t_sport, t_city, t_state, t_country, team_add, lat, lon')
//         ->where('t_id', $teamId)
//         ->get()
//         ->getRow();
        
//     if (!$team) {
//         return null;
//     }
    
//     // Get sport name
//     $sport = $this->db->table('lac_sports')
//         ->select('sportName')
//         ->where('sportId', $team->t_sport)
//         ->get()
//         ->getRow();
        
//     $team->sportName = $sport ? $sport->sportName : '';
    
//     // Get player status if exists
//     $player = $this->db->table('lac_players')
//         ->select('uid, playerId, schedule_status')
//         ->where(['teamId' => $teamId, 'uid' => $u_id, 'pstatus' => 'Active'])
//         ->get()
//         ->getRow();
        
//     return $team;
// }

public function getTeamDetails($uid = 0)
{
	// Get session user id if not passed
	$session = session();
	$u_id = $uid > 0 ? $uid : $session->get('u_id');

	$builder = $this->db->table('lac_team as T');
	$builder->select('T.uri, T.t_name, T.t_image, T.t_desc, T.t_role, T.t_status,
					  T.t_insertedTime, T.t_id, T.team_add, T.t_city, 
					  T.t_state, T.t_country, T.t_uId, ls.sportName',);
	$builder->join('user as U', 'T.t_uId = U.u_id');
	$builder->join('lac_sports as ls', 'T.t_sport = ls.sportId');
	$builder->where('T.t_uId', $u_id);
	$builder->orderBy('T.t_id', 'DESC');

	return $builder->get()->getResult();
}

    public function sendMail($to_email, $subject, $message)
    {
        $email = \Config\Services::email();
        
        $config = [
            'protocol' => 'smtp',
            'SMTPHost' => getenv('SMTP_HOST'),
            'SMTPPort' => getenv('SMTP_PORT'),
            'SMTPUser' => getenv('SMTP_USER'),
            'SMTPPass' => getenv('SMTP_PASS'),
            'charset' => 'utf-8',
            'wordWrap' => true,
            'newline' => "\r\n"
        ];
        
        $email->initialize($config);
        $email->setFrom(getenv('FROM_EMAIL'), getenv('SITE_NAME'));
        $email->setTo($to_email);
        $email->setSubject($subject);
        $email->setMessage($message);
        
        if ($email->send()) {
            echo 'Email Sent!';
        } else {
            echo $email->printDebugger();
        }
    }

    // Helper function to create slugs
    protected function createSlug($string, $table, $idField, $slugField)
    {
        $slug = url_title($string, '-', true);
        
        $builder = $this->db->table($table);
        $builder->where($slugField, $slug);
        
        if ($builder->countAllResults() > 0) {
            $i = 1;
            $newSlug = $slug . '-' . $i;
            
            while ($builder->where($slugField, $newSlug)->countAllResults() > 0) {
                $i++;
                $newSlug = $slug . '-' . $i;
            }
            
            $slug = $newSlug;
        }
        
        return $slug;
    }

    // Additional methods would be converted similarly...
    // Each method would need to be updated to use CI4's query builder and other features
    
    // For example, here's how the updateTeamDetails method would look:
    public function updateTeamDetails($tid)
    {
        $uid = session('u_id');
        $request = service('request');
        
        $image = $request->getFile('teamLogo');
        $oldImage = $request->getPost('oldtpic');
        
        $data = [
            't_name' => $request->getPost('teamName'),
            't_sport' => $request->getPost('sportName'),
            't_status' => $request->getPost('teamStatus'),
            't_desc' => $request->getPost('txtDesc'),
            't_city' => $request->getPost('teamcity'),
            't_state' => $request->getPost('teamstate'),
            't_country' => $request->getPost('teamcountry'),
            'lat' => $request->getPost('latitude'),
            'lon' => $request->getPost('longitude'),
            'team_add' => $request->getPost('address_gaje')
        ];
        
        if ($image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(ROOTPATH . 'public/assets/team_pic', $newName);
            
            // Delete old images
            if ($oldImage) {
                @unlink(ROOTPATH . 'public/assets/team_pic/30x30/' . $oldImage);
                @unlink(ROOTPATH . 'public/assets/team_pic/50x50/' . $oldImage);
                @unlink(ROOTPATH . 'public/assets/team_pic/250x200/' . $oldImage);
                @unlink(ROOTPATH . 'public/assets/team_pic/355x170/' . $oldImage);
            }
            
            // Resize images using Image Manipulation class
            $imageService = \Config\Services::image();
            
            // 250x200
            $imageService->withFile(ROOTPATH . 'public/assets/team_pic/' . $newName)
                ->fit(250, 200)
                ->save(ROOTPATH . 'public/assets/team_pic/250x200/' . $newName);
                
            // 355x170
            $imageService->withFile(ROOTPATH . 'public/assets/team_pic/' . $newName)
                ->fit(355, 170)
                ->save(ROOTPATH . 'public/assets/team_pic/355x170/' . $newName);
                
            // 50x50
            $imageService->withFile(ROOTPATH . 'public/assets/team_pic/' . $newName)
                ->fit(50, 50)
                ->save(ROOTPATH . 'public/assets/team_pic/50x50/' . $newName);
                
            // 30x30
            $imageService->withFile(ROOTPATH . 'public/assets/team_pic/' . $newName)
                ->fit(30, 30)
                ->save(ROOTPATH . 'public/assets/team_pic/30x30/' . $newName);
                
            $data['t_image'] = $newName;
        }
        
        return $this->db->table('lac_team')
            ->where('t_id', $tid)
            ->update($data);
    }

public function getUpcomingMatches($team_id = null, $filter_by_date = null, $topFeeds = null)
{
    // Get team ID from URI if not provided
    if (empty($team_id)) {
        $team_id = service('request')->getUri()->getSegment(2);
    }

    // Validate team ID
    if (empty($team_id)) {
        return [];
    }

    $builder = $this->db->table('lac_match_calendar mc');
    $builder->select('mc.*, lmm.match_status, lr.refreeName, lf.fieldName, lf.fieldLocation, 
                     t.t_name as tName1, t.t_image as timage, 
                     t2.t_name as tName2, t2.t_image as t2image, 
                     L.league_name as lname, L.league_image')
            ->join('lac_match_mapping lmm', 'mc.id = lmm.match_id')
            ->join('lac_fields lf', 'mc.field = lf.id', 'left')
            ->join('lac_team t', 'mc.team_one = t.t_id')
            ->join('lac_team t2', 'mc.team_two = t2.t_id')
            ->join('lac_league L', 'mc.league_id = L.lid')
            ->join('lac_refrees lr', 'mc.referee = lr.refreeId', 'left')
            ->where('lmm.match_status', 0)
            ->groupStart()
                ->where('mc.team_one', $team_id)
                ->orWhere('mc.team_two', $team_id)
            ->groupEnd();

    // Handle date filters
    if (empty($filter_by_date) && empty($topFeeds)) {
        $builder->where('mc.mdate >=', date('Y-m-d'));
    } elseif ($topFeeds == 'activityFeeds') {
        $today = date('Y-m-d', strtotime('-1 days'));
        $tomorrow = date('Y-m-d', strtotime('+2 days'));
        $builder->where('mc.mdate >', $today)
               ->where('mc.mdate <', $tomorrow);
    }

    $builder->orderBy('mc.id', 'DESC');

    return $builder->get()->getResult();
}
	public function orgUpcomingMatches($lid = 0)
{
    $new_d = date("Y-m-d");

    $builder = $this->db->table('lac_match_calendar mc');
    $builder->select('mc.*, lmm.match_status, lr.refreeName, lf.fieldName, lf.fieldLocation, 
                      t.t_name as tName1, t.t_image as timage, 
                      t2.t_name as tName2, t2.t_image as t2image, 
                      L.league_name as lname, L.league_image');
    $builder->join('lac_match_mapping lmm', 'mc.id = lmm.match_id', 'inner');
    $builder->join('lac_refrees lr', 'mc.referee = lr.refreeId', 'left');
    $builder->join('lac_fields lf', 'mc.field = lf.id', 'inner');
    $builder->join('lac_team t', 'mc.team_one = t.t_id', 'inner');
    $builder->join('lac_team t2', 'mc.team_two = t2.t_id', 'inner');
    $builder->join('lac_league L', 'mc.league_id = L.lid', 'inner');
    $builder->where('lmm.match_status', 0);
    $builder->where('mc.league_id', $lid);
    $builder->where('mc.mdate >=', $new_d);
    $builder->orderBy('mc.id', 'DESC');

    $query = $builder->get();
    return $query->getResult();
}


	public function allNewSchedules($lid = 0)
{
    $builder = $this->db->table('lac_match_calendar mc');
    $builder->select('mc.*, lmm.match_status, lr.refreeName, lf.fieldName, lf.fieldLocation, t.t_name as tName1, t.t_image as timage, t2.t_name as tName2, t2.t_image as t2image, L.league_name as lname, L.league_image');
    
    $builder->join('lac_match_mapping lmm', 'mc.id = lmm.match_id');
    $builder->join('lac_refrees lr', 'mc.referee = lr.refreeId', 'left');
    $builder->join('lac_fields lf', 'mc.field = lf.id');
    $builder->join('lac_team t', 'mc.team_one = t.t_id');
    $builder->join('lac_team t2', 'mc.team_two = t2.t_id');
    $builder->join('lac_league L', 'mc.league_id = L.lid');
    
    $builder->where('lmm.match_status', 0);
    $builder->where('mc.league_id', $lid);
    $builder->orderBy('mc.id', 'DESC');

    return $builder->get()->getResult();
}




	/* *********************************************************
	 * function name: matchSchedules
	 * purpose : find all match Schedules, dates, results, venues
	 * ****************************************************  */

	


	public function getMatchSchedules($team_id = null)
{
    // Get team ID from URI if not provided
    if (empty($team_id)) {
        $team_id = service('request')->getUri()->getSegment(2);
    }

    // Validate team ID
    if (empty($team_id)) {
        return [];
    }

    $builder = $this->db->table('lac_match_calendar mc');
    $builder->select('mc.*, lmm.match_status, lr.refreeName, lf.fieldName, lf.fieldLocation, 
                     t.t_name as tName1, t.t_image as timage, 
                     t2.t_name as tName2, t2.t_image as t2image, 
                     L.league_name as lname')
            ->join('lac_match_mapping lmm', 'mc.id = lmm.match_id')
            ->join('lac_refrees lr', 'mc.referee = lr.refreeId')
            ->join('lac_fields lf', 'mc.field = lf.id')
            ->join('lac_team t', 'mc.team_one = t.t_id')
            ->join('lac_team t2', 'mc.team_two = t2.t_id')
            ->join('lac_league L', 'mc.league_id = L.lid')
            ->groupStart()
                ->where('mc.team_one', $team_id)
                ->orWhere('mc.team_two', $team_id)
            ->groupEnd()
            ->orderBy('mc.id', 'DESC');

    return $builder->get()->getResult();
}

public function complatedSchedules($tid = 0)
{
    $builder = $this->db->table('lac_match_calendar mc');
    $builder->select('mc.*, lr.*, lmm.match_status, t.t_name as f_team, t.t_image as f_image, t2.t_name as s_team, t2.t_image as s_image, L.league_name, L.league_image, lf.fieldName, lf.fieldLocation');
    $builder->join('lac_match_mapping lmm', 'mc.id = lmm.match_id');
    $builder->join('lac_refrees lr', 'mc.referee = lr.refreeId');
    $builder->join('lac_fields lf', 'mc.field = lf.id');
    $builder->join('lac_team t', 'mc.team_one = t.t_id');
    $builder->join('lac_team t2', 'mc.team_two = t2.t_id');
    $builder->join('lac_league L', 'mc.league_id = L.lid');

    // CI4 expects whereIn to receive an array, so ensure $tid is array
    if (!is_array($tid)) {
        $tid = [$tid];
    }
    $builder->groupStart()
            ->whereIn('mc.team_one', $tid)
            ->orWhereIn('mc.team_two', $tid)
            ->groupEnd();

    $builder->where('lmm.match_status', 1);
    $builder->orderBy('mc.id', 'DESC');

    return $builder->get()->getResult();
}


	public function complatedSchedulesORG($lid = 0)
{
    $builder = $this->db->table('lac_match_calendar mc');
    $builder->select('mc.*, lr.*, lmm.match_status, t.t_name as f_team, t.t_image as f_image, t2.t_name as s_team, t2.t_image as s_image, L.league_name, L.league_image, lf.fieldName, lf.fieldLocation');
    $builder->join('lac_match_mapping lmm', 'mc.id = lmm.match_id');
    $builder->join('lac_refrees lr', 'mc.referee = lr.refreeId');
    $builder->join('lac_fields lf', 'mc.field = lf.id');
    $builder->join('lac_team t', 'mc.team_one = t.t_id');
    $builder->join('lac_team t2', 'mc.team_two = t2.t_id');
    $builder->join('lac_league L', 'mc.league_id = L.lid');
    $builder->where('mc.league_id', $lid);
    $builder->where('lmm.match_status', 1);
    $builder->orderBy('mc.id', 'DESC');

    return $builder->get()->getResult();
}


	/* *************************************************************
	 * function name: relatedleagues
	 * purpose:  find all related leagues name associated with current team
	 * *********************************************************** */

	function relatedleagues()
	{
		$tId = $this->uri->segment(2);
		$this->db->distinct();
		$this->db->select('L.*,Lm.disable_status, lc.type as competition_type,lcs.sportName,lg.gameType');
		$this->db->from('lac_league as L');
		$this->db->join('lac_league_team_mapping as Lm', 'L.lid=Lm.leagueId');
		$this->db->join('lac_leaguestep as ls', 'L.lid=ls.leagueId');
		$this->db->join('lac_competition as lc', 'ls.competition=lc.id');
		$this->db->join('lac_sports as lcs', 'L.sportId=lcs.sportId');
		$this->db->join('lac_gametype as lg', 'L.gameTypeId=lg.gameTypeId');
		$this->db->where('Lm.teamId', $tId);
		$this->db->where('Lm.status', '1');
		$data = $this->db->get()->result();
		return $data;
	}
	public function getRelatedLeagues($team_id)
{
    $builder = $this->db->table('lac_league L');
    $builder->distinct()
            ->select('L.*, Lm.disable_status, lc.type as competition_type, lcs.sportName, lg.gameType, ls.competition')
            ->join('lac_league_team_mapping Lm', 'L.lid = Lm.leagueId')
            ->join('lac_leaguestep ls', 'L.lid = ls.leagueId')
            ->join('lac_competition lc', 'ls.competition = lc.id')
            ->join('lac_sports lcs', 'L.sportId = lcs.sportId')
            ->join('lac_gametype lg', 'L.gameTypeId = lg.gameTypeId')
            ->where('Lm.teamId', $team_id)
            ->where('Lm.status', '1');
    
    return $builder->get()->getResult();
}
	/* ***********************************************************
	 * function name: userTeams
	 * purpose: captain or organizer can see their teams setting and lineup only for other  
	 * ********************************************************** */
	function userTeams($userId)
	{
		$res = $this->db->get_where('lac_team', array('t_uid' => $userId))->result();
		return $res;
	}

public function getUserRole($team_id, $user_id)
{
    $builder = $this->db->table('user_relationships');
    $result = $builder->select('user_role')  // Changed to match your column name
                     ->where('item_id', $team_id)  // Using item_id for team_id
                     ->where('user_id', $user_id)
                     ->where('item_type', 'team')  // Assuming you need to filter by type
                     ->get()
                     ->getRow();
    
    return $result ? $result->user_role : null;
}

public function getFollowStatus($team_id, $user_id)
{
    $builder = $this->db->table('lac_followers');
    $result = $builder->select('status')
                     ->where('team_id', $team_id)
                     ->where('user_id', $user_id)
                     ->get()
                     ->getRow();
    
    return $result ? ($result->status == 1) : false;
}

	/* **********************************************************
	 * function name :currentleagueteam
	 * purpose :find the current team and current league on player profile page
	 * ******************************************************** */

	function currentleagueteam()
	{
		$pId = $this->uri->segment(2);
		$this->db->select('t.t_name,l.league_name');
		$this->db->from('lac_players as p');
		$this->db->join('lac_team as t', 't.t_id=p.teamId');
		$this->db->join('lac_league_team_mapping as ltm', 'ltm.teamId=t.t_id');
		$this->db->join('lac_league as l', 'l.lid = ltm.leagueId');
		$this->db->where('p.playerId', $pId);
		$this->db->where('ltm.Status', 'Active');
		return $this->db->get()->row();
	}

	/* **********************************************************
	 * function name:playerInfo
	 * player record on mouse over
	 * ************************************************** */
	function playerInfo($playerId, $f = '')
	{
		$this->db->select('U.image,pr.*,P.*');
		$this->db->join('lac_players as P ', ' P.playerId=pr.playerId');
		$this->db->join('user as U', 'P.uId= U.u_id');
		$this->db->where('P.playerId', $playerId);
		$result = $this->db->get('lac_player_record pr');

		if ($f) {
			return $result->row($f);
		}
		return $result->row();
	}
	public function getJoinStatus($tid, $uid)
{
    // Fetch user by $uid
    $user = $this->db->table('user')
        ->where('u_id', $uid)
        ->get()
        ->getRow();

    if ($user && $user->u_id && $user->u_roles === 'Captain') {
        return $this->db->table('lac_join_request as tr')
            ->select('u.u_id, u.name, u.image, u.desc')
            ->join('user as u', 'u.u_id = tr.req_from')
            ->where([
                'tr.req_to' => $uid,
                'tr.status' => 'Pending'
            ])
            ->get()
            ->getResult();
    }

    return [];
}

	/* ********************************************************************
   * * Function name  : get_follow_status
   * * Developed By   : Rahul Kumar Shrivastava
   * * Purpose        : this function used for get team followers status
   * * Used Controller: team/team_detail
   * * Date           : 30-Jan-2015
   * * Comapany       : Rensoft technosys Pvt. Ltd.
   * *************************************************************** */
	function get_follow_status()
	{
		$uri = $this->uri->segment(2);
		$uid = $this->session->userdata('u_id');
		$ip = $this->input->ip_address();
		if ($uid) {
			$status = $this->db->select('status')
				->get_where('lac_followers', array('team_id' => $uri, 'user_id' => $uid))->row_array();
			return $status;
		} else {
			$status = $this->db->select('status')
				->get_where('lac_followers', array('team_id' => $uri, 'ip_id' => $ip))->row_array();
			return $status;
		}
	}
	/* ********************************************************************
   * * Function name : acceptRejectPlayer
   * * Developed By  : Rahul kumar shrivastava
   * * Purpose       : This function is used to accept/reject  player
   * * used Model    : 
   * * Date          : 26 march 2015
   * * Comapany      : Rensoft technosys Pvt. Ltd.
   * ******************************************************************** */
	function acceptRejectPlayer($action, $requserid, $teamid)
	{
		$tid = ($this->input->post('tid')) ? $this->input->post('tid') : $teamid;
		$status = ($this->input->post('status')) ? $this->input->post('status') : $action;
		$uid = $this->session->userdata('u_id');
		$pid = ($this->input->post('pid')) ? $this->input->post('pid') : $requserid;
		$nword =  ($status == 0) ? 'your request is rejected.' : 'your request is accepted.';
		$sword =  ($status == 0) ? 'Su solicitud es rechazada.' : 'Su solicitud es aceptada.';

		$notifData = array('sendFrom' => $uid, 'sendTo' => $pid, 'n_content' => $nword, 's_content' => $sword, 'ndate' => date('Y-m-d H:i:s'), 'status' => '0');

		if ($status == 0) {
			$this->db->where(array('uid' => $pid, 'teamId' => $tid))->delete('lac_players');
			$this->db->set('status', 'Reject')->where(array('req_from' => $pid, 'req_to' => $uid))->update('lac_join_request');
			$this->notification($notifData);

			// Push Notification work start by shambhu
			$notifiReciever = $this->db->where('u_id', $pid)->get('user')->row();
			if (!empty($notifiReciever->device_token)) {
				 
				app_send_push_notification($notifiReciever->device_token, $notifiReciever->device_type, $notifData, 'Alert', [], "Alert",$notifiReciever->u_id,$notifiReciever->u_lang);
			}
			// Push Notification work end by shambhu
		} else {
			$user = $this->db->select('name, u_email')->from('user')->where('u_id', $pid)->get()->row();
			$cdate = date('Y-m-d H:i:s');
			$data = array('uid' => $pid, 'teamId' => $tid, 'pname' => $user->name, 'pemail' => $user->u_email, 'created' => $cdate, 'pstatus' => 'Active');
			$config = array(
				'field' => 'uri',
				'title' => 'pname',
				'table' => 'lac_players',
				'id' => 'playerId',
			);
			$this->load->library('slug', $config);
			$data['uri'] = $this->slug->create_uri($data);
			$this->db->insert('lac_players', $data);
			$this->db->set('u_roles', 'Player')->where('u_id', $pid)->update('user');
			$this->db->set('status', 'Accept')->where(array('req_from' => $pid, 'req_to' => $uid))->update('lac_join_request');
			$this->notification($notifData);

			// Push Notification work start by shambhu 
			$notifiReciever = $this->db->where('u_id', $pid)->get('user')->row();
			if (!empty($notifiReciever->device_token)) {
				 
				app_send_push_notification($notifiReciever->device_token, $notifiReciever->device_type, $notifData, 'Alert', [], "Alert",$notifiReciever->u_id,$notifiReciever->u_lang);
			}
			// Push Notification work end by shambhu
		}
		return $this->getTeamPlayers($uid, $teamid);
	}

	/* ********************************************************************
   * * Function name : getTeamPlayers
   * * Developed By  : Rahul kumar shrivastava
   * * Purpose       : This function is used to get team all players
   * * used Model    : 
   * * Date          : 26 march 2015 
   * * Comapany      : Rensoft technosys Pvt. Ltd.
   * ******************************************************************** */

	

public function getTeamPlayers($team_id)
{
    $builder = $this->db->table('lac_players P');
    $builder->select('P.playerId, P.pname, P.schedule_status, U.image')
            ->join('user U', 'U.u_id = P.uid', 'left')
            ->where('P.teamId', $team_id)
            ->where('P.pstatus', 'Active');
    
    return $builder->get()->getResult();
}

public function getJoinRequest()
{
    $session = session();

    if ($session->get('u_id') && $session->get('u_roles') == 'Captain') {
        $uid = $session->get('u_id');

        return $this->db->table('lac_join_request tr')
            ->select('u.u_id, u.name, u.image, u.desc')
            ->join('user u', 'u.u_id = tr.req_from')
            ->where([
                'tr.req_to' => $uid,
                'tr.status' => 'Pending'
            ])
            ->get()
            ->getResult();
    }

    return [];
}

/* ********************************************************************
   * * Function name : acceptRejectInvitePlayer
   * * Developed By  : Rahul kumar shrivastava
   * * Purpose       : This function is used to accept/reject invitation by players
   * * used Model    : 
   * * Date          : 31 march 2015 
   * * Comapany      : Rensoft technosys Pvt. Ltd.
   * ******************************************************************** */
	/////////////////////////////// this function is used for accept reject action button in notification pop up
	function acceptRejectInvitePlayer($action=null, $requserid=null, $teamid=null, $nid=null, $join_id=null, $req_id=null, $reqfor=null, $uid=null)
	{

		$uid = $this->session->userdata('u_id') ? $this->session->userdata('u_id') : $uid;
		$joinData 	=	'';
		$nword 		=	$sword =	'';
		if ($reqfor == 'invite player' || 'join team') {
			$sender = $requserid;
			$receiver = $uid;
		} else {
			$sender = $requserid;
			$receiver = $uid;
		}
		if ($action == 1) {
			$nword = $sword = $teamid;
			if ($reqfor == 'join team') {
				$trole = 'to team';
			} else
				$trole = 'team';
			$this->db->set('pstatus', 'Active')->where(array('teamId' => $teamid, 'playerId' => $req_id))->update('lac_players');
			$this->db->set('status', 'Accept')->where(array('req_to' => $receiver, 'req_from' => $sender,  'status' => 'Pending', 'j_id' => $join_id))->update('lac_join_request');
			$this->db->set(array('action' => '2', 'teamid' => $teamid))->where(array('nid' => $nid))->update('lac_notification');
			///////////

			if($nid){
				$notifiReciever = $this->db->where('u_id', $uid)->get('user')->row();
				if(!empty($notifiReciever->device_token)){ 
					$updatedNotifData = $this->db->where('nid', $nid)->get('lac_notification')->row();
					app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$updatedNotifData,'Alert',[],"Alert",$notifiReciever->u_id,$notifiReciever->u_lang);
				}
			}


			//$msg = "Team captain username received your acceptance to join Team name team.";
			//$notifyconcent = array('sendFrom' => $uid, 'sendTo' => $requserid, 'n_content' => $msg,  'reqfor' => $trole, 'action'=>'2', 'ndate' => date('Y-m-d H:i:s'), 'status'=>'0');
			//$this->db->insert('lac_notification', $notifyconcent);
			///////////
		}
		if ($action == 0) {
			$this->db->where(array('teamId' => $teamid, 'playerId' => $req_id, 'pstatus' => 'Pending'))->delete('lac_players');
			$this->db->set('status', 'Reject')->where(array('req_to' => $receiver, 'req_from' => $sender,  'status' => 'Pending', 'j_id' => $join_id))->update('lac_join_request');
			$nword = 'Your request is rejected .';
			$sword = 'Su solicitud es rechazada.';

			$teamid = $teamid;
			if ($reqfor == 'join team') {
				$trole = 'to team';
			} else
				$trole = 'team';
			$this->db->set(array('action' => '2', 'teamid' => $teamid, 'n_content' => $nword, 's_content' => $sword))->where(array('nid' => $nid))->update('lac_notification');
			///////////

			if($nid){
				$notifiReciever = $this->db->where('u_id', $uid)->get('user')->row();
				if(!empty($notifiReciever->device_token)){ 
					$updatedNotifData = $this->db->where('nid', $nid)->get('lac_notification')->row();
					app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$updatedNotifData,'Alert',[],"Alert",$notifiReciever->u_id,$notifiReciever->u_lang);
				}
			}


			//$msg = "Team captain username received your Rejection to join Team name team.";
			//$notifyconcent = array('sendFrom' => $requserid, 'sendTo' => $uid, 'n_content' => $msg, 'reqfor' => $trole, 'action'=>'2', 'ndate' => date('Y-m-d H:i:s'), 'status'=>'0');
			//$this->db->insert('lac_notification', $notifyconcent);
			///////////
		}

		$notifData = array('sendFrom' => $uid, 'sendTo' => $requserid, 'n_content' => $nword, 's_content' => $sword, 'reqfor' => $trole, 'teamid' => $teamid, 'ndate' => date('Y-m-d H:i:s'), 'status' => '0', 'action' => 0);
		$Notificationinsertid = $this->notification($notifData);

		// Push Notification work start by shambhu 
		$notifiReciever = $this->db->where('u_id', $requserid)->get('user')->row();
		if (!empty($notifiReciever->device_token)) {
			 $updatedNotifData = $this->db->where('nid', $Notificationinsertid)->get('lac_notification')->row();
			app_send_push_notification($notifiReciever->device_token, $notifiReciever->device_type, $updatedNotifData, 'Alert', [], "Alert",$notifiReciever->u_id,$notifiReciever->u_lang);
		}
		// Push Notification work end by shambhu
	}


	function getLineupTeamInfo()
	{
		$mid = $this->input->post('mid');
		$this->db->select('mc.mdate, mc.mtime ,t.t_name as tName1,t.t_image as timage, t2.t_name as tName2 ,t2.t_image as t2image, L.league_name as lname');
		$this->db->from('lac_match_calendar as mc');
		$this->db->join('lac_team as t', 'mc.team_one = t.t_id');
		$this->db->join('lac_team as t2', 'mc.team_two = t2.t_id');
		$this->db->join('lac_league as L', 'mc.league_id = L.lid');
		$this->db->where_in('mc.id', $mid);
		$res = $this->db->get()->row();
		return $res;
	}

	function insert_team_fb()
	{
		$team = $this->session->userdata('form_data_fb');
		$team_file = $this->session->userdata('form_file_name');
		extract($team);
		$uid = $this->session->userdata('u_id');
		$selectQuery = $this->db->get_where('lac_team', array('t_uId' => $uid, 't_name' => $teamName))->row();
		$config['upload_path'] = getcwd() . '/assets/team_pic/';
		$config['allowed_types'] = 'gif|jpg|png|jpeg';
		$this->upload->initialize($config);
		if (count($selectQuery) < 1) {
			if ($role == 'geo') {
				$lat_lan	 =	json_decode($this->session->userdata('current_address'), true);
				$lat 		 = 	isset($lat_lan['geoplugin_latitude']) ? $lat_lan['geoplugin_latitude'] : 0;
				$lon 		 = 	isset($lat_lan['geoplugin_longitude']) ? $lat_lan['geoplugin_longitude'] : 0;
				$teamcountry =	isset($lat_lan['geoplugin_countryName']) ? $lat_lan['geoplugin_countryName'] : '';
				$teamstate	 =	isset($lat_lan['geoplugin_regionName']) ? $lat_lan['geoplugin_regionName'] : '';
				$teamcity	 =	isset($lat_lan['geoplugin_city']) ? $lat_lan['geoplugin_city'] : '';
			} else {
				$lll = explode(',', $address_gaje);
				$teamcity = $lll[0];
				$teamstate = $lll[1];
				$teamcountry = $lll[2];
				$this->db->select('*, cities.latitude as c_lat, cities.longitude as c_lon');
				$this->db->from('cities');
				$this->db->join('states', 'states.stateId = cities.stateId');
				$this->db->join('countries', 'countries.countryId = states.countryId');
				$this->db->where('cities.cityName', $teamcity);
				$this->db->where('states.stateName', trim($teamstate));
				$this->db->where('countries.countryName', trim($teamcountry));
				$result = $this->db->get()->row();
				$lat = $result->c_lat;
				$lon = $result->c_lon;
			}
			$team_data = array('t_name' => $teamName, 't_image' => $team_file, 't_sport' => $teamSport, 't_desc' => $desc, 't_status' => '1', 't_insertedTime' => time(), 't_uId' => $uid, 't_role' => 'Captain', 't_city' => $teamcity, 't_state' => $teamstate, 't_country' => $teamcountry, 'lat' => $lat, 'lon' => $lon, 'team_add' => $address_gaje);
			$config = array(
				'field' => 'uri',
				'title' => 't_name',
				'table' => 'lac_team',
				'id' => 't_id',
			);
			$this->load->library('slug', $config);
			$team_data['uri'] = $this->slug->create_uri($team_data);
			$this->db->insert('lac_team', $team_data);

			$tid = $this->db->insert_id();
			$res['id'] = $tid;

			/**Insert player as captain by robin start***/
			$res1 = $this->db->get_where('user', array('u_id' =>  $uid))->row();
			$name = $res1->name;
			$email = $res1->u_email;
			$player_data	 =  array('uid' => $uid, 'teamId' => $tid, 'pname' => $name, 'pemail' => $email, 'pstatus' => 'Active', 'schedule_status' => '1');
			//print_r($player_data);
			$this->db->insert('lac_players', $player_data);
			/**Insert player as captain by robin end***/



			// FOR Organization team mapping
			$orgId = $this->db->get_where('lac_organization', array('uid' => $uid))->row();
			if ($orgId) {
				$data = array('org_id' => $orgId->oid, 'team_id' => $tid, 'status' => 'Register');
				$this->db->insert('lac_organization_team_map', $data);
				if (!$this->session->userdata('u_roles') == 'Organizer') {
					$this->db->where('u_id', $uid);
					$this->db->update('user', array('u_roles' => 'Captain'));
					$this->db->where('uid', $uid);
					$this->db->delete('lac_players');
				}
			}
			$res['t']	 = 	0;
		} else {
			$res['t']	=	1;
		}
		return $res;
	}
	function get_team_id($uri)
	{
		$this->db->select('t_id');
		$this->db->from('lac_team');
		$this->db->where('uri', $uri);
		$result = $this->db->get()->result_array();
		return $result[0]['t_id'];
	}
	// In your TeamModel
function updateTeamSetting($team_id, $tdata)
{
    $builder = $this->db->table('lac_team');
    $builder->where('t_id', $team_id);
    return $builder->update($tdata);
}

public function getPlayerById($player_id,$team_id)
{
    $builder = $this->db->table('lac_players');
    $builder->where('teamId', $team_id);
    $builder->where('pstatus', 'Active');
    $builder->where('playerId', $player_id);
    return $builder->get()->getRow();
}
	function updateTeamLocation($team_id)
	{
		$teamcountry 	= 	$this->input->post('teamcountry');
		$teamstate  	= 	$this->input->post('teamstate');
		$teamcity 		= 	$this->input->post('teamcity');
		$address 		= 	$this->input->post('address_gaje');
		$latitude 		= 	$this->input->post('latitude');
		$longitude 		= 	$this->input->post('longitude');
		$data 		= 	array(
			't_city'	=>	$teamcountry,
			't_state'	=>	$teamstate,
			't_country'	=>	$teamcity,
			'team_add'	=>	$address,
			'lat'		=>	$latitude,
			'lon'		=>	$longitude,
		);
		$this->db->where('t_id', $team_id);
		$this->db->update('lac_team', $data);
		echo 1;
		die;
	}
	public function upload_team_image($file)
	{
		$config['upload_path'] = getcwd() . '/assets/team_pic/';
		$config['allowed_types'] = 'gif|jpg|png|jpeg';
		$this->upload->initialize($config);
		$image = $file['teamLogo']['name'];
		if ($image) {
			$this->load->library('image_lib');
			//$image = time() . $file['teamLogo']['name'];
			$image =  str_replace(" ","_",time() . $file['teamLogo']['name']);

			if ($this->do_upload($image) == 1) {
				$config['image_library'] = 'gd2';
				$config['source_image']	= getcwd() . '/assets/team_pic/' . $image;
				$config['create_thumb'] = TRUE;
				$config['thumb_marker'] = '';
				$config['maintain_ratio'] = TRUE;
				$config['width'] = 250;
				$config['height'] = 200;
				$config['new_image'] = getcwd() . '/assets/team_pic/250x200/' . $image;
				$this->image_lib->initialize($config);
				$this->image_lib->resize();
				$this->image_lib->clear();
				$config1['image_library'] = 'gd2';
				$config1['source_image']	= getcwd() . '/assets/team_pic/' . $image;
				$config1['create_thumb'] = TRUE;
				$config1['thumb_marker'] = '';
				$config1['maintain_ratio'] = TRUE;
				$config1['width'] = 355;
				$config1['height'] = 170;
				$config1['new_image'] = getcwd() . '/assets/team_pic/355x170/' . $image;
				$this->image_lib->initialize($config1);
				$this->image_lib->resize();
				$this->image_lib->clear();
				$config2['image_library'] = 'gd2';
				$config2['source_image']	= getcwd() . '/assets/team_pic/' . $image;
				$config2['create_thumb'] = TRUE;
				$config2['thumb_marker'] = '';
				$config2['maintain_ratio'] = TRUE;
				$config2['width'] = 50;
				$config2['height'] = 50;
				$config2['new_image'] = getcwd() . '/assets/team_pic/50x50/' . $image;
				$this->image_lib->initialize($config2);
				$this->image_lib->resize();
				$this->image_lib->clear();
				$config3['image_library'] = 'gd2';
				$config3['source_image']	= getcwd() . '/assets/team_pic/' . $image;
				$config3['create_thumb'] = TRUE;
				$config3['thumb_marker'] = '';
				$config3['maintain_ratio'] = TRUE;
				$config3['width'] = 30;
				$config3['height'] = 30;
				$config3['new_image'] = getcwd() . '/assets/team_pic/30x30/' . $image;
				$this->image_lib->initialize($config3);
				$this->image_lib->resize();
				$this->image_lib->clear();
			}
		} else {
			$image = '';
		}
		return $image;
	}

	public function upcomingMatches($tid = "", $filter_by_date = "", $topFeeds = '')
{
    if ($tid == "") {
        $tid = $this->request->uri->getSegment(2); // CI4 equivalent of $this->uri->segment(2)
    }

    $builder = $this->db->table('lac_match_calendar mc');
    $builder->select('mc.*, lmm.match_status, lr.refreeName, lf.fieldName, lf.fieldLocation, 
                      t.t_name as tName1, t.t_image as timage, 
                      t2.t_name as tName2, t2.t_image as t2image, 
                      L.league_name as lname, L.league_image');
    $builder->join('lac_match_mapping lmm', 'mc.id = lmm.match_id', 'inner');
    $builder->join('lac_refrees lr', 'mc.referee = lr.refreeId', 'left');
    $builder->join('lac_fields lf', 'mc.field = lf.id', 'inner');
    $builder->join('lac_team t', 'mc.team_one = t.t_id', 'inner');
    $builder->join('lac_team t2', 'mc.team_two = t2.t_id', 'inner');
    $builder->join('lac_league L', 'mc.league_id = L.lid', 'inner');
    $builder->where('lmm.match_status', 0);

    // Filter by team
    $tidArray = explode(',', $tid); // Convert CSV string to array
    $builder->groupStart();
    $builder->whereIn('mc.team_one', $tidArray);
    $builder->orWhereIn('mc.team_two', $tidArray);
    $builder->groupEnd();

    // Date filter
    if ($filter_by_date == "") {
        $new_d = date("Y-m-d");
        $builder->where('mc.mdate >=', $new_d);
    }

    if ($topFeeds == 'activityFeeds') {
        $today = date("Y-m-d", strtotime('-1 days'));
        $tomorrow = date("Y-m-d", strtotime('+2 days'));
        $builder->where('mc.mdate >', $today);
        $builder->where('mc.mdate <', $tomorrow);
    }

    $builder->orderBy('mc.id', 'DESC');

    $query = $builder->get();
    return $query->getResult(); // returns objects, use getResultArray() for arrays
}


	function leagueUpcomingMatches($tid = "", $league_id = "")
	{
		if ($tid == "") {
			$tid = $this->uri->segment(2);
		}
		$new_d			=	date("Y-m-d");
		$date_filter 	=	"AND mc.mdate >= '$new_d'";
		$query = "SELECT `mc`.*, `lmm`.`match_status`, `lr`.`refreeName`, `lf`.`fieldName`,`lf`.`fieldLocation`, `t`.`t_name` as tName1, `t`.`t_image` as timage, `t2`.`t_name` as tName2, `t2`.`t_image` as t2image, `L`.`league_name` as lname FROM (`lac_match_calendar` as mc) JOIN `lac_match_mapping` as lmm ON `mc`.`id`=`lmm`.`match_id` JOIN `lac_refrees` as lr ON `mc`.`referee`=`lr`.`refreeId` JOIN `lac_fields` as lf ON `mc`.`field`=`lf`.`id` JOIN `lac_team` as t ON `mc`.`team_one` = `t`.`t_id` JOIN `lac_team` as t2 ON `mc`.`team_two` = `t2`.`t_id` JOIN `lac_league` as L ON `mc`.`league_id` = `L`.`lid` WHERE mc.league_id = '$league_id'   AND (`lmm`.`match_status` = 0 AND (mc.team_one IN ($tid) OR mc.team_two IN ($tid))) $date_filter ORDER BY mc.id DESC";
		$data = $this->db->query($query)->result();
		return $data;
	}

	function leagueMatchSchedules($tid = "", $league_id = "")
	{
		if ($tid == "") { 
			$tid = $this->uri->segment(2);
		}

		$query = "SELECT `mc`.*, `lmm`.`match_status`, `lr`.`refreeName`, `lf`.`fieldName`,`lf`.`fieldLocation`, `t`.`t_name` as tName1, `t`.`t_image` as timage, `t2`.`t_name` as tName2, `t2`.`t_image` as t2image, `L`.`league_name` as lname FROM (`lac_match_calendar` as mc) JOIN `lac_match_mapping` as lmm ON `mc`.`id`=`lmm`.`match_id` JOIN `lac_refrees` as lr ON `mc`.`referee`=`lr`.`refreeId` JOIN `lac_fields` as lf ON `mc`.`field`=`lf`.`id` JOIN `lac_team` as t ON `mc`.`team_one` = `t`.`t_id` JOIN `lac_team` as t2 ON `mc`.`team_two` = `t2`.`t_id` JOIN `lac_league` as L ON `mc`.`league_id` = `L`.`lid` WHERE `mc`.`league_id` = '$league_id' AND (mc.team_one IN ($tid) OR mc.team_two IN ($tid)) ORDER BY mc.id DESC";
		$data = $this->db->query($query)->result();
		return $data;
		
	}
	public function invite_team_for_registeration($user_id = 0, $user_role = '', $email = '', $league_id = 0, $ulang = null)
{
    // Set user & role from parameters or session
    if ($user_id > 0) {
        $uid      = $user_id;
        $role     = $user_role;
        $email    = $email;
        $leagueId = $league_id;
    } else {
        $session  = session();
        $uid      = $session->get('u_id');
        $role     = $session->get('u_roles');
        $email    = $this->request->getPost('email');
        $leagueId = $this->request->getPost('leagueId');
    }

    // Get current user data
    $tuser = $this->db->table('user')
        ->select('u_email, name, u_lang')
        ->where('u_id', $uid)
        ->get()
        ->getRow();

    if (!$tuser) {
        return 0; // user not found
    }

    $cemail = $tuser->u_email;
    $cname  = $tuser->name;
    $lang   = $ulang ? $ulang : session()->get('lang');

    // Get league name if leagueId exists
    $leagueName = '';
    if ($leagueId) {
        $leagueRow = $this->db->table('lac_league')
            ->select('league_name')
            ->where('lid', $leagueId)
            ->get()
            ->getRow();

        if ($leagueRow) {
            $leagueName = $leagueRow->league_name;
        }
    }

    // Generate invite link
    $link = base_url("league/invite_link_update?pemail=" . base64_encode($email) . "&leagueId=" . base64_encode($leagueId));
    $link .= $uid ? "&uid=" . base64_encode($uid) : '';
    $link .= $role ? "&role=" . base64_encode($role) : '';
    $link .= $cemail ? "&from=" . base64_encode($cemail) : '';
    $link .= $cname ? "&cname=" . base64_encode($cname) : '';
    $link .= $lang ? "&lang=" . base64_encode($lang) : '';

    // Prepare email data
    $data['udata'] = [
        'uname' => 'User',
        'from'  => $email,
        'link'  => $link,
        'type'  => 'league',
        'tname' => $leagueName
    ];

    $subject = lang('Player_Invitation_From_Canchita');
    $message = view('includes/pinviteEmailTpl', $data);

    // Send emails
    $this->site_model->sendMail($email, $subject, $message);
    // $this->site_model->sendMail($email, $subject, $message);

    return 1;
}


	public function acceptRejectFollowRequest($action, $requserid, $uid, $not_id)
	{
		if ($action == 1) {
			$this->db->where('nid', $not_id);
			$this->db->update('lac_notification', array('status' => '1', 'action' => '2'));

			$this->db->where('nid', $not_id);
			$followdata = $this->db->get('lac_notification')->row();

			$nword = 'Your followig request accepted..';
			$sword = 'su solicitud de seguimiento aceptada...';
			$notifData = array('sendFrom' => $followdata->sendTo, 'sendTo' => $followdata->sendFrom, 'n_content' => $nword, 's_content' => $sword, 'reqfor' => 'follow accept',   'ndate' => date('Y-m-d H:i:s'), 'status' => '0', 'action' => '0');
			$status = 1;
		}
		if ($action == 0) {
			$this->db->where('nid', $not_id);
			$this->db->update('lac_notification', array('status' => '0', 'action' => '0'));

			$this->db->where('nid', $not_id);
			$followdata = $this->db->get('lac_notification')->row();

			$nword = 'Your following request rejected..';
			$sword = 'Su siguiente solicitud rechazada...';
			$notifData = array('sendFrom' => $followdata->sendTo, 'sendTo' => $followdata->sendFrom, 'n_content' => $nword, 's_content' => $sword, 'reqfor' => 'follow reject',   'ndate' => date('Y-m-d H:i:s'), 'status' => '0', 'action' => '0');
			$status = 0;
		}
		// Push Notification work start by shambhu 
		$notifiReciever = $this->db->where('u_id', $followdata->sendFrom)->get('user')->row();
		if (!empty($notifiReciever->device_token)) {
			 
			app_send_push_notification($notifiReciever->device_token, $notifiReciever->device_type, $notifData, 'Alert', [], "Alert",$notifiReciever->u_id,$notifiReciever->u_lang);
		}
		// Push Notification work end by shambhu


		$this->db->insert('lac_notification', $notifData);
		$this->db->where('team_id', $followdata->teamId);
		$this->db->where('user_id', $followdata->sendFrom);
		$this->db->update('lac_followers', array('status' => $status));
	}

	public function notification($not = [])
{
    if (!empty($not)) {
        $this->db->table('lac_notification')->insert($not);
        return $this->db->insertID(); // CI4 way to get last insert id
    }
    return false;
}


	public function get_team_posts($itemID = 0, $type = 0)
{
    $builder = $this->db->table('lac_post p');

    if ($type == 1) {
        $builder->select('p.*, u.name as sender_name, u.image, t.t_image, t.t_name');
        $builder->join('user u', 'u.u_id = p.user_id', 'left');
        $builder->join('lac_team t', 't.t_id = p.team_id', 'left');
        $builder->where("(post_type = 'onlyme' OR post_type = 'public')");
        $builder->where('p.team_id', $itemID);
        return $builder->get()->getResultArray();

    } elseif ($type == 2) {
        $builder->select('p.*, u.name as sender_name, u.image, l.league_name, l.league_image');
        $builder->join('user u', 'u.u_id = p.user_id', 'left');
        $builder->join('lac_league l', 'l.lid = p.league_id', 'left');
        $builder->where("(post_type = 'onlyme' OR post_type = 'public')");
        $builder->where('p.league_id', $itemID);
        return $builder->get()->getResultArray();
    }

    return [];
}


	public function getActivePlayersCount($team_id)
{
    $builder = $this->db->table('lac_players');
    $builder->where('teamId', $team_id);
    $builder->where('pstatus', 'Active');
    
    return $builder->countAllResults();
}

public function getLeaguesForTeam($team_id)
{
    $builder = $this->db->table('lac_league_team_mapping ltm');
    $builder->select('l.*, ltm.*');
    $builder->join('lac_league l', 'l.lid = ltm.leagueId', 'left');
    $builder->join('lac_leaguestep ls', 'ls.leagueId = l.lid', 'left');
    $builder->where('ltm.teamId', $team_id);
    
    return $builder->get()->getResult();
}


}