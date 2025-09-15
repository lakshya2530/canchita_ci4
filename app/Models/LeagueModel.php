<?php

namespace App\Models;

use CodeIgniter\Model;

class LeagueModel extends Model
{
    protected $table = 'lac_league';
    protected $primaryKey = 'lid';
    protected $allowedFields = [
        'league_name', 'league_image', 'sportId', 'gameTypeId', 'countryId', 
        'stateId', 'cityId', 'league_create_time', 'uId', 'status', 
        'league_role', 'league_add', 'lat', 'lon', 'uri'
    ];
      protected $db;
    protected $uri;
    protected $session;
    protected $request;
    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
        $this->uri = service('uri');
        $this->session = session();
        $this->request = service('request');
    }

    public function getSportDropdownList()
    {
        return $this->db->table('lac_sports')
            ->select('sportId, sportName')
            ->where('sportStatus', 1)
            ->orderBy('sportName', 'ASC')
            ->get()
            ->getResult();
    }

    public function getCountryDropdownList()
    {
        // Implement the method as needed
    }

    public function getStateList()
    {
        // Implement the method as needed
    }

    public function getCityList()
    {
        // Implement the method as needed
    }

    public function getTeamMailByTeamId($id)
    {
        $team = implode(',', $id);
        $query = "SELECT pemail FROM lac_players WHERE teamId IN ($team) UNION
                  SELECT u.u_email FROM lac_team t LEFT JOIN user u ON u.u_id = t.t_uId WHERE t_id IN ($team)";
        return $this->db->query($query)->getResult();
    }

    public function getTeamEmailByTeamId($id)
    {
        return $this->db->table('lac_team t')
            ->select('t.*, u.u_email, u.u_id, u.name')
            ->join('user u', 'u.u_id = t.t_uId', 'left')
            ->whereIn('t.t_id', $id)
            ->get()
            ->getResult();
    }

    public function insertLeague($image = null)
    {
        $data = $this->request->getPost();
        $uid = session()->get('u_id');
        $selectQuery = $this->where(['uid' => $uid, 'league_name' => $data['leagueName']])->first();

        if (!$selectQuery) {
            $leagueData = [
                'league_name' => $data['leagueName'],
                'league_image' => $image,
                'sportId' => $data['leagueSport'],
                'gameTypeId' => $data['leagueGame'],
                'countryId' => $this->spanAccent($data['leagueCountry']),
                'stateId' => $this->spanAccent($data['leagueState']),
                'cityId' => $this->spanAccent($data['leagueCity']),
                'league_create_time' => time(),
                'uId' => $uid,
                'status' => 1,
                'league_role' => 'Organizer',
                'league_add' => $data['address_gaje'],
                'lat' => $data['latitude'],
                'lon' => $data['longitude'],
                'uri' => $this->createSlug($data['leagueName'])
            ];

            $this->insert($leagueData);
            $lid = $this->insertID();

            // Update user role
            $this->db->table('user')->set('u_roles', 'Organizer')->where('u_id', $uid)->update();
            session()->set('u_roles', 'Organizer');

            return [
                'id' => $lid,
                'slug' => $leagueData['uri'],
                't' => 0
            ];
        } else {
            return ['t' => 1];
        }
    }

    public function leagueStatus($refereeId, $matchId)
    {
        $userId = session()->get('u_id');
        $query = $this->db->table('lac_match_calendar')
            ->where('id', $matchId)
            ->where('referee', $refereeId)
            ->get();

        if ($query->getNumRows() > 0) {
            $this->db->table('lac_refrees')
                ->select('ruid')
                ->where('refreeId', $refereeId);
            $q = $this->db->get();

            if ($q->getNumRows() > 0) {
                $result = $q->getRow();
                return ($result->ruid == $userId) ? 'exist' : 'not_exist';
            }
        }
        return false;
    }

    public function getUidByLid($leagueId)
    {
        return $this->db->table('lac_league')
            ->select('uid')
            ->where('lid', $leagueId)
            ->get()
            ->getRow('uid');
    }

    public function doUpload($image, $oldPic = '')
    {
        if ($this->upload->doUpload("leagueImage")) {
            $fileDetail = $this->upload->getData();
            @unlink($fileDetail['file_path'] . $oldPic);
            rename($fileDetail['full_path'], $fileDetail['file_path'] . $image);
            return true;
        }
        return false;
    }

    public function getLeagueData()
    {
        $id = $this->uri->getSegment(2);
        return $this->db->table('lac_league L')
            ->select('L.*, S.sportName, G.gameType')
            ->join('lac_sports S', 'L.sportId = S.sportId')
            ->join('lac_gametype G', 'L.gameTypeId = G.gameTypeId')
            ->where('L.lid', $id)
            ->get()
            ->getRow();
    }

    public function insertStepLeagueData($image = null)
    {
        $data = $this->request->getPost();
        $id = $this->uri->getSegment(2);
        $uid = session()->get('u_id');
        $openDate = strtotime($data['openDate']);
        $closeDate = strtotime($data['closeDate']);
        $startDate = strtotime($data['startDate']);
        $endDate = strtotime($data['endDate']);
        $isChecked = isset($data['publicLeague']) ? 1 : 0;

        $leagueData = [
            'leagueName' => $data['lname'],
            'leagueFile' => $image,
            'categoryId' => null,
            'countryId' => $data['leagueCountry'],
            'stateId' => $data['leagueState'],
            'leagueAddress' => $data['address_gaje'],
            'gameId' => $data['catGtype'],
            'teams' => $data['catTeams'],
            'noOfPlayers' => $data['players'],
            'competition' => $data['competition'],
            'playoff_round' => $data['playoff_round'] ?: 0,
            'number_matches_playoff' => $data['number_matches_playoff'] ?: 0,
            'Tie_breaker' => $data['Tie_breaker'],
            'teams_in_group' => $data['teams_in_group'] ?: 0,
            'isPublic' => $isChecked,
            'openDate' => $openDate,
            'closeDate' => $closeDate,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'leagueRules' => $data['rules'],
            'publicNote' => $data['publicNote'],
            'noOfRounds' => $data['rounds'],
            'leagueStepStatus' => 1,
            'leagueId' => $id
        ];

        $this->db->table('lac_leaguestep')->insert($leagueData);
        $lastInsertId = $this->db->insertID();

        $updateData = [
            'league_name' => $data['lname'],
            'status' => 2,
            'league_image' => $image,
            'league_add' => $data['address_gaje'],
            'lat' => $data['latitude'],
            'lon' => $data['longitude'],
            'countryId' => $data['leagueCountry'],
            'stateId' => $data['leagueState'],
            'cityId' => $data['leagueCity'],
            'gameTypeId' => $data['catGtype']
        ];

        $this->db->table('lac_league')->where('lid', $id)->update($updateData);

        $this->db->table('lac_point')->insert([
            'p_win' => $data['wPoints'],
            'p_lose' => $data['lPoints'],
            'p_draw' => $data['dPoints'],
            'game_round' => $data['rounds'],
            'leagueStep_id' => $lastInsertId,
            'league_id' => $id
        ]);

        return $lastInsertId;
    }

    public function getCategory($lid)
    {
        if ($lid) {
            return $this->db->table('lac_category')->where('leagueId', $lid)->get()->getResult();
        } else {
            return $this->db->table('lac_category')->get()->getResult();
        }
    }

    public function getMatchSchedule()
    {
        return $this->db->table('lac_matchschedule')
            ->select('m_id, m_matchType')
            ->orderBy('m_matchType', 'ASC')
            ->get()
            ->getResult();
    }

   public function getMyLeagueData($userId = 0, $orderBy = '', $unCompleted = false)
{
    $session = session();
    $uid = $session->get('u_id');
    if ($userId > 0) {
        $uid = $userId;
    }

    $builder = $this->db->table('lac_league as L');

    $builder->select('
        L.league_name, 
        L.lid, 
        L.uri, 
        L.league_image, 
        L.league_role, 
        L.status, 
        L.league_create_time, 
        M.leagueRules, 
        M.leagueId, 
        L.countryId as country, 
        L.stateId as state, 
        L.cityId as city, 
        L.league_add as countryName, 
        L.uid, 
        ls.sportName, 
        lg.gameType, 
        lc.type as competition_type, 
        M.competition, 
        L.lat, 
        L.lon
    ');

    $builder->join('lac_leaguestep as M', 'L.lid = M.leagueId', 'left');
    $builder->join('lac_sports as ls', 'L.sportId = ls.sportId', 'inner');
    $builder->join('lac_gametype as lg', 'L.gameTypeId = lg.gameTypeId', 'inner');
    $builder->join('lac_competition as lc', 'M.competition = lc.id', 'left');

    $builder->where('L.uid', $uid);

    if ($unCompleted) {
        $builder->where('L.status !=', 'Closed');
    }

    $builder->orderBy('L.lid', $orderBy ?: 'DESC');
    $builder->groupBy('L.lid');

    $query = $builder->get();

    return $query->getResult();
}


    public function getLeagueData2($userId = 0)
{
    $uid = $userId;

    return $this->db->table('lac_league as L')
        ->select("
            L.league_name, 
            L.lid, 
            L.uri, 
            L.league_image, 
            IF(L.uid = '$uid', 'Organizer', 'Guest') as league_role, 
            L.status, 
            L.league_create_time, 
            M.leagueRules, 
            M.leagueId, 
            L.countryId as country, 
            L.stateId as state, 
            L.cityId as city, 
            L.league_add as countryName, 
            L.uid, 
            ls.sportName, 
            lg.gameType, 
            lc.type as competition_type, 
            M.isPublic
        ")
        ->join('lac_leaguestep as M', 'L.lid = M.leagueId', 'left')
        ->join('lac_sports as ls', 'L.sportId = ls.sportId', 'left')
        ->join('lac_gametype as lg', 'L.gameTypeId = lg.gameTypeId', 'left')
        ->join('lac_competition as lc', 'M.competition = lc.id', 'left')
        ->orderBy('L.lid', 'DESC')
        ->groupBy('L.lid')
        ->get()
        ->getResult();
}

	public function get_followers_league_data($userId = 0, $orderBy = '', $unCompleted = null)
{
    $session = session();
    $uid = $session->get('u_id');
    if ($userId > 0) {
        $uid = $userId;
    }

    $builder = $this->db->table('lac_followers as F');

    $builder->distinct();
    $builder->select("
        L.league_name, 
        L.lid, 
        L.uri, 
        L.league_image, 
        L.league_role, 
        L.status, 
        L.league_create_time, 
        S.leagueRules, 
        S.leagueId, 
        L.countryId as country, 
        L.stateId as state, 
        L.cityId as city, 
        L.league_add as countryName, 
        L.uid, 
        ls.sportName, 
        lg.gameType, 
        lc.type as competition_type, 
        S.isPublic, 
        S.competition, 
        L.lat, 
        L.lon
    ");

    $builder->join('lac_league as L', 'L.lid = F.league_id', 'inner');
    $builder->join('lac_leaguestep as S', 'L.lid = S.leagueId', 'inner');
    $builder->join('lac_sports as ls', 'L.sportId = ls.sportId', 'inner');
    $builder->join('lac_gametype as lg', 'L.gameTypeId = lg.gameTypeId', 'inner');
    $builder->join('lac_competition as lc', 'S.competition = lc.id', 'inner');

    $builder->where('L.uid !=', $uid);
    $builder->where('F.status', '1');
    $builder->where('F.user_id', $uid);

    if ($unCompleted) {
        $builder->where('L.status !=', 'Closed');
    }

    $builder->orderBy('L.lid', $orderBy ?: 'DESC');
    $builder->groupBy('F.league_id');

    $results = $builder->get()->getResult();

    // Add custom fields
    $data = array_map(function ($row) {
        $row->user_role   = 'Follower';
        $row->league_role = 'Follower';
        return $row;
    }, $results);

    return $data;
}


public function getRefereeLeagueData($userId = 0, $orderBy = '', $unCompleted = null)
{
    $session = session();
    $uid = $session->get('u_id');
    if ($userId > 0) {
        $uid = $userId;
    }

    $builder = $this->db->table('lac_refrees as R');

    $builder->distinct();
    $builder->select("
        L.league_name, 
        L.lid, 
        L.uri, 
        L.league_image, 
        L.league_role, 
        L.status, 
        L.league_create_time, 
        M.leagueRules, 
        M.leagueId, 
        L.countryId as country, 
        L.stateId as state, 
        L.cityId as city, 
        L.league_add as countryName, 
        L.uid, 
        ls.sportName, 
        lg.gameType, 
        lc.type as competition_type, 
        M.isPublic, 
        M.competition, 
        L.lat, 
        L.lon
    ");

    $builder->join('lac_league as L', 'R.lId = L.lid', 'inner');
    $builder->join('lac_leaguestep as M', 'L.lid = M.leagueId', 'inner');
    $builder->join('lac_sports as ls', 'L.sportId = ls.sportId', 'inner');
    $builder->join('lac_gametype as lg', 'L.gameTypeId = lg.gameTypeId', 'inner');
    $builder->join('lac_competition as lc', 'M.competition = lc.id', 'inner');

    $builder->where('L.uid !=', $uid);
    $builder->where('R.status', '1');

    if ($unCompleted) {
        $builder->where('L.status !=', 'Closed');
    }

    $builder->orderBy('M.l_stepId', $orderBy ?: 'DESC');
    $builder->groupBy('M.leagueId');

    $query = $builder->get();
    return $query->getResult();
}

    public function getPlayersLeagueData($userId = 0, $orderBy = '', $unCompleted = null)
{
    $uid = session()->get('u_id');
    if ($userId) {
        $uid = $userId;
    }

    $builder = $this->db->table('lac_players as P');

    $builder->select("
        L.league_name, 
        L.lid, 
        L.uri, 
        L.league_image, 
        L.league_role, 
        L.status, 
        L.league_create_time, 
        S.leagueRules, 
        S.leagueId, 
        L.countryId as country, 
        L.stateId as state, 
        L.cityId as city, 
        L.league_add as countryName, 
        L.uid, 
        ls.sportName, 
        lg.gameType, 
        lc.type as competition_type, 
        S.isPublic, 
        S.competition, 
        L.lat, 
        L.lon
    ");

    $builder->join('lac_league_team_mapping as M', 'P.uid = M.sender');
    $builder->join('lac_league as L', 'L.lid = M.leagueId');
    $builder->join('lac_leaguestep as S', 'L.lid = S.leagueId');
    $builder->join('lac_sports as ls', 'L.sportId = ls.sportId');
    $builder->join('lac_gametype as lg', 'L.gameTypeId = lg.gameTypeId');
    $builder->join('lac_competition as lc', 'S.competition = lc.id');

    $builder->where('L.uid !=', $uid);
    $builder->where('M.status', '1');

    if ($unCompleted) {
        $builder->where('L.status !=', 'Closed');
    }

    $builder->groupBy('M.leagueId');
    $builder->orderBy('L.lid', $orderBy ? $orderBy : 'desc');

    return $builder->get()->getResult();
}


	public function get_team_players_league_data2($userId = 0, $orderBy = null, $unCompleted = null)
{
    $session = session();
    $uid = $session->get('u_id');
    if ($userId > 0) {
        $uid = $userId;
    }

    $builder = $this->db->table('lac_players as P');

    $builder->select("
        L.league_name, 
        L.lid, 
        L.uri, 
        L.league_image, 
        L.league_role, 
        L.status, 
        L.league_create_time, 
        S.leagueRules, 
        S.leagueId, 
        L.countryId as country, 
        L.stateId as state, 
        L.cityId as city, 
        L.league_add as countryName, 
        L.uid, 
        ls.sportName, 
        lg.gameType, 
        lc.type as competition_type, 
        S.isPublic
    ");

    $builder->join('lac_league_team_mapping as TM', 'TM.teamId = P.teamId', 'inner');
    $builder->join('lac_team as T', 'TM.teamId = T.t_id', 'left');
    $builder->join('lac_league as L', 'L.lid = TM.leagueId', 'left');
    $builder->join('lac_leaguestep as S', 'L.lid = S.leagueId', 'left');
    $builder->join('lac_sports as ls', 'L.sportId = ls.sportId', 'left');
    $builder->join('lac_gametype as lg', 'L.gameTypeId = lg.gameTypeId', 'left');
    $builder->join('lac_competition as lc', 'S.competition = lc.id', 'left');

    $builder->where('T.t_uid !=', $uid);
    $builder->where('P.uid', $uid);
    $builder->where('TM.status', '1');
    $builder->where('L.uid !=', $uid);

    if ($unCompleted) {
        $builder->where('L.status !=', 'Closed');
    }

    $builder->orderBy('L.lid', $orderBy ?: 'DESC');
    $builder->groupBy('TM.leagueId');

    $results = $builder->get()->getResult();

    // Add role labels
    $data = array_map(function ($row) {
        $row->user_role   = 'Player';
        $row->league_role = 'Player';
        return $row;
    }, $results);

    return $data;
}


    public function getTeamPlayersLeagueData($userId = 0, $orderBy = '', $unCompleted = null)
{
    $session = session();
    $uid = $session->get('u_id');
    if ($userId > 0) {
        $uid = $userId;
    }

    $builder = $this->db->table('lac_league_team_mapping as M');

    $builder->distinct();
    $builder->select("
        L.league_name, 
        L.lid, 
        L.uri, 
        L.league_image, 
        L.league_role, 
        L.status, 
        L.league_create_time, 
        S.leagueRules, 
        S.leagueId, 
        L.countryId as country, 
        L.stateId as state, 
        L.cityId as city, 
        L.league_add as countryName, 
        L.uid, 
        ls.sportName, 
        lg.gameType, 
        lc.type as competition_type, 
        S.isPublic, 
        S.competition, 
        L.lat, 
        L.lon
    ");

    $builder->join('lac_team as T', 'T.t_id = M.teamId', 'left');
    $builder->join('lac_league as L', 'L.lid = M.leagueId', 'inner');
    $builder->join('lac_leaguestep as S', 'L.lid = S.leagueId', 'inner');
    $builder->join('lac_sports as ls', 'L.sportId = ls.sportId', 'inner');
    $builder->join('lac_gametype as lg', 'L.gameTypeId = lg.gameTypeId', 'inner');
    $builder->join('lac_competition as lc', 'S.competition = lc.id', 'inner');

    if ($unCompleted) {
        $builder->where('L.status !=', 'Closed');
    }

    $builder->orderBy('L.lid', $orderBy ?: 'DESC');
    $builder->groupBy('L.lid');

    $query = $builder->get();
    return $query->getResult();
}

    public function get_teams_join($leagueid = 0)
    {
        $uri = $this->uri->getSegment(2);
        if ($leagueid > 0) {
            $uri = $leagueid;
        }

        $sql = "SELECT lac_team.*, user.*, lac_sports.sportName
                FROM lac_team
                JOIN user ON user.u_id = lac_team.t_uId
                JOIN lac_sports ON lac_sports.sportId = lac_team.t_sport
                WHERE t_id NOT IN (
                    SELECT teamId FROM lac_league_team_mapping WHERE leagueId = ?
                ) AND t_status = '1'";

        return $this->db->query($sql, [$uri])->getResult();
    }

    public function get_teams_join_by_search($key, $uri, $lon = '', $lat = '', $miles = '')
    {
        // Build distance WHERE if lat/lon provided
        $where = '';
        if ($lon !== '' && $lat !== '') {
            if ($miles !== '' && $miles != 0) {
                $m = (float)$miles;
            } else {
                $m = 50;
            }

            // NOTE: using raw SQL distance calc (Haversine/acos) — keep bindings to avoid SQL injection
            $where = " AND (((acos(sin((? * pi()/180)) * sin((lac_team.lat * pi()/180)) + cos((? * pi()/180)) * cos((lac_team.lat * pi()/180)) * cos(((? - lac_team.lon) * pi()/180)))) * 180 / pi()) * 60 * 1.1515) < ?";
        }

        $sql = "SELECT lac_team.*, user.*, lac_sports.sportName
                FROM lac_team
                JOIN user ON user.u_id = lac_team.t_uId
                JOIN lac_sports ON lac_sports.sportId = lac_team.t_sport
                WHERE t_id NOT IN (
                    SELECT teamId FROM lac_league_team_mapping WHERE leagueId = ? AND (status = '1' OR status = '0')
                ) AND t_status = '1'
                  AND (t_name LIKE ? OR city LIKE ? OR u_email LIKE ? OR u_uname LIKE ?)
                  $where";

        $likeKey = '%' . $key . '%';
        $bindings = [$uri, $likeKey, $likeKey, $likeKey, $likeKey];

        if ($where !== '') {
            // add lat, lat, lon, miles into bindings (order must match placeholders)
            array_push($bindings, $lat, $lat, $lon, $m);
        }

        return $this->db->query($sql, $bindings)->getResult();
    }

    public function get_my_teams_join($league_id = 0, $user_id = 0)
    {
        if ($league_id > 0) {
            $uri = $league_id;
            $uid = $user_id;
        } else {
            $uri = $this->uri->getSegment(2);
            $uid = $this->session->get('u_id');
        }

        $sql = "SELECT t_id, t_name
                FROM lac_team
                WHERE t_id NOT IN (SELECT teamId FROM lac_league_team_mapping WHERE leagueId = ?)
                  AND t_status = '1'
                  AND t_sport = (SELECT sportId FROM lac_league WHERE lid = ?)
                  AND t_uId = ?";

        return $this->db->query($sql, [$uri, $uri, $uid])->getResult();
    }

    public function joined_league_teams($lid = '')
    {
        if ($lid == "") {
            $uri = $this->uri->getSegment(2);
        } else {
            $uri = $lid;
        }

        $sql = "SELECT t_id, t_name, t_image
                FROM lac_team
                WHERE t_id IN (SELECT teamId FROM lac_league_team_mapping WHERE leagueId = ?)
                  AND t_status = '1'";

        return $this->db->query($sql, [$uri])->getResult();
    }

    public function fetch_team_match_calander($round, $groupId, $lid = 0)
    {
        if ($lid == "") {
            $uri = $this->uri->getSegment(2);
        } else {
            $uri = $lid;
        }

        $builder = $this->db->table('lac_match_calendar MC');
        $builder->select('MC.*, rf.*, T1.t_name as f_team, T2.t_name as s_team,
                          T1.t_image as f_image, T2.t_image as s_image,
                          F.fieldName, F.fieldLocation, U.name as refereename, U.u_email as refereeEmail');
        $builder->join('lac_team T1', 'T1.t_id = MC.team_one');
        $builder->join('lac_team T2', 'T2.t_id = MC.team_two');
        $builder->join('lac_fields F', 'MC.field = F.id', 'left');
        $builder->join('lac_refrees rf', 'MC.referee = rf.refreeId', 'left');
        $builder->join('user U', 'U.u_id = rf.ruid', 'left');
        $builder->where('MC.league_id', $uri);
        $builder->where('MC.group_id', $groupId);
        $builder->where('MC.round_type', 'group');

        if (!empty($round)) {
            $builder->where('round', $round);
        }

        $builder->orderBy('round', 'ASC');

        if ($round == '') {
            $builder->groupBy('round');
        }

        $query = $builder->get();
        return $query->getResult();
    }

    public function fetch_team_match_league_calander($lid = 0, $Knockout = '', $compitition = 0)
    {
        $builder = $this->db->table('lac_match_calendar MC');
        $builder->select('MC.*, rf.*, T1.t_name as f_team, T2.t_name as s_team,
                          T1.t_image as f_image, T2.t_image as s_image, F.fieldName, F.fieldLocation, U.u_email as refreeEmail');
        $builder->join('lac_team T1', 'T1.t_id = MC.team_one', 'left');
        $builder->join('lac_team T2', 'T2.t_id = MC.team_two', 'left');
        $builder->join('lac_fields F', 'MC.field = F.id', 'left');
        $builder->join('lac_refrees rf', 'MC.referee = rf.refreeId', 'left');
        $builder->join('user U', 'U.u_id = rf.ruid', 'left');
        $builder->where('MC.league_id', $lid);

        if (!empty($Knockout)) {
            $builder->where('MC.round_type', $Knockout);
        }

        if ($compitition > 0) {
            $builder->where('MC.competition', $compitition);
        }

        $query = $builder->get();
        return $query->getResult();
    }

    public function getMatchInfo($id)
    {
        $builder = $this->db->table('lac_match_calendar mc');
        $builder->select('t1.t_id as team_id_1, t2.t_id as team_id_2, mc.id as match_id,
                          t1.t_name as team_1_name, t2.t_name as team_2_name, mm.match_status,
                          t1.t_image as team_1_image, t2.t_image as team_2_image, mc.league_id, mc.referee');
        $builder->join('lac_team t1', 't1.t_id = mc.team_one', 'left');
        $builder->join('lac_team t2', 't2.t_id = mc.team_two', 'left');
        $builder->join('lac_match_mapping mm', 'mm.match_id = mc.id', 'left');
        $builder->where('mc.id', $id);

        $query = $builder->get();
        return $query->getRow();
    }

    public function getMatchBoxs($id)
    {
        $builder = $this->db->table('lac_match_calendar');
        $builder->select('id, league_id, group_id, team_one, team_two, referee, field');
        $builder->where('id', $id);
        $query = $builder->get();
        return $query->getRow();
    }

    public function get_competition($league_id)
    {
        $builder = $this->db->table('lac_leaguestep');
        $builder->select('competition');
        $builder->where('leagueId', $league_id);
        $result = $builder->get()->getResultArray();

        return isset($result[0]) ? $result[0]['competition'] : null;
    }

    public function fetch_team_match_detail($groupId = '', $lid = 0)
    {
        if ($lid > 0) {
            $uri = $lid;
        } else {
            $uri = $this->uri->getSegment(2);
        }

        $builder = $this->db->table('lac_team T');
        $builder->select('*');
        $builder->join('lac_league_team_mapping M', 'M.teamId = T.t_id');
        $builder->where('M.leagueId', $uri);

        $query = $builder->get();
        return $query->getResult();
    }

    public function fetch_pending_teams($uri = '')
    {
        if ($uri == '') {
            $uri = $this->uri->getSegment(2);
        }

        $builder = $this->db->table('lac_team T');
        $builder->select('U.uri AS u_uri, U.name, T.*, M.*, N.*');
        $builder->join('user U', 'T.t_uId = U.u_id');
        $builder->join('lac_league_team_mapping M', 'M.teamId = T.t_id');
        $builder->join('lac_notification N', 'N.req_id = M.id');
        $builder->where('M.status', '0');
        $builder->where('M.leagueId', $uri);
        $builder->where('N.reqfor', 'request league');
        $builder->groupBy('N.req_id');

        return $builder->get()->getResult();
    }

    public function fetch_pending_teams1($uri = '')
    {
        if ($uri == '') {
            $uri = $this->uri->getSegment(2);
        }

        $builder = $this->db->table('lac_team T');
        $builder->select('U.uri AS u_uri, U.name, T.*, M.*, N.*');
        $builder->join('user U', 'T.t_uId = U.u_id');
        $builder->join('lac_league_team_mapping M', 'M.teamId = T.t_id');
        $builder->join('lac_notification N', 'N.req_id = M.id');
        $builder->where('M.status', '0');
        $builder->where('M.leagueId', $uri);
        $builder->where('N.reqfor', 'join league');
        $builder->groupBy('N.req_id');

        return $builder->get()->getResult();
    }

    public function fetch_accepted_teams($lid = 0)
    {
        if (isset($_POST['lId']) && $_POST['lId'] != '') {
            $uri = $_POST['lId'];
        } else if ($lid > 0) {
            $uri = $lid;
        } else {
            $uri = $this->uri->getSegment(2);
        }

        $builder = $this->db->table('lac_team T');
        $builder->select('T.*, M.id as map_id, M.leagueId, M.group_id, M.disable_status, U.u_uname, U.uri as u_uri, U.name, U.image');
        $builder->join('user U', 'T.t_uId = U.u_id');
        $builder->join('lac_league_team_mapping M', 'M.teamId = T.t_id');
        $builder->where('M.status', '1');
        $builder->where('T.t_role', 'Captain');
        $builder->where('M.leagueId', $uri);

        return $builder->get()->getResult();
    }

    public function league_settings($league_id = null)
    {
        if ($league_id == "") {
            $uri = $this->uri->getSegment(2);
        } else {
            $uri = $league_id;
        }

        $builder = $this->db->table('lac_leaguestep S');
        $builder->select('S.l_stepId, S.leagueName, S.leagueFile, S.leagueAddress, S.teams, S.noOfPlayers, S.isPublic,
                          S.openDate, S.closeDate, S.startDate, S.endDate, S.leagueRules, S.publicNote, S.competition,
                          S.gameId, S.noOfRounds, S.playoff_round, S.number_matches_playoff, S.Tie_breaker, S.teams_in_group,
                          G.gameType, G.gameTypeId, P.game_round, P.p_win, P.p_lose, P.p_draw, LL.*, LS.*, R.ruid, C.type as competitionName');
        $builder->join('lac_league LL', 'LL.lid = S.leagueId');
        $builder->join('lac_gametype G', 'G.gameTypeId = S.gameId');
        $builder->join('lac_point P', 'P.leagueStep_id = S.l_stepId');
        $builder->join('lac_sports LS', 'LS.sportId = LL.sportId');
        $builder->join('lac_refrees as R', 'R.lId = LL.lid', 'left');
        $builder->join('lac_competition as C', 'C.id = S.competition', 'left');
        $builder->where('S.leagueId', $uri);

        return $builder->get()->getRow();
    }

    public function userrole($league_id = 0, $uid = 0)
    {
        $userid = $uid > 0 ? $uid : $this->session->get('u_id');

        if ($league_id == 0) {
            $uri = $this->uri->getSegment(2);
        } else {
            $uri = $league_id;
        }

        $where = "((S.user_role != 'refree' AND S.user_role != 'follower') OR (S.status = '2' AND (S.user_role = 'refree' OR S.user_role = 'follower')))";
        $builder = $this->db->table('user_relationships S');
        $builder->select('*, GROUP_CONCAT(DISTINCT S.user_role) as user_role');
        $builder->where('S.user_id', $userid);
        $builder->where('S.item_id', $uri);
        $builder->where($where, null, false); // raw where
        $builder->where('item_type', 'league');

        return $builder->get()->getRow();
    }

    public function get_fields($lid = null)
    {
        if ($lid == "") {
            $uri = $this->uri->getSegment(2);
        } else {
            $uri = $lid;
        }

        $builder = $this->db->table('lac_fields F');
        $builder->select('F.fieldName, F.fieldLocation, F.id, M.status');
        $builder->join('lac_league_field_mapping M', 'F.id = M.field_id');
        $builder->where('F.leagueId', $uri);

        return $builder->get()->getResult();
    }

    public function get_refree($lid)
    {
        if ($lid == "") {
            $uri = $this->uri->getSegment(2);
        } else {
            $uri = $lid;
        }

        $builder = $this->db->table('lac_refrees R');
        $builder->select('R.*, us.image, us.uri, us.name as username, us.u_email');
        $builder->join('user us', 'us.u_id = R.ruid');
        $builder->where('R.lId', $uri);

        return $builder->get()->getResult();
    }

    public function insert_anonymous_league($image = null, $guest_uid = '')
    {
        // This reads from $_POST in original. Better to pass values from controller.
        // For parity, we'll still extract from $_POST, but recommend moving to controller.
        $post = $this->request ?? \Config\Services::request();
        $leagueName = $post->getPost('leagueName');
        $leagueSport = $post->getPost('leagueSport');
        $leagueGame = $post->getPost('leagueGame');
        $leagueCountry = $post->getPost('leagueCountry');
        $leagueState = $post->getPost('leagueState');
        $leagueCity = $post->getPost('leagueCity');
        $address_gaje = $post->getPost('address_gaje');
        $latitude = $post->getPost('latitude');
        $longitude = $post->getPost('longitude');

        if ($guest_uid > 0) {
            $uid = $guest_uid;
        } else {
            $uid = $this->session->get('u_id');
        }

        $selectQuery = $this->db->table('lac_league')->getWhere(['uid' => $uid])->getRow();
        if (empty($selectQuery)) {
            $league_data = [
                'league_name' => $leagueName,
                'league_image' => $image,
                'sportId' => $leagueSport,
                'gameTypeId' => $leagueGame,
                'countryId' => $leagueCountry ?? '',
                'stateId' => $leagueState ?? '',
                'cityId' => $leagueCity ?? '',
                'league_create_time' => time(),
                'uId' => $uid,
                'status' => 1,
                'league_add' => $address_gaje,
                'lat' => $latitude,
                'lon' => $longitude,
                'league_role' => 'Organizer'
            ];

            // Slug helper usage - ensure you have a slug library or implement create_uri.
            // For now, attempt to use existing $this->slug if you port it; else generate simple uri:
            if (property_exists($this, 'slug') && method_exists($this->slug, 'set_config')) {
                $config_slug = [
                    'field' => 'uri',
                    'title' => 'league_name',
                    'table' => 'lac_league',
                    'id' => 'lid',
                ];
                $this->slug->set_config($config_slug);
                $league_data['uri'] = $this->slug->create_uri($league_data);
            } else {
                // fallback slug (simple)
                $league_data['uri'] = url_title(strtolower($leagueName), '-', true) . '-' . time();
            }

            $this->db->table('lac_league')->insert($league_data);
            $res = $this->db->insertID();
            $this->session->set('league_id', $res);
            return $league_data['uri'];
        }

        return null;
    }

    public function get_league_details_anony($lid = 0, $uid = 0)
    {
        if ($lid > 0) {
            $u_id = $uid;
            $uri = $lid;
        } else {
            $u_id = $this->session->get('u_id');
            $uri = $this->uri->getSegment(2);
        }

        $builder = $this->db->table('lac_league as L');
        $builder->select('L.league_name, L.lid, L.league_image, L.league_role, L.status, L.sportId, S.sportName, G.gameType');
        $builder->join('lac_gametype as G', 'L.gameTypeId = G.gameTypeId');
        $builder->join('lac_sports as S', 'L.sportId = S.sportId');
        $builder->where('L.uid', $u_id);
        $builder->where('L.lid', $uri);

        return $builder->get()->getRow();
    }

    public function get_user_post($league_id = 0, $uid = 0)
    {
        $id = $uid > 0 ? $uid : $this->session->get('u_id');

        $builder = $this->db->table('lac_post_image I');
        $builder->select('*, P.post_time as san, P.post_type as type, P.user_id as san_user');
        $builder->join('lac_post P', 'I.post_id = P.post_id');
        $builder->join('user U', 'U.u_id = P.user_id');
        $builder->orderBy('P.post_time', 'desc');
        $builder->where('P.post_status', '1');
        $builder->whereIn('P.user_id', is_array($id) ? $id : [$id]);

        if (!empty($league_id)) {
            $builder->where('P.league_id', $league_id);
        }

        return $builder->get()->getResult();
    }

    public function get_share_post($league_id = 0, $uid = 0)
    {
        $id = $uid > 0 ? $uid : $this->session->get('u_id');

        $builder = $this->db->table('lac_post_share S');
        $builder->select('*, S.share_tym as san, S.share_type as type, S.user_id as san_user');
        $builder->join('lac_post P', 'P.post_id = S.post_id');
        $builder->join('lac_post_image I', 'I.post_id = P.post_id');
        $builder->join('user U', 'U.u_id = S.user_id');
        $builder->orderBy('P.post_time', 'desc');
        $builder->where('P.post_status', '1');

        if (!empty($league_id)) {
            $builder->where('P.league_id', $league_id);
        }

        $builder->whereIn('S.user_id', is_array($id) ? $id : [$id]);

        return $builder->get()->getResult();
    }

    public function comments($userid)
    {
        $comment = $this->request->getPost('Comment') ?? null;
        $postvalue = $this->request->getPost('postvalue') ?? null;
        $league_id = $this->request->getPost('league_id') ?? null;
        $timing = time();

        $data = [
            'user_id' => $userid,
            'post_content' => $comment,
            'league_id' => $league_id,
            'post_type' => $postvalue
        ];

        $this->db->table('lac_post')->insert($data);
    }

    public function post_images($lastinsert_id)
    {
        $images = $this->request->getPost('images') ?? null;
        $media_type = $this->request->getPost('media_type') ?? null;
        $extension = $this->request->getPost('extension') ?? null;

        $data = [
            'image_name' => $images,
            'media_type' => $media_type,
            'extension' => $extension,
            'post_id' => $lastinsert_id
        ];

        $this->db->table('lac_post_image')->insert($data);
        return $this->db->insertID();
    }

    public function photovideo($id)
    {
        $userid = $this->session->get('u_id');

        $builder = $this->db->table('lac_post');
        $builder->select('*');
        $builder->join('lac_post_image', 'lac_post_image.post_id = lac_post.post_id');
        $builder->join('user', 'user.u_id = lac_post.user_id');
        $builder->join('lac_post_share', 'lac_post_share.post_id = lac_post.post_id');
        $builder->where(['lac_post.user_id' => $userid, 'lac_post_image.id' => $id]);

        return $builder->get()->getRow();
    }

    public function comment_league_data()
    {
        $userid = $this->session->get('u_id');
        $leagueid = $this->uri->getSegment(2);

        $builder = $this->db->table('lac_post L');
        $builder->join('lac_post_image I', 'I.post_id = L.post_id');
        $builder->join('user U', 'U.u_id = L.user_id');
        $builder->where(['L.user_id' => $userid, 'L.league_id' => $leagueid]);
        $builder->orderBy('L.post_time', 'desc');

        return $builder->get()->getResult();
    }

    public function post_like()
    {
        $userid = $this->session->get('u_id');
        $post = $this->request->getPost('Post_id');

        $check = $this->db->table('lac_post_likelist')->getWhere(['user_id' => $userid, 'post_id' => $post])->getRow();

        if (empty($check)) {
            $data = [
                'user_id' => $userid,
                'post_id' => $post,
                'like_status' => '1',
                'date_time' => date("Y-m-d H:i:s"),
                'league_id' => 0
            ];
            $this->db->table('lac_post_likelist')->insert($data);
        } else {
            $this->db->table('lac_post_likelist')
                ->set('like_status', '1')
                ->where(['post_id' => $post, 'user_id' => $userid])
                ->update();
        }

        return "Inserted";
    }

     public function post_likeShare()
    {
        $userid = $this->session->get('u_id');
        $share_id = $this->request->getPost('share_id');
        $check = $this->db->table('lac_post_share_likelist')
                    ->getWhere(['user_id' => $userid, 'share_id' => $share_id])
                    ->getRow();

        if (empty($check)) {
            $data = [
                'user_id' => $userid,
                'share_id' => $share_id,
                'like_status' => '1',
                'date_time' => date("Y-m-d H:i:s")
            ];
            $this->db->table('lac_post_share_likelist')->insert($data);
        } else {
            // use query builder update
            $this->db->table('lac_post_share_likelist')
                ->set('like_status', '1')
                ->where('share_id', $share_id)
                ->where('user_id', $userid)
                ->update();
        }
        return "Inserted";
    }

	public function get_league_details($lid = null, $uid = 0)
{
    if (empty($lid)) {
        $uri   = $this->uri->getSegment(2);
        $u_id  = $this->session->get('u_id');
    } else {
        $uri   = $lid;
        $u_id  = $uid;
    }

    // First check league owner uid
    $builder = $this->db->table('lac_league');
    $builder->select('uid');
    $builder->where('lid', $uri);
    $leagueOwner = $builder->get()->getRow();

    if (!$leagueOwner) {
        return null; // league not found
    }

    if ($leagueOwner->uid != $u_id) {
        $builder = $this->db->table('lac_league L');
        $builder->select('L.*, S.sportName, G.gameType, C.type as conpetitionType, 
                          M.competition as competition_id, M.leagueRules, L.uid');
        $builder->join('lac_leaguestep M', 'L.lid = M.leagueId', 'left');
        $builder->join('lac_gametype G', 'L.gameTypeId = G.gameTypeId', 'left');
        $builder->join('lac_sports S', 'L.sportId = S.sportId', 'left');
        $builder->join('lac_competition C', 'C.id = M.competition', 'left');
        $builder->where('L.lid', $uri);
    } else {
        $builder = $this->db->table('lac_league L');
        $builder->select('L.*, S.sportName, G.gameType, C.type as conpetitionType, 
                          M.competition as competition_id, M.leagueRules, L.uid');
        $builder->join('lac_leaguestep M', 'L.lid = M.leagueId', 'left');
        $builder->join('lac_gametype G', 'L.gameTypeId = G.gameTypeId', 'left');
        $builder->join('lac_sports S', 'L.sportId = S.sportId', 'left');
        $builder->join('lac_competition C', 'C.id = M.competition', 'left');
        $builder->where('L.lid', $uri);
    }

    $record = $builder->get()->getRow();

    return [
        'id'     => $leagueOwner,
        'record' => $record
    ];
}


    public function update_likeShare()
    {
        $userid = $this->session->get('u_id');
        $share_id = $this->request->getPost('share_id');

        $this->db->table('lac_post_share_likelist')
            ->where('share_id', $share_id)
            ->where('user_id', $userid)
            ->update(['like_status' => '0']);

        $res = $this->db->table('lac_post_share_likelist')
            ->getWhere(['share_id' => $share_id, 'like_status' => '1'])
            ->getResult();

        return count($res);
    }

    public function update_like($post_id = 0, $userid = 0, $app = false)
    {
        if ($app) {
            $res = $this->db->table('lac_post_likelist')
                ->getWhere(['post_id' => $post_id, 'user_id' => $userid])
                ->getRow();

            if (empty($res)) {
                $data = [
                    'user_id' => $userid,
                    'post_id' => $post_id,
                    'like_status' => '1',
                    'date_time' => date("Y-m-d H:i:s"),
                    'league_id' => 0
                ];
                $this->db->table('lac_post_likelist')->insert($data);
            } else {
                $status = ($res->like_status == '0') ? '1' : '0';
                $this->db->table('lac_post_likelist')
                    ->where('post_id', $post_id)
                    ->where('user_id', $userid)
                    ->update(['like_status' => $status]);
            }

            $res = $this->db->table('lac_post_likelist')
                ->getWhere(['post_id' => $post_id, 'like_status' => '1'])
                ->getResult();
            return count($res);
        } else {
            $userid = $this->session->get('u_id');
            $post = $this->request->getPost('Post_id');

            $this->db->table('lac_post_likelist')
                ->where('post_id', $post)
                ->where('user_id', $userid)
                ->update(['like_status' => '0']);

            $res = $this->db->table('lac_post_likelist')
                ->getWhere(['post_id' => $post, 'like_status' => '1'])
                ->getResult();

            return count($res);
        }
    }

    public function get_like($post_id)
    {
        return $this->db->table('lac_post_likelist')
            ->getWhere(['post_id' => $post_id, 'like_status' => '1'])
            ->getResult();
    }

    public function check_self_like($post_id)
    {
        $userid = $this->session->get('u_id');
        $res = $this->db->table('lac_post_likelist')
            ->getWhere(['user_id' => $userid, 'post_id' => $post_id, 'like_status' => '1'])
            ->getRow();

        return !empty($res) ? 'yes' : 'no';
    }

    public function get_likeShare($share_id)
    {
        return $this->db->table('lac_post_share_likelist')
            ->getWhere(['share_id' => $share_id, 'like_status' => '1'])
            ->getResult();
    }

    public function check_self_likeShare($share_id)
    {
        $userid = $this->session->get('u_id');
        $res = $this->db->table('lac_post_share_likelist')
            ->getWhere(['user_id' => $userid, 'share_id' => $share_id, 'like_status' => '1'])
            ->getRow();

        return !empty($res) ? 'yes' : 'no';
    }

    // ---- Comments & images ----

    public function get_post_comment($post_id, $app = false)
    {
        if ($app) {
            $builder = $this->db->table('lac_post_comment P');
            $builder->select('P.id, P.comment, U.name, U.image');
            $builder->join('user U', 'P.user_id = U.u_id');
            $builder->where('P.post_id', $post_id);
            $comment = $builder->get()->getResult();

            $comments = [];
            foreach ($comment as $com) {
                $image = '';
                if (!empty($com->image)) {
                    if (file_exists('assets/users_pic/' . $com->image)) {
                        $image = base_url() . 'image.php?width=600px&height=600px&image=' . site_url('assets/users_pic/' . $com->image);
                    }
                }

                $comments[] = [
                    'comment_id' => $com->id,
                    'name'       => $com->name,
                    'message'    => parse_smileys(html_entity_decode($com->comment), base_url('assets/images/smileys')),
                    'image'      => $image
                ];
            }
            return $comments;
        } else {
            $builder = $this->db->table('lac_post_comment P');
            $builder->select('P.*, U.uri');
            $builder->join('user U', 'P.user_id = U.u_id');
            $builder->where('P.post_id', $post_id);
            return $builder->get()->getResult();
        }
    }

    public function get_post_images($post_id, $app = false)
    {
        $images = $this->db->table('lac_post_image')->getWhere(['post_id' => $post_id])->getResult();
        $post_images = [];

        foreach ($images as $com) {
            if (!empty($com->image_name)) {
                $image = '';
                if (file_exists('assets/uploads/' . $com->image_name)) {
                    // original used site_url directly
                    $image = site_url('assets/uploads/' . $com->image_name);
                }
                if ($image) {
                    $post_images[] = $image;
                }
            }
        }
        return $post_images;
    }

    public function get_post_comment_Share($share_id)
    {
        $builder = $this->db->table('lac_post_comment_share P');
        $builder->select('P.*, U.uri');
        $builder->join('user U', 'P.user_id = U.u_id');
        $builder->where('P.share_id', $share_id);
        return $builder->get()->getResult();
    }

    public function getuserinfo($userid)
    {
        return $this->db->table('user')->getWhere(['u_id' => $userid])->getResult();
    }

    // Returns string directly as original did (echo). Changed to return for better testing.
    public function get_time($time)
    {
        $tt = strtotime($time);
        $ct = time();
        $pt = $ct - $tt;
        $mt = ($pt / 60);
        $ht = ($pt / 3600);
        $dy = ($pt / 86400);

        if ($pt <= 60) {
            return 'posted few seconds ago';
        } else if ($mt <= 59) {
            return 'posted ' . round($mt, 0) . ' minutes ago';
        } else if ($ht <= 23) {
            return 'posted ' . round($ht, 0) . ' hours ago';
        } else if ($dy <= 31) {
            return 'posted ' . round($dy, 0) . ' days ago';
        } else {
            return 'posted ' . date('d M', strtotime($time)) . ' at ' . date('H:i A', strtotime($time));
        }
    }

    public function get_comlike($comment_id)
    {
        return $this->db->table('lac_post_comment_likelist')
            ->getWhere(['comment_id' => $comment_id, 'like_status' => '1'])
            ->getResult();
    }

    public function check_self_comlike($comment_id)
    {
        $userid = $this->session->get('chosen_userid');
        $res = $this->db->table('lac_post_comment_likelist')
            ->getWhere(['user_id' => $userid, 'comment_id' => $comment_id, 'like_status' => '1'])
            ->getRow();

        return !empty($res) ? 'yes' : 'no';
    }

    public function post_comment($post_id, $user_id, $post_com)
    {
        $time = date("Y-m-d H:i:s");
        $data = [
            'user_id' => $user_id,
            'comment' => $post_com,
            'post_id' => $post_id,
            'comment_tym' => $time,
            'league_id' => '0',
            'no_of_likes' => '0'
        ];
        $this->db->table('lac_post_comment')->insert($data);
    }

    public function post_comment_share($share_id, $user_id, $comment)
    {
        $time = date("Y-m-d H:i:s");
        $data = [
            'user_id' => $user_id,
            'comment' => $comment,
            'share_id' => $share_id,
            'comment_tym' => $time
        ];
        $this->db->table('lac_post_comment_share')->insert($data);
    }

    public function post_comment222($post_id, $user_id, $post_com, $lId)
    {
        $time = date("Y-m-d H:i:s");
        $data = [
            'user_id' => $user_id,
            'comment' => $post_com,
            'post_id' => $post_id,
            'league_id' => $lId,
            'comment_tym' => $time
        ];
        $this->db->table('lac_post_comment')->insert($data);
    }

    public function insert_comlike($cmnt_id = 0, $userid = 0, $app = false)
    {
        if ($app) {
            $check = $this->db->table('lac_post_comment_likelist')
                ->getWhere(['user_id' => $userid, 'comment_id' => $cmnt_id])
                ->getRow();

            if (empty($check)) {
                $data = [
                    'user_id' => $userid,
                    'comment_id' => $cmnt_id,
                    'like_status' => '1',
                    'date_time' => date("Y-m-d H:i:s")
                ];
                $this->db->table('lac_post_comment_likelist')->insert($data);
            } else {
                $status = ($check->like_status == '1') ? '0' : '1';
                $this->db->table('lac_post_comment_likelist')
                    ->where('comment_id', $cmnt_id)
                    ->where('user_id', $userid)
                    ->update(['like_status' => $status]);
            }

            $like = $this->db->table('lac_post_comment_likelist')
                ->getWhere(['comment_id' => $cmnt_id, 'like_status' => '1'])
                ->getResult();

            return count($like);
        } else {
            $userid = $this->session->get('u_id');
            $cmnt_id = $this->request->getPost('Comment_id');

            $check = $this->db->table('lac_post_comment_likelist')
                ->getWhere(['user_id' => $userid, 'comment_id' => $cmnt_id])
                ->getRow();

            if (empty($check)) {
                $data = [
                    'user_id' => $userid,
                    'comment_id' => $cmnt_id,
                    'like_status' => '1',
                    'date_time' => date("Y-m-d H:i:s")
                ];
                $this->db->table('lac_post_comment_likelist')->insert($data);
            } else {
                $this->db->table('lac_post_comment_likelist')
                    ->where('comment_id', $cmnt_id)
                    ->where('user_id', $userid)
                    ->update(['like_status' => '1']);
            }
            return "Inserted";
        }
    }

    public function update_comlike()
    {
        $userid = $this->session->get('u_id');
        $comment_id = $this->request->getPost('Comment_id');

        $this->db->table('lac_post_comment_likelist')
            ->where('comment_id', $comment_id)
            ->where('user_id', $userid)
            ->update(['like_status' => 0]);

        // Original had a likely bug (used lac_post_likelist) — keeping original behavior:
        $res = $this->db->table('lac_post_likelist')
            ->getWhere(['post_id' => null, 'like_status' => '1'])
            ->getResult();

        return count($res);
    }

    // ---- Share / post operations ----

    public function share_post($post_id)
    {
        $builder = $this->db->table('lac_post P');
        $builder->select('*');
        $builder->join('lac_post_image PI', 'P.post_id = PI.post_id');
        $builder->where('P.post_id', $post_id);
        return $builder->get()->getResult();
    }

    public function sharedata($user_id)
    {
        $post_id = $this->request->getPost('post_id');
        $sharemsg = $this->request->getPost('sharemsg');
        $sharetype = $this->request->getPost('sharetype');

        $data = [
            'user_id' => $user_id,
            'share_msg' => $sharemsg,
            'post_id' => $post_id,
            'share_type' => $sharetype
        ];
        $this->db->table('lac_post_share')->insert($data);
    }

    public function sharephoto($id)
    {
        $userid = $this->session->get('u_id');

        $builder = $this->db->table('lac_post_share S');
        $builder->select('*');
        $builder->join('lac_post P', 'P.post_id = S.post_id');
        $builder->join('lac_post_image I', 'I.post_id = P.post_id');
        $builder->join('user U', 'U.u_id = S.user_id');
        $builder->where(['S.user_id' => $userid, 'S.id' => $id]);
        return $builder->get()->getRow();
    }

    public function delete_post()
    {
        $userid = $this->session->get('u_id');
        $pid = $this->request->getPost('id');

        $this->db->table('lac_post')
            ->where('post_id', $pid)
            ->where('user_id', $userid)
            ->update(['post_status' => '0']);
    }

    public function update_post()
    {
        $userid = $this->session->get('u_id');
        $Post_id = $this->request->getPost('Post_id');

        $old_post = $this->db->table('lac_post')
            ->getWhere(['user_id' => $userid, 'post_id' => $Post_id])
            ->getResult();

        if (!empty($old_post)) {
            $this->db->table('lac_post_edited')->insert([
                'user_id' => $userid,
                'post_id' => $Post_id,
                'post_content' => $old_post[0]->post_content
            ]);
        }

        $Post_status = $this->request->getPost('Post_status');

        $this->db->table('lac_post')
            ->where('post_id', $Post_id)
            ->where('user_id', $userid)
            ->update(['post_content' => $Post_status]);
    }

    public function getCompetitionType()
    {
        return $this->db->table('lac_competition')->get()->getResult();
    }

    // ---- Match calendar / pending matches ----

    /**
     * $lid can be array or comma separated string of league ids
     * $topFeeds: non-empty triggers special flows for ORG/RFR, else basic fetch.
     * $type: 'ORG' or 'RFR' when $topFeeds provided
     * $referees: array or comma-separated string for RFR
     */
    public function get_matchCalendar($lid = 0, $topFeeds = '', $type = '', $referees = [])
    {
        $sdate = date('Y-m-d');
        $edate = date('Y-m-d', strtotime('+1 days'));

        if (!empty($topFeeds) && $type === 'ORG') {
            $builder = $this->db->table('lac_match_calendar MC');
            $builder->select('MC.*, u.name as refreeName, F.fieldLocation,
                              T1.t_name as team_one, T1.t_image as team_image1,
                              T2.t_name as team_two, T2.t_image as team_image2,
                              MM.match_status, L.league_name, L.league_image, L.lid');
            $builder->join('lac_team T1', 'T1.t_id = MC.team_one', 'left');
            $builder->join('lac_team T2', 'T2.t_id = MC.team_two', 'left');
            $builder->join('lac_fields F', 'MC.field = F.id', 'left');
            $builder->join('lac_refrees rf', 'MC.referee = rf.refreeId', 'left');
            $builder->join('user u', 'u.u_id = rf.ruid', 'left');
            $builder->join('lac_match_mapping MM', 'MM.match_id = MC.id');
            $builder->join('lac_league L', 'L.lid = MC.league_id', 'left');

            // $lid may be an array or comma-separated string
            if (is_array($lid)) {
                $builder->whereIn('MC.league_id', $lid);
            } else {
                // attempt to handle CSV string
                $builder->whereIn('MC.league_id', array_map('trim', explode(',', (string)$lid)));
            }

            $builder->where('MM.match_status', '0');
            $builder->where('MC.mdate >=', $sdate);
            $builder->where('MC.mdate <=', $edate);

            $result = $builder->get()->getResult();

            // add role to each result
            foreach ($result as $r) {
                $r->role = 'Organizer';
            }
            return $result;
        } else if (!empty($topFeeds) && $type === 'RFR') {
            $builder = $this->db->table('lac_match_calendar MC');
            $builder->select('MC.*, u.name as refreeName, F.fieldLocation,
                              T1.t_name as team_one, T1.t_image as team_image1,
                              T2.t_name as team_two, T2.t_image as team_image2,
                              MM.match_status, L.league_name, L.league_image, L.lid');
            $builder->join('lac_team T1', 'T1.t_id = MC.team_one', 'left');
            $builder->join('lac_team T2', 'T2.t_id = MC.team_two', 'left');
            $builder->join('lac_fields F', 'MC.field = F.id', 'left');
            $builder->join('lac_refrees rf', 'MC.referee = rf.refreeId', 'left');
            $builder->join('user u', 'u.u_id = rf.ruid', 'left');
            $builder->join('lac_match_mapping MM', 'MM.match_id = MC.id');
            $builder->join('lac_league L', 'L.lid = MC.league_id', 'left');

            // leagues
            if (is_array($lid)) {
                $builder->whereIn('MC.league_id', $lid);
            } else {
                $builder->whereIn('MC.league_id', array_map('trim', explode(',', (string)$lid)));
            }

            // referees: may be array or CSV
            if (is_array($referees)) {
                $builder->whereIn('MC.referee', $referees);
            } else {
                $builder->whereIn('MC.referee', array_map('trim', explode(',', (string)$referees)));
            }

            $builder->where('MM.match_status', '0');
            $builder->where('MC.mdate >=', $sdate);
            $builder->where('MC.mdate <=', $edate);

            $result = $builder->get()->getResult();
            foreach ($result as $r) {
                $r->role = 'Referee';
            }
            return $result;
        } else {
            // default behavior
            return $this->db->table('lac_match_calendar')
                ->getWhere(['league_id' => $lid, 'status' => '0'])
                ->getResult();
        }
    }

    public function get_pending_match($uid = 0, $topFeeds = '', $type = '')
    {
        $sdate = date('Y-m-d');
        $edate = date('Y-m-d');

        if (!empty($topFeeds) && $type === 'ORG') {
            $builder = $this->db->table('lac_match_calendar MC');
            $builder->select('MC.*, u.name as refreeName, F.fieldLocation,
                              T1.t_name as team_one, T1.t_image as team_image1,
                              T2.t_name as team_two, T2.t_image as team_image2,
                              MM.match_status, L.league_name, L.league_image, L.lid, "Organizer" as role');
            $builder->join('lac_team T1', 'T1.t_id = MC.team_one', 'left');
            $builder->join('lac_team T2', 'T2.t_id = MC.team_two', 'left');
            $builder->join('lac_fields F', 'MC.field = F.id', 'left');
            $builder->join('lac_refrees rf', 'MC.referee = rf.refreeId', 'left');
            $builder->join('user u', 'u.u_id = rf.ruid', 'left');
            $builder->join('lac_match_mapping MM', 'MM.match_id = MC.id');
            $builder->join('lac_league L', 'L.lid = MC.league_id');

            $builder->where('L.uid', $uid);
            $builder->where('MM.match_status', '0');
            $builder->where('MC.mdate <', $edate);

            $result = $builder->get()->getResult();
            return $result;
        } else if (!empty($topFeeds) && $type === 'RFR') {
            $builder = $this->db->table('lac_match_calendar MC');
            $builder->select('MC.*, u.name as refreeName, F.fieldLocation,
                              T1.t_name as team_one, T1.t_image as team_image1,
                              T2.t_name as team_two, T2.t_image as team_image2,
                              MM.match_status, L.league_name, L.league_image, L.lid, "Referee" as role');
            $builder->join('lac_team T1', 'T1.t_id = MC.team_one', 'left');
            $builder->join('lac_team T2', 'T2.t_id = MC.team_two', 'left');
            $builder->join('lac_fields F', 'MC.field = F.id', 'left');
            $builder->join('lac_refrees rf', 'MC.referee = rf.refreeId');
            $builder->join('user u', 'u.u_id = rf.ruid', 'left');
            $builder->join('lac_match_mapping MM', 'MM.match_id = MC.id');
            $builder->join('lac_league L', 'L.lid = MC.league_id', 'left');

            $builder->where('rf.ruid', $uid);
            $builder->where('MM.match_status', '0');
            $builder->where('MC.mdate <', $edate);

            $result = $builder->get()->getResult();
            return $result;
        }
    }

    
	function get_upcoming_match($lid=0) {
		if($lid > 0){
			$lid = $lid;
		}else{
			$lid = $this->uri->segment('2');
		}
		
		$this->db->select('mc.status,mc.mdate,mc.mtime, t.t_name AS tName1, t2.t_name AS tName2');
		$this->db->from('lac_match_calendar AS mc');
		$this->db->join('lac_team AS t ', 'mc.team_one = t.t_id');
		$this->db->join('lac_team AS t2 ', 'mc.team_two = t2.t_id');
		$this->db->where('mc.league_id', $lid);
		$this->db->where('mc.status','1');
		$this->db->or_where('mc.status','2');
		return $this->db->get()->result();
	}
	function leaguePosts($league_id){
 		$this->db->select('*, P.post_time as san , P.post_type as postType, P.user_id as san_user, P.t_type as type, U.uri, reciever_id as reciever');
		$this->db->from('lac_post P');
		$this->db->join('user U','P.user_id=U.u_id');
		$this->db->order_by('P.post_time','desc');
		$this->db->where('P.post_status','1');
		$this->db->where_in('P.league_id',$league_id);
		$leaguePost = $this->db->get()->result();

	    $this->db->select('*, S.share_tym as san, S.share_type as postType, S.user_id as san_user, S.con_type as type, U.uri');
		$this->db->from('lac_post_share S');
		$this->db->join('lac_post P','P.post_id=S.post_id');
		$this->db->join('user U','P.user_id=U.u_id');
		$this->db->order_by('P.post_time','desc');
		$this->db->where('P.post_status','1');
		$this->db->where_in('S.league_id',$league_id);
		$sharePost =  $this->db->get()->result();
		$totalPost = array_merge($leaguePost,$sharePost);
		$key='san';
		$sort="desc";
		$sorter=array();
		$ret=array();
		$sang = array();
		$sang1 = array();
		foreach ($totalPost as $ii => $va)
		{
			if(!empty($va->$key))
			$sorter[$ii]=$va->$key;
			else
			$sang[$ii]=$va->$key;
		}
		if($sort=="asc")
		{
			asort($sorter);
		}
		else
		{
			arsort($sorter);
		}
		foreach ($sorter as $ii => $va)
		{
			$ret[$ii]=$totalPost[$ii];
		}
		foreach ($sang as $ii => $va)
		{
			$sang1[$ii]=$totalPost[$ii];
		}
		$totalPost=$ret;
		$totalPost=array_merge($totalPost,$sang1);
		return $totalPost;
	}
	function acceptRejectInviteTeam($action, $requserid, $teamid){
		$uid  = $this->session->userdata('u_id');
		$leagueid = $this->db->get_where('lac_league', array('uid'=>$requserid))->row()->lid;
		$status = ($action==1)?'Accept..':'Reject..';
		$notifData ='';
		$nword ='';
		if($action==1)
		{
			$this->db->insert('lac_league_team_mapping', array('leagueId'=>$leagueid, 'teamId'=>$teamid, 'status'=>'1'));
			$nword = 'Your request is  '.$status;
			$sword = 'Su solicitud es  '.$status;

			$notifData = array('sendFrom' => $uid, 'sendTo' => $requserid, 'n_content' => $nword, 's_content' => $sword, 'ndate' => date('Y-m-d H:i:s'),'status'=>'0');
		}
		else
		{
			$nword = 'Your request is  '.$status;
			$sword = 'Su solicitud es  '.$status;

			$notifData = array('sendFrom' => $uid, 'sendTo' => $requserid, 'n_content' => $nword, 's_content' => $sword, 'ndate' => date('Y-m-d H:i:s'),'status'=>'0', 'action'=>0);
		}
		$joinData = array('req_to' => $uid, 'req_from' => $requserid, 'role' => $role, 'status'=>$status);
		$this->team_model->notification($notifData);

		// Push Notification work start by shambhu
		$notifiReciever = $this->db->where('u_id', $requserid)->get('user')->row();
		if(!empty($notifiReciever->device_token)){
			 
			app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$notifData,'Alert',[],"Alert", $notifiReciever->u_id,$notifiReciever->u_lang);
		}
		// Push Notification work end by shambhu

	}
	function acceptRejectInviteReferee($action=0, $requserid=0, $uid=0,$ref_id=0){
		 
		$notifData ='';
		$joinData ='';
		if($action == 1){
			$this->db->update('lac_refrees',array('status'=>'1'),array('refreeId'=>$ref_id, 'status'=>'0'));
			$lid = $this->db->get_where('lac_refrees', array('refreeId'=>$ref_id, 'ruid'=> $uid))->row()->lId;
			$refereeid=$ref_id;
			$this->insert_leg_ref_mapping($requserid,  $refereeid);
			$nword = $lid;
			$rrrol='league referee';
			$notifData = array('sendFrom' => $uid, 'sendTo' => $requserid, 'n_content' => $nword, 's_content' => $nword, 'reqfor' => $rrrol, 'req_id'=> $ref_id, 'ndate' => date('Y-m-d H:i:s'), 'status'=>'0','action'=>'0', 'leagueId'=>$lid);
			$joinData = array('req_to' => $uid, 'req_from' => $requserid,'role' => $rrrol, 'status'=>'Accept');
		}
		if($action == 0){
			$this->db->where(array('refreeId'=>$ref_id, 'ruid'=> $uid, 'status'=>'0'))->delete('lac_refrees');
			$nword1 = 'reject your invitation..';
			$sword1 = 'ha rechazado la solicitud de unirse como árbitro a la liga';
			$notifData = array('sendFrom' => $uid, 'sendTo' => $requserid, 'n_content' => $nword1, 's_content' => $sword1, 'reqfor' => '','req_id'=>$ref_id, 'ndate' => date('Y-m-d H:i:s'), 'status'=>'0','action'=>'0', 'leagueId'=>$lid);
			$joinData = array('req_to' => $uid, 'req_from' => $requserid, 'status'=>'Reject');
		}
		$this->db->update('lac_notification',array('action'=>'2'),array('req_id'=>$ref_id, 'sendTo'=>$uid));
		$this->team_model->joinRequest($joinData);
		$this->team_model->notification($notifData);

		// Push Notification work start by shambhu
		$notifiReciever = $this->db->where('u_id', $requserid)->get('user')->row();
		if(!empty($notifiReciever->device_token)){
			 
			app_send_push_notification($notifiReciever->device_token, $notifiReciever->device_type, $notifData, 'Alert', [], 'Alert',$notifiReciever->u_id,$notifiReciever->u_lang);
		}
		// Push Notification work end by shambhu
	}
	function insert_leg_ref_mapping($lid, $rid){
		$leagueId = ($this->input->post('leagueId'))?$this->input->post('leagueId'):$lid;
		$refree_id = ($this->input->post('refree_id') && $this->input->post('refree_id')!=0)?$this->input->post('refree_id'):$rid;
		$fieldData = array('league_id'=>$leagueId, 'refree_id'=>$refree_id);
		$ress = $this->db->get_where('lac_refree_mapping', $fieldData)->row();
		if(count($ress)==0)
		{
			$this->db->insert('lac_refree_mapping', $fieldData);
		}
		$msg = '';
		if($this->db->affected_rows() == 1)
		{
			$msg = $this->lang->line('refree_successfully_added');
		}
		elseif($this->db->affected_rows() == -1)
		{
			$msg = "query is failed";
		}
		else
		{
			$msg = "record is not updated";
		}
		return $msg;
	}
	public function get_reg_user($keyword, $start, $last_record, $type = null, $lid = 0)
{
    if ($keyword) {
        $builder = $this->db->table('user');

        // Exclude referees already in lac_refrees for this league
        $subQuery = $this->db->table('lac_refrees')
            ->select('GROUP_CONCAT(ruid)', false)
            ->where('lid', $lid)
            ->groupBy('lid')
            ->getCompiledSelect();

        $builder->where("u_id NOT IN ($subQuery)", null, false);

        // Search by keyword in multiple fields
        $builder->groupStart()
            ->like('name', $keyword)
            ->orLike('u_uname', $keyword)
            ->orLike('u_email', $keyword)
        ->groupEnd();

        $builder->orderBy('name', 'ASC');

        // Apply limit only if type != popup
        if ($type != 'popup') {
            $builder->limit($last_record, $start);
        }

        return $builder->get()->getResult();
    } else {
        return [];
    }
}

	function getRegPlayers($keyword, $team_id, $lon = '', $lat = '', $miles = '')
{
    $builder = $this->db->table('user');
    
    // Base where conditions
    $builder->where("u_id NOT IN (SELECT uid FROM lac_players WHERE teamId = $team_id)");
    $builder->where('u_is_varified', '1');
    $builder->groupStart();
    $builder->like('name', $keyword);
    $builder->orLike('u_email', $keyword);
    $builder->orLike('u_uname', $keyword);
    $builder->groupEnd();
    
    // Distance calculation if coordinates provided
    if ($lon != '' && $lat != '') {
        if ($miles != '' && $miles != 0) {
            $distanceCondition = "(((acos(sin((".$lat."*pi()/180)) * sin((lat*pi()/180))+cos((".$lat."*pi()/180)) * cos((lat*pi()/180)) * cos(((".$lon."- lon)* pi()/180))))*180/pi())*60*1.1515) < ".$miles;
            $builder->where($distanceCondition);
        } else if ($miles == '') {
            $distanceCondition = "(((acos(sin((".$lat."*pi()/180)) * sin((lat*pi()/180))+cos((".$lat."*pi()/180)) * cos((lat*pi()/180)) * cos(((".$lon."- lon)* pi()/180))))*180/pi())*60*1.1515) < 50";
            $builder->where($distanceCondition);
        }
        // For $miles == 0, we don't add any distance condition
    }
    
    return $builder->get()->getResult();
}

	
	function total_reg_user($keyword){
		$this->db->like('name',$keyword);
		$this->db->or_like('u_uname',$keyword);
		$this->db->or_like('u_email',$keyword);
		$this->db->order_by('name', "ASC");
		return $this->db->get('user')->num_rows();
	}
	function get_reg_users()
	{
		$this->db->select('*');
		$this->db->from('user');
		return $this->db->get()->result();
	}

	function check_team_status($status=null,$lid=null,$tid=null,$id=null,$reqfor=null,$not_id=null, $uid=null){
		
		
		if($this->session->userdata('u_id') || $uid)
		  {
			$nword ='';
			$rrrol='';
			$notifiUser ='';
			$selectLeague = $this->db->select('ls.teams,l.uid, ls.noOfPlayers, l.sportId, l.league_name')
					  ->from('lac_leaguestep as ls')
					  ->join('lac_league as l', 'l.lid= ls.leagueId')
					  ->where('ls.leagueId', $lid)
					  ->get()->row();
			$selectTeam = $this->db->select('t_sport, t_uId, t_name')
					  ->from('lac_team')
					  ->where('t_id', $tid)
					  ->get()->row();
			$selectPlayers = $this->db->select('playerId')
					  ->from('lac_players')
					  ->where('teamId', $tid)
					  ->where('pstatus','Active')
					  ->get()->result();
					
		if($status == 1){
			if($selectLeague->sportId == $selectTeam->t_sport){
				 
				$this->db->set('status', $status)->where('id', $id)->update('lac_league_team_mapping');
				$this->db->set('status', 'Accept')->where(array('org_id'=>$lid,'team_id'=>$tid))->update('lac_join_request');
				$nword = $lid;
				$rrrol='league';
			}
		}else{
		   $this->db->where(array('leagueId'=>$lid,'teamId'=>$tid))->delete('lac_league_team_mapping');
		  // echo 'delete request in league maping';
		   $this->db->where(array('org_id'=>$lid,'team_id'=>$tid))->delete('lac_join_request');
		   $nword = 'Your request is rejected .';
		   $sword = 'Su solicitud es rechazada.';
		   
		}
		 
		if($reqfor=='invite team'||$reqfor=='join league'||$reqfor=='league'){
			
			if($status==0){
				$nword2 = $selectTeam->t_name.' team has rejected to join '.$selectLeague->league_name.' league.';
				//$sword2 =  ' ha recibido la notificación de que el equipo '.$selectTeam->t_name.' rechazó unirse a la liga. '.$selectLeague->league_name;
				$sword2 =  "El equipo ".$selectTeam->t_name." ".$selectLeague->league_name." ha rechazado la solicitud de unirse a la liga.";

				$this->db->set(array('action'=>'2', 'n_content'=>$nword, 's_content'=>$sword))->where(array('sendTo' =>$selectTeam->t_uId, 'sendFrom' => $selectLeague->uid,'req_id'=>$id,'action'=>'1','nid'=>$not_id))->update('lac_notification');



				if($not_id){
					$notifiReciever = $this->db->where('u_id', $selectTeam->t_uId)->get('user')->row();
					if(!empty($notifiReciever->device_token)){ 
						$updatedNotifData = $this->db->where('nid', $not_id)->get('lac_notification')->row();
						app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$updatedNotifData,'Alert',[],"Alert",$notifiReciever->u_id,$notifiReciever->u_lang);
					}
				}

 

				$notifData = array('sendFrom' => $selectTeam->t_uId,'sendTo' => $selectLeague->uid, 'n_content' => $nword2, 's_content' => $sword2, 'teamId'=>$tid, 'leagueId'=>$lid, 'reqfor'=>$rrrol,'ndate' => date('Y-m-d H:i:s'), 'req_id'=>$id,'status'=>'0','action' => '0');

				 
				/* $notifiReciever = $this->db->where('u_id', $selectLeague->uid)->get('user')->row();
				if(!empty($notifiReciever->device_token)){ 
					app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$notifData,'Alert',[],"Alert",$notifiReciever->u_id);
				} */
				 

			}else{
				$this->db->set(array('action'=>'2'))->where(array('sendTo' =>$selectTeam->t_uId, 'sendFrom' => $selectLeague->uid,'req_id'=>$id,'action'=>'1','nid'=>$not_id))->update('lac_notification');

				if($not_id){
					$notifiReciever = $this->db->where('u_id',$selectTeam->t_uId)->get('user')->row();
					if(!empty($notifiReciever->device_token)){ 
						$updatedNotifData = $this->db->where('nid', $not_id)->get('lac_notification')->row();
						app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$updatedNotifData,'Alert',[],"Alert",$notifiReciever->u_id,$notifiReciever->u_lang);
					}
				}



				$notifData = array('sendFrom' => $selectTeam->t_uId,'sendTo' => $selectLeague->uid, 'n_content' => $nword, 's_content' => $sword, 'teamId'=>$tid, 'leagueId'=>$lid, 'reqfor'=>$rrrol,'ndate' => date('Y-m-d H:i:s'), 'req_id'=>$id,'status'=>'0','action' => '0');

				/* $notifiReciever = $this->db->where('u_id', $selectLeague->uid)->get('user')->row();
				if(!empty($notifiReciever->device_token)){ 
					app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$notifData,'Alert',[],"Alert",$notifiReciever->u_id);
				} */
			}
		}else if($reqfor=='request league'){
			$rrrol	=	'to league';
			if($status==0){
				$this->db->set(array('action'=>'2', 'n_content'=>$nword, 's_content'=>$sword ))->where(array('sendFrom' =>$selectTeam->t_uId, 'sendTo' => $selectLeague->uid,'req_id'=>$id,'action'=>'1','nid'=>$not_id))->update('lac_notification');

				if($not_id){
					$notifiReciever = $this->db->where('u_id',$selectLeague->uid)->get('user')->row();
					if(!empty($notifiReciever->device_token)){ 
						$updatedNotifData = $this->db->where('nid', $not_id)->get('lac_notification')->row();
						app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$updatedNotifData,'Alert',[],"Alert",$notifiReciever->u_id,$notifiReciever->u_lang);
					}
				}



				$notifData = array('sendTo' => $selectTeam->t_uId,'sendFrom' => $selectLeague->uid, 'n_content' => $nword, 's_content' => $sword,'teamId'=>$tid, 'leagueId'=>$lid, 'reqfor'=>$rrrol,'ndate' => date('Y-m-d H:i:s'), 'req_id'=>$id,'status'=>'0','action' => '0');

				/* $notifiReciever = $this->db->where('u_id', $selectTeam->t_uId)->get('user')->row();
				if(!empty($notifiReciever->device_token)){ 
					app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$notifData,'Alert',[],"Alert",$notifiReciever->u_id);
				} */
			}else{
				 $this->db->delete('lac_notification', array('sendFrom' =>$selectTeam->t_uId, 'sendTo' => $selectLeague->uid,'req_id'=>$id,'action'=>'1','nid'=>$not_id,'reqfor'=>'request league')); 


				$nword = 'Your request is accepted .';
		   		$sword = 'Su solicitud es aceptada.';
 
				
				$notifData2 = array('sendTo' =>$selectTeam->t_uId ,'sendFrom' => $selectLeague->uid, 'n_content' => $nword, 's_content' => $sword, 'reqfor'=>$rrrol,'teamId'=>$tid,'leagueId'=>$lid,'ndate' => date('Y-m-d H:i:s'), 'req_id'=>$id,'status'=>'0','action' => '0');


				$notifiID =	$this->team_model->notification($notifData2);

				$notifiReciever = $this->db->where('u_id', $selectTeam->t_uId)->get('user')->row();
				if(!empty($notifiReciever->device_token)){ 
					$updatedNotifData = $this->db->where('nid', $notifiID)->get('lac_notification')->row();
					app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$updatedNotifData,'Alert',[],"Alert",$notifiReciever->u_id);
				}



				$nword1	 = 	$selectTeam->t_name.' team has been accepted to join '. $selectLeague->league_name .' league';
				$sword1	 = 	$selectTeam->t_name.' El equipo  '.$selectLeague->league_name.'ha aceptado unirse a la liga';
				
				$notifData = array('sendTo' =>$selectLeague->uid ,'sendFrom' => $selectTeam->t_uId, 'n_content' => $nword1, 's_content' => $sword1, 'reqfor'=>'','teamId'=>$tid,'leagueId'=>$lid,'ndate' => date('Y-m-d H:i:s'), 'req_id'=>$id,'status'=>'0','action' => '0');


				/* $notifiReciever = $this->db->where('u_id', $selectTeam->t_uId)->get('user')->row();
				if(!empty($notifiReciever->device_token)){ 
					app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$notifData,'Alert',[],"Alert",$notifiReciever->u_id);
				} */

			}
			 
		}else {
			$this->db->set('action','2')->where(array('sendTo' => $selectLeague->uid,'sendFrom' =>$selectTeam->t_uId,'req_id'=>$id,'action'=>'1','nid'=>$not_id))->update('lac_notification');


			if($not_id){
				$notifiReciever = $this->db->where('u_id',$selectLeague->uid)->get('user')->row();
				if(!empty($notifiReciever->device_token)){ 
					$updatedNotifData = $this->db->where('nid', $not_id)->get('lac_notification')->row();
					app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$updatedNotifData,'Alert',[],"Alert",$notifiReciever->u_id,$notifiReciever->u_lang);
				}
			}



			$notifData = array('sendFrom' => $selectLeague->uid,'sendTo' =>$selectTeam->t_uId , 'n_content' => $nword, 's_content' => $sword, 'reqfor'=>$rrrol,'ndate' => date('Y-m-d H:i:s'), 'req_id'=>$id,'status'=>'0','action' => '0');
		
			
			

		}
		$this->team_model->notification($notifData);

		$notifiReciever = $this->db->where('u_id', $notifData['sendTo'])->get('user')->row();
		if(!empty($notifiReciever->device_token)){ 
			app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$notifData,'Alert',[],"Alert",$notifiReciever->u_id,$notifiReciever->u_lang);
		}



		// Push Notification work start by shambhu
		/* $notifiReciever = $this->db->where('u_id', $notifiUser)->get('user')->row();
		if(!empty($notifiReciever->device_token)){ 
			app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$notifData,'Alert',[],"Alert");
		} */
		// Push Notification work end by shambhu
 

	  }
	}

	function fetch_league_map_data_country(){
		$this->db->select('L.cityId,L.stateId,L.countryId');
		$this->db->from('lac_league as L');
		$this->db->join('lac_leaguestep as M', 'L.lid=M.leagueId');
		$this->db->group_by('L.countryId');
		$this->db->order_by('L.countryId', "ASC");
		return $query = $this->db->get()->result();
	}
	function fetch_league_map_data_state($country){
		$this->db->select('L.cityId,L.stateId,L.countryId');
		$this->db->from('lac_league as L');
		$this->db->join('lac_leaguestep as M', 'L.lid=M.leagueId');
		$this->db->where('L.countryId',$country);
		$this->db->order_by('L.stateId', "ASC");
		$this->db->group_by('L.stateId');
		return $query = $this->db->get()->result();
	}
	function fetch_league_map_data_league($state){
		$this->db->select('L.league_name,L.uri,L.lid, L.league_image, L.league_role, L.league_create_time, M.leagueRules, M.leagueId, L.league_add as cityName, L.cityId,L.stateId,L.countryId');
		$this->db->from('lac_league as L');
		$this->db->join('lac_leaguestep as M', 'L.lid=M.leagueId');
		$this->db->where('L.stateId',$state);
		$this->db->order_by('L.stateId', "ASC");
		return $query = $this->db->get()->result();
	}
	function fetch_league_map_data(){
		$this->db->select('L.league_name,L.lid, L.league_image, L.league_role, L.league_create_time, M.leagueRules, M.leagueId, L.league_add as cityName, L.cityId,L.stateId,L.countryId,L.lat,L.lon');
		$this->db->from('lac_league as L');
		$this->db->join('lac_leaguestep as M', 'L.lid=M.leagueId');
		$this->db->order_by('L.league_create_time', "desc");
		return $query = $this->db->get()->result();
	}
	function get_match_league_detail($league_id){
		$this->db->select('L.league_name,L.lid, L.league_image, L.league_role, L.status, S.sportName,G.gameType, M.teams, M.isPublic, M.leagueRules,LC.type');
		$this->db->from('lac_league as L');
		$this->db->join('lac_leaguestep as M', 'L.lid=M.leagueId');
		$this->db->join('lac_gametype as G', 'L.gameTypeId=G.gameTypeId');
		$this->db->join('lac_sports as S', 'L.sportId=S.sportId');
		$this->db->join('lac_competition as LC', 'M.competition=LC.id');
		$this->db->where( 'L.lid' , $league_id);
		$query = $this->db->get()->row();
		return $query;
	}
	function insert_league_fb(){
		$league=$this->session->userdata('form_data_fb');
		$league_file=$this->session->userdata('form_file_name');
		extract($league);
		$uid = $this->session->userdata('u_id');
		$selectQuery = $this->db->get_where('lac_league', array('uid' => $uid, 'league_name'=> $leagueName))->row();
		$config['upload_path'] = getcwd() . '/assets/league_pic/';
		$config['allowed_types'] = 'gif|jpg|png|jpeg';
		$this->upload->initialize($config);
		if (count($selectQuery) < 1) {
			if($role=='geo')
			{
				$lat_lan	=	json_decode($this->session->userdata('current_address'),true);
				$lat 		= 	isset($lat_lan['geoplugin_latitude'])?$lat_lan['geoplugin_latitude']:0;
				$lon 		= 	isset($lat_lan['geoplugin_longitude'])?$lat_lan['geoplugin_longitude']:0;
				$l_country	=	isset($lat_lan['geoplugin_countryName'])?$lat_lan['geoplugin_countryName']:'';
				$l_state	=	isset($lat_lan['geoplugin_regionName'])?$lat_lan['geoplugin_regionName']:'';
				$l_city		=	isset($lat_lan['geoplugin_city'])?$lat_lan['geoplugin_city']:'';		
				$date = time();
			}
			else
			{
				$lll = explode(',',$address_gaje);
				$l_city = $lll[0];
				$l_state = $lll[1];
				$l_country = $lll[2];
				$this->db->select('*, cities.latitude as c_lat, cities.longitude as c_lon');
				$this->db->from('cities');
				$this->db->join('states' ,'states.stateId = cities.stateId');
				$this->db->join('countries' , 'countries.countryId = states.countryId');
				$this->db->where('cities.cityName',$l_city);
				$this->db->where('states.stateName',trim($l_state));
				$this->db->where('countries.countryName', trim($l_country));
				$result = $this->db->get()->row();
				$lat = $result->c_lat;
				$lon = $result->c_lon;
				$date = time();
			}
		  $league_data = array('league_name' => $leagueName,
			'league_image' => $league_file,
			'sportId' => $leagueSport,
			'gameTypeId' => $leagueGame,
			'countryId' => $l_country,
			'stateId' => $l_state,
			'cityId' => $l_city,
			'league_create_time' => $date,
			'uId' => $uid,
			'status' => 1,
			'league_role' => 'Organizer',
			'league_add' =>$address_gaje,
			'lat' =>$lat,
			'lon' =>$lon);
		 $config_slug = array(
			'field' => 'uri',
			'title' => 'league_name',
			'table' => 'lac_league',
			'id' => 'lid',
			);
		  $this->load->library('slug', $config_slug);
		  $league_data['uri'] = $this->slug->create_uri($league_data);
		  $this->db->insert('lac_league', $league_data);
		  $lid = $this->db->insert_id();
		  $this->db->set('u_roles', 'Organizer')->where('u_id', $uid)->update('user');
		  $this->session->set_userdata('u_roles', 'Organizer');
		  $res['id'] = $lid;
		  $res['slug'] = $league_data['uri'];
		  if ($this->session->userdata('u_roles') == 'Organizer') {
			$orgId = $this->db->get_where('lac_organization', array('uid' => $uid))->row();
		  if($orgId){
			$data = array('org_id' => $orgId->oid, 'league_id' => $lid, 'status' => 'Register');
			$this->db->insert('lac_organization_league_map', $data);
		  }}
		  $res['t'] = 0;
		}
		else
		{
			$res['t'] = 1;
		}
		return $res;
	}
	function match_info(){
		$match_id=$this->uri->segment(2);
		$this->db->select('lm.*,l.*, t1.t_id as f_t_id, t1.t_name as f_t_name, t1.t_image as f_t_image, t2.t_id as s_t_id, t2.t_name as s_t_name, t2.t_image as s_t_image');
		$this->db->from('lac_match_calendar as lm');
		$this->db->join('lac_team as t1', 'lm.team_one=t1.t_id');
		$this->db->join('lac_team as t2', 'lm.team_two=t2.t_id');
		$this->db->join('lac_league as l', 'lm.league_id=l.lid');
		$this->db->where('id',$match_id);
		return $this->db->get()->row();
	}
	function get_players($id){
		$this->db->select('*');
		$this->db->from('lac_players');
		$this->db->where('teamId',$id);
		$this->db->where('pstatus', 'Active');
		return $this->db->get()->result_array();
	}
	public function get_match_score($match_id = 0, $team_id = 0)
{
    $builder = $this->db->table('lac_match_score as lms');
    $builder->select('lms.*, lp.pname, lmm.match_status, lp.schedule_status, u.image');
    $builder->join('lac_players as lp', 'lms.player_id = lp.playerId');
    $builder->join('user as u', 'u.u_id = lp.uid', 'left');
    $builder->join('lac_match_mapping as lmm', 'lms.match_id = lmm.match_id');
    $builder->where('lp.pstatus', 'Active');
    $builder->where('lms.match_id', $match_id);
    $builder->where('lms.team_id', $team_id);

    return $builder->get()->getResultArray();
}

	function get_round($group_id){
		$this->db->select('distinct(round)');
		$this->db->from('lac_match_calendar');
		$this->db->where('group_id',$group_id);
		return $this->db->get()->result();
	}
	function get_league_round($league_id,$group_id){
		$this->db->select('*');
		$this->db->from('lac_league_round');
		$this->db->where('league_id',$league_id);
		$this->db->where('group_id',$group_id);
		return $this->db->get()->result();
	}
	function get_group_round($round,$group_id){
		$this->db->select('round');
		$this->db->from('lac_match_calendar');
		$this->db->where('round',$round);
		$this->db->where('group_id',$group_id);
		$query 	=	$this->db->get();
		if($query->num_rows() > 0){
			return 1;
		}else{
			return 0;
		}
	}
	function get_last_group_round($group_id){
		$this->db->select('max(round)');
		$this->db->from('lac_match_calendar');
		$this->db->where('group_id',$group_id);
		$query 	=	$this->db->get();
		$row	=	$query->result_array();
		return $row[0]['max(round)'];
	}
	public function get_last_round($league_id, $group_id)
{
    $builder = $this->db->table('lac_league_round');
    $builder->selectMax('round');
    $builder->where('league_id', $league_id);
    $builder->where('group_id', $group_id);
    $query = $builder->get();
    $row = $query->getRowArray();

    return $row ? $row['round'] : null;
}

	public function is_round_available($league_id = 0, $group_id = 0, $round = 0)
{
    $builder = $this->db->table('lac_league_round');
    $builder->select('1', false);
    $builder->where('league_id', $league_id);
    $builder->where('group_id', $group_id);
    $builder->where('round', $round);
    $query = $builder->get();

    return $query->getNumRows() == 0;
}

	function addNewSchedule(){
		$league_id	=	$this->input->post('league_id');
		$team_one	=	$this->input->post('l_team_a');
		$team_two	=	$this->input->post('l_team_b');
		$referee	=	$this->input->post('l_refree');
		$field		=	$this->input->post('l_location');
		$mdate		=	$this->input->post('l_date');
		$mtime		=	$this->input->post('l_time');
		$group_id	=	$this->input->post('group_id');
		$round		=	$this->input->post('round');
		if($round == 0){
			$responce	=	 $this->get_last_round($league_id,$group_id);
			if($responce > 0){
				$round = $responce+1;
			}else{
				$round		=	$round+1;
			}
		}else{
			$round		=	$round;
		}
	 
		$leaguedata = $this->db->where('leagueId', $league_id)->get('lac_leaguestep')->row();
		if($leaguedata){
			$competition = $leaguedata->competition;
		}else{
			$competition = $this->input->post('competition');
		}
		


		if($team_one	==	''){
			return $this->lang->line('select_team_one'); 
		} else if($team_two	==	''){
			return $this->lang->line('select_team_two');
		} else if($team_one == $team_two){
			return $this->lang->line('select_diffrent_team');
		} else if($mdate	==	''){
			return $this->lang->line('select_match_date');
		} else if($mtime	==	''){
			return $this->lang->line('select_match_time');
		} else if($referee	==	''){
			return $this->lang->line('select_refree');
		} else if($field	==	''){
			return $this->lang->line('select_field_location');
			die;
		} else{
			$data = array(
					'league_id'		=> 		$this->input->post('league_id'),
					'group_id'		=> 		$this->input->post('group_id'),
					'competition'	=> 		$competition,
					'round'			=> 		$round,
					'team_one'	 	=> 		$team_one,
					'team_two'	 	=> 		$team_two,
					'referee'	 	=> 		$referee,
					'field'	 		=> 		$field,
					'mdate'	 		=> 		$mdate,
					'mtime'	 		=> 		$mtime,
					'match_create_time' => date('Y-m-d H:i:s'),
					'status'	 	=> 		'0',
					'round_type'	=> 		'group',
				);
			$this->db->insert('lac_match_calendar',$data);
			$match_id = $this->db->insert_id();

			$is_round 	=   $this->is_round_available($league_id,$group_id,$round);
			if($is_round == 1){
				$round_data	=	array(
									'league_id'	=> 	$league_id,
									'group_id'	=> 	$group_id,
									'round'		=> 	$round,
									'created_at' => time(),
									'updated_at' => time(),
								);
				$this->db->insert('lac_league_round',$round_data);
			}
			for($i=1;$i<=2;$i++){
					if($i == 1){
						$team_id	=	$team_one;
						$team_type  =   'first_team';
					}else{
						$team_id	=	$team_two;
						$team_type  =   'second_team';
					}
					$this->db->select('playerId');
					$this->db->from('lac_players');
					$this->db->where('teamId', $team_id);
					$this->db->where('pstatus', 'Active');
					$this->db->where('schedule_status', 1);
					$query 	=	$this->db->get();
					if($query->num_rows() > 0){
						foreach($query->result_array() as $row){
							$playerId	=	$row['playerId'];

							$match_data = array(
									'match_id'		=> 		$match_id,
									'team_id'	 	=> 		$team_id,
									'player_id'	 	=> 		$playerId,
									'team_type'	 	=> 		$team_type,
									'group_id'		=> 		$group_id,
									'created'	 	=> 		date('Y-m-d h:i:s'),
								);
							$this->db->insert('lac_match_score',$match_data);
						}
					}
			}
			$match_staus = array(
								'league_id'		=> 		$this->input->post('league_id'),
								'match_id'		=> 		$match_id,
								'group_id'		=> 		$group_id,
								'match_status'	=> 		0,
					);
			$this->db->insert('lac_match_mapping',$match_staus);
			$final_round	=	 $this->get_last_group_round($group_id);
			return 1;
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

	
	
	
	public function get_groups($league_id = null)
{
    if (empty($league_id)) {
        // CI4 way to get URI segment
        $uri = service('uri')->getSegment(2);
    } else {
        $uri = $league_id;
    }

    return $this->db->table('lac_group')
        ->select('*')
        ->where('league_id', $uri)
        ->get()
        ->getResult();
}

	function get_first_group($lid){
		if($lid == ""){
			$uri = $this->uri->segment(2);
		}else{
			$uri	=	$lid;
		}
		$this->db->select('*');
		$this->db->from('lac_group');
		$this->db->where('league_id', $uri);
		$this->db->limit(1);
		return $this->db->get()->result();
	}
	function get_single_group($group_id){
		$this->db->select('*');
		$this->db->from('lac_group');
		$this->db->where('id', $group_id);
		return $this->db->get()->result();
	}
	function league_teams_data($groupId=0,$competition_id=0,$lid=0){
		if($lid > 0){
			$league_id =  $lid;	
		}else{
			if($_POST['lId']){ 
				$league_id = ($_POST['lId'])?$_POST['lId']:$lid;
			}else if($this->uri->segment(3)){
				$league_id = ($this->uri->segment(3))?$this->uri->segment(3):$lid;	
			}   
		}

		 

		$this->db->select('ltm.id,lt.t_id,lt.t_name,lt.t_image,u.u_email,u.u_id,u.name');
		$this->db->from('lac_league_team_mapping as ltm');
		$this->db->join('lac_team as lt', 'ltm.teamId = lt.t_id');
		$this->db->join('user as u', 'u.u_id = lt.t_uid','left');
		
		if((!empty($groupId) && $competition_id == 2) || (!empty($groupId) && $competition_id == 5)){ 
			$this->db->join('lac_group as lg', 'ltm.leagueId = lg.league_id');
			$this->db->where('FIND_IN_SET('.$groupId.', ltm.group_id)'); 
			$this->db->where('lg.id', $groupId);
		}
		 
		$this->db->where('ltm.leagueId', $league_id);
		$this->db->where('ltm.status', '1');
		
		$this->db->where('ltm.disable_status', 1);
		$this->db->order_by('lt.t_name', 'asc');
		$result =  $this->db->get()->result();
		//return $this->db->last_query();
		return $result;
	}
	function updated_league_teams_data($groupId=0,$competition_id=0,$lid=0){
		if($_POST['lId'] == ''){
			$league_id = ($this->uri->segment(3))?$this->uri->segment(3):$lid;
		}else {
			$league_id = ($_POST['lId'])?$_POST['lId']:$lid;
		}
		$this->db->select('ltm.id,lt.t_id,lt.t_name,lt.t_image');
		$this->db->from('lac_league_team_mapping as ltm');
		$this->db->join('lac_team as lt', 'ltm.teamId = lt.t_id');
		$this->db->join('lac_group as lg', 'ltm.leagueId = lg.league_id');
		if($competition_id == 2 || $competition_id == 5){
			$this->db->where('ltm.group_id', $groupId);
		}
		$this->db->where('lg.id', $groupId);
		$this->db->where('ltm.leagueId', $league_id);
		$this->db->where('ltm.status', '1');
		$result =  $this->db->get()->result();
		//return $this->db->last_query();
		return $result;
	}
	function get_group_teams($groupId,$competition_id,$lid=0){

		if($lid == 0){
			$league_id = ($_POST['lId'])?$_POST['lId']:$this->uri->segment(2);
		}else{
			$league_id	=	$lid;
		}
		$isBlank = $this->check_blank_group_team($league_id);
		if(($competition_id == 1 || $competition_id == 3 || $competition_id == 4) && $isBlank > 0){
			//echo "ss";
			$result = $this->assignTeamInFirstGroup($league_id,$groupId);
		}
		//if($competition_id == 2 || $competition_id == 5){
			$query = $this->db->query("SELECT t.t_name as teamName, t.t_id as teamId, t.t_image as teamImage, sum(ms.goal) as goalFor, GROUP_CONCAT(DISTINCT case when t.t_id = ms.team_id then CONVERT((select sum(goal) from lac_match_score where team_id!=t.t_id AND match_id=ms.match_id),CHAR(20)) else null END) as goalsAgainst FROM lac_team as t JOIN lac_match_score as ms On ms.team_id = t.t_id WHERE ms.match_id IN (SELECT id as match_id FROM `lac_match_calendar` WHERE league_id=$league_id AND group_id = $groupId AND (SELECT match_status FROM lac_match_mapping WHERE match_id=ms.match_id AND league_id=$league_id LIMIT 1)=1) group By ms.team_id UNION SELECT lt.t_name as teamName,lt.t_id as teamId,lt.t_image as teamImage,'' as goalFor,'' as goalsAgainst FROM lac_league_team_mapping as ltm INNER JOIN lac_team as lt ON ltm.teamId = lt.t_id INNER JOIN lac_group as lg On ltm.leagueId = lg.league_id WHERE ltm.leagueId = $league_id AND ltm.group_id = $groupId AND lg.id = $groupId AND ltm.status='1'");
		/* }else{
			$query = $this->db->query("SELECT t.t_name as teamName, t.t_id as teamId, t.t_image as teamImage, sum(ms.goal) as goalFor, GROUP_CONCAT(DISTINCT case when t.t_id = ms.team_id then CONVERT((select sum(goal) from lac_match_score where team_id!=t.t_id AND match_id=ms.match_id),CHAR(20)) else null END) as goalsAgainst FROM lac_team as t JOIN lac_match_score as ms On ms.team_id = t.t_id WHERE ms.match_id IN (SELECT id as match_id FROM `lac_match_calendar` WHERE league_id=$league_id AND (SELECT match_status FROM lac_match_mapping WHERE match_id=ms.match_id AND league_id=$league_id LIMIT 1)=1) group By ms.team_id UNION SELECT lt.t_name as teamName,lt.t_id as teamId,lt.t_image as teamImage,'' as goalFor,'' as goalsAgainst FROM lac_league_team_mapping as ltm INNER JOIN lac_team as lt ON ltm.teamId = lt.t_id WHERE ltm.leagueId = $league_id AND ltm.group_id = $groupId AND lg.id = $groupId AND ltm.status='1'");
		} */
		return $query->result();
	}
public function get_league_teams_data($competition_id, $league_id = 0)
{
    if ($competition_id == 2 || $competition_id == 5) {
        $sql = "SELECT t.t_name as teamName, t.t_id as teamId, t.t_image as teamImage,
                       SUM(ms.goal) as goalFor,
                       GROUP_CONCAT(DISTINCT CASE 
                           WHEN t.t_id = ms.team_id 
                           THEN CONVERT((SELECT SUM(goal) 
                                         FROM lac_match_score 
                                         WHERE team_id != t.t_id 
                                           AND match_id = ms.match_id), CHAR(20)) 
                           ELSE NULL END) as goalsAgainst
                FROM lac_team t
                JOIN lac_match_score ms ON ms.team_id = t.t_id
                WHERE ms.match_id IN (
                        SELECT id 
                        FROM lac_match_calendar 
                        WHERE league_id = $league_id
                          AND round_type = 'group'
                          AND group_id != '0'
                          AND (SELECT match_status 
                               FROM lac_match_mapping 
                               WHERE match_id = ms.match_id 
                                 AND league_id = $league_id 
                               LIMIT 1) = 1
                )
                GROUP BY ms.team_id
                UNION
                SELECT lt.t_name as teamName, lt.t_id as teamId, lt.t_image as teamImage,
                       '' as goalFor, '' as goalsAgainst
                FROM lac_league_team_mapping ltm
                INNER JOIN lac_team lt ON ltm.teamId = lt.t_id
                WHERE ltm.leagueId = $league_id
                  AND ltm.group_id != '0'
                  AND ltm.status = '1'";
    } else {
        $sql = "SELECT t.t_name as teamName, t.t_id as teamId, t.t_image as teamImage,
                       SUM(ms.goal) as goalFor,
                       GROUP_CONCAT(DISTINCT CASE 
                           WHEN t.t_id = ms.team_id 
                           THEN CONVERT((SELECT SUM(goal) 
                                         FROM lac_match_score 
                                         WHERE team_id != t.t_id 
                                           AND match_id = ms.match_id), CHAR(20)) 
                           ELSE NULL END) as goalsAgainst
                FROM lac_team t
                JOIN lac_match_score ms ON ms.team_id = t.t_id
                WHERE ms.match_id IN (
                        SELECT id 
                        FROM lac_match_calendar 
                        WHERE league_id = $league_id
                          AND round_type = 'group'
                          AND (SELECT match_status 
                               FROM lac_match_mapping 
                               WHERE match_id = ms.match_id 
                                 AND league_id = $league_id 
                               LIMIT 1) = 1
                )
                GROUP BY ms.team_id
                UNION
                SELECT lt.t_name as teamName, lt.t_id as teamId, lt.t_image as teamImage,
                       '' as goalFor, '' as goalsAgainst
                FROM lac_league_team_mapping ltm
                INNER JOIN lac_team lt ON ltm.teamId = lt.t_id
                WHERE ltm.leagueId = $league_id
                  AND ltm.status = '1'";
    }

    $query = $this->db->query($sql);
    return $query->getResult();
}

	function get_knockout_league_teams_data($competition_id,$lid=0){
		if($this->uri->segment(2) > 0){
			$league_id = $this->uri->segment(2);
		}else if($_POST['lId'] > 0){
			$league_id = $_POST['lId'];
		}else if($lid > 0){
			$league_id = $lid;
		}

		 if($competition_id == 2 || $competition_id == 5){
			$query = $this->db->query("SELECT t.t_name as teamName, t.t_id as teamId, t.t_image as teamImage, sum(ms.goal) as goalFor, GROUP_CONCAT(DISTINCT case when t.t_id = ms.team_id then CONVERT((select sum(goal) from lac_match_score where team_id!=t.t_id AND match_id=ms.match_id),CHAR(20)) else null END) as goalsAgainst FROM lac_team as t JOIN lac_match_score as ms On ms.team_id = t.t_id WHERE ms.match_id IN (SELECT id as match_id FROM `lac_match_calendar` WHERE league_id = $league_id AND round_type = 'knockout' AND (SELECT match_status FROM lac_match_mapping WHERE match_id=ms.match_id AND league_id=$league_id LIMIT 1)=1) group By ms.team_id UNION SELECT lt.t_name as teamName,lt.t_id as teamId,lt.t_image as teamImage,'' as goalFor,'' as goalsAgainst FROM lac_league_team_mapping as ltm INNER JOIN lac_team as lt ON ltm.teamId = lt.t_id WHERE ltm.leagueId = $league_id AND ltm.group_id != '0' AND ltm.status='1'");
		 }else{
			 $query = $this->db->query("SELECT t.t_name as teamName, t.t_id as teamId, t.t_image as teamImage, sum(ms.goal) as goalFor, GROUP_CONCAT(DISTINCT case when t.t_id = ms.team_id then CONVERT((select sum(goal) from lac_match_score where team_id!=t.t_id AND match_id=ms.match_id),CHAR(20)) else null END) as goalsAgainst FROM lac_team as t JOIN lac_match_score as ms On ms.team_id = t.t_id WHERE ms.match_id IN (SELECT id as match_id FROM `lac_match_calendar` WHERE league_id=$league_id AND round_type = 'knockout' AND (SELECT match_status FROM lac_match_mapping WHERE match_id=ms.match_id AND league_id=$league_id LIMIT 1)=1) group By ms.team_id UNION SELECT lt.t_name as teamName,lt.t_id as teamId,lt.t_image as teamImage,'' as goalFor,'' as goalsAgainst FROM lac_league_team_mapping as ltm INNER JOIN lac_team as lt ON ltm.teamId = lt.t_id WHERE ltm.leagueId = $league_id AND ltm.status='1'");
		 }
		return $query->result();
	}
	function get_without_match_group_teams($groupId,$competition_id,$lid=0){
		if($lid == 0){
			$league_id = ($_POST['lId'])?$_POST['lId']:$this->uri->segment(2);
		}else{
			$league_id	=	$lid;
		}
		$this->db->select('lt.t_id as teamId,lt.t_name as teamName,lt.t_image as teamImage');
		$this->db->from('lac_league_team_mapping as ltm');
		$this->db->join('lac_team as lt', 'ltm.teamId = lt.t_id');
		if($competition_id == 2 || $competition_id == 5){
			$this->db->where("FIND_IN_SET($groupId,ltm.group_id) !=", 0);
		}
		$this->db->where('ltm.leagueId', $league_id);
		return $query->result();
	}
	function get_ajax_group_teams($league_id,$groupId=0,$competition_id=0){
		$this->db->select('ltm.id,lt.t_id,lt.t_name,lt.t_image');
		$this->db->from('lac_league_team_mapping as ltm');
		$this->db->join('lac_team as lt', 'ltm.teamId = lt.t_id');
		$this->db->where('ltm.status', '1');
		$this->db->where('ltm.leagueId', $league_id);
		return $this->db->get()->result();
	}
	function getLastSchedule($round,$group_id){
		$uri = $this->input->post('uri');
		$this->db->select('MC.* ,rf.*, T1.t_name as f_team , T2.t_name as s_team , T1.t_image as f_image , T2.t_image as s_image ,F.fieldName,F.fieldLocation');
		$this->db->from('lac_match_calendar MC');
		$this->db->join('lac_team T1', 'T1.t_id = MC.team_one');
		$this->db->join('lac_team T2', 'T2.t_id = MC.team_two');
		$this->db->join('lac_fields F', 'MC.field = F.id','left', true);
		$this->db->join('lac_refrees rf', 'MC.referee = rf.refreeId','left', true);
		$this->db->where('MC.league_id' , $uri);
		$this->db->where('MC.group_id' , $group_id);
		$this->db->where('MC.round_type' , 'group');
		if($round){
			$this->db->where('round',$round);
		}
		$this->db->order_by('round','ASC');
		if($round==''){
			$this->db->group_by('round');
		}
		$query 	=	$this->db->get();
		return $query->result();
    }
	function deleteMatch($id,$group_id,$round){
		$this->db->where('id', $id);
		$this->db->delete('lac_match_calendar');
		$this->db->where('match_id', $id);
		$this->db->delete('lac_match_score');
		$this->db->where('match_id', $id);
		$this->db->delete('lac_match_mapping');
		$final_ro	=	 $this->get_group_round($round,$group_id);
		$last_round	=	 $this->get_last_group_round($group_id);
		echo $final_ro.",".$last_round;
	}
	
	public function deleteMatchByApi($id = 0, $knockout = '')
{
    if (!empty($knockout)) {
        $this->db->table('lac_knockout')->where('match_id', $id)->delete();
    }

    $this->db->table('lac_match_calendar')->where('id', $id)->delete();
    $this->db->table('lac_match_score')->where('match_id', $id)->delete();
    return $this->db->table('lac_match_mapping')->where('match_id', $id)->delete();
}

	
	
	public function addGroup($group_name, $league_id, $competitionApp = 0)
{
    if (!empty($group_name)) {
        $data = [
            'league_id'   => $league_id,
            'competition' => $competitionApp,
            'group_name'  => $group_name,
            'created'     => time(),
            'updated'     => time(),
        ];

        // Using CI4 query builder
        $this->db->table('lac_group')->insert($data);

        return $this->db->insertID(); // Get last insert ID
    }
}

	public function updateGroup($id, $group_name)
{
    $data = [
        'group_name' => $group_name,
        'updated'    => time(),
    ];

    return $this->db->table('lac_group')
                    ->where('id', $id)
                    ->update($data);
}

	function check_group_team($group_id,$team_id,$league_id){
		$var = explode(",", $group_id);
		$this->db->select('*');
		$this->db->from('lac_league_team_mapping');
		$this->db->where('leagueId', $league_id);
		$this->db->where('teamId', $team_id);
		$this->db->where('group_id', $var[0]);
		$this->db->or_where('group_id', $var[1]);
		$query 	=	$this->db->get();
		if($query->num_rows() == null){
			return 1;
		}else{
			return 0;
		}
	}
	
	public function updateTeamGroup($g_id, $group_id, $map_id, $team_id, $league_id)
{
    $db = \Config\Database::connect();

    if (!$map_id) {
        $builder = $db->table('lac_league_team_mapping');
        $builder->where('leagueId', $league_id);
        $builder->where('teamId', $team_id);
        $maping = $builder->get()->getRow();
        $map_id = $maping ? $maping->id : null;
    }

    $is_team_availability = $this->check_team_availability($g_id, $league_id, $team_id);

    if ($is_team_availability == 1) {
        if ($group_id == '') {
            $builder = $db->table('lac_league_team_mapping');
            $builder->where('teamId', $team_id)
                    ->where('leagueId', $league_id)
                    ->update(['group_id' => 0]);

            return 'SUCCESS';
        } else {
            $builder = $db->table('lac_league_team_mapping');
            $builder->where('id', $map_id)
                    ->update(['group_id' => $group_id]);

            return 'SUCCESS';
        }
    } else {
        return 'ERROR';
    }
}

	function updateTeamGroupOnAccept($team_id, $league_id, $group_id, $status = 0){
		$data = array(
					'group_id'	 => 	$group_id,
					'teamId'	 => 	$team_id,
					'leagueId'	 => 	$league_id,
					// 'status'	 => 	$status
				);
		// prd($data);
		$this->db->insert('lac_league_team_mapping', $data);
	}

	/* function updateTeamGroup1(){
	
		$is_team_availability	=	$this->check_team_availability($g_id,$league_id,$team_id);
		if($is_team_availability == 1){
			if($group_id == ''){
				$data = array(
					'group_id'	 => 	0,
				);
				$this->db->where('teamId', $team_id);
				$this->db->where('leagueId', $league_id);
				$this->db->update('lac_league_team_mapping', $data);
				echo 1;
			}else{
				
				$data = array(
					'group_id'	 => 	$group_id,
				);
				$this->db->where('id', $map_id);
				$this->db->update('lac_league_team_mapping', $data);
				echo 1;
			
			}
		}else{
			echo 'Attention! You can not uncheck this team. This is already scheduled with some matches. Please firstly delete the matches of that team.';
		}
	} */




	public function check_match_availability($group_id = 0, $league_id = 0)
{
    $builder = $this->db->table('lac_match_calendar');
    $builder->select('1', false);
    $builder->where('group_id', $group_id);
    $builder->where('league_id', $league_id);

    $query = $builder->get();

    return $query->getNumRows() == 0;
}


public function check_team_availability($group_id, $league_id, $team_id)
{
    $builder = $this->db->table('lac_match_calendar');
    $builder->select('id');
    $builder->where('group_id', $group_id);
    $builder->where('league_id', $league_id);
    $builder->groupStart()
        ->where('team_one', $team_id)
        ->orWhere('team_two', $team_id)
        ->groupEnd();

    $query = $builder->get();

    if ($query->getNumRows() == 0) {
        return 1; // Available
    } else {
        return 0; // Not available
    }
}

	public function deleteGroup($id, $league_id)
{
    $status = $this->check_match_availability($id, $league_id);

    if ($status) {
        // Delete from lac_group
        $this->db->table('lac_group')->where('id', $id)->delete();

        // Delete related entries in other tables
        $this->db->table('lac_match_calendar')->where('group_id', $id)->delete();
        $this->db->table('lac_match_score')->where('group_id', $id)->delete();
        $this->db->table('lac_match_mapping')->where('group_id', $id)->delete();

        // Update lac_league_team_mapping to reset group_id
        $this->db->table('lac_league_team_mapping')
                 ->where('group_id', $id)
                 ->update(['group_id' => 0]);

        return true;
    } else {
        return false;
    }
}
public function getLeaguePlayerGoals($league_id, $start = 0, $last_record = 5)
{
    $builder = $this->db->table('lac_match_mapping lmm')
        ->select('lp.playerId, lp.pname, lp.uid, us.image, us.uri, SUM(lms.goal) as totalGoals', false)
        ->distinct()
        ->join('lac_match_calendar lmc', 'lmm.match_id = lmc.id')
        ->join('lac_match_score lms', 'lms.match_id = lmm.match_id')
        ->join('lac_players lp', 'lp.playerId = lms.player_id')
        ->join('user us', 'us.u_id = lp.uid')
        ->where('lmm.match_status', 1)
        ->where('lmm.league_id', $league_id)
        ->where('lmc.round_type', 'group')
        ->groupBy('lp.playerId')
        ->orderBy('totalGoals', 'DESC')
        ->orderBy('lp.pname', 'ASC')
        ->limit($last_record, $start);

    $query = $builder->get();

    $result = [];

    if ($query->getNumRows() > 0) {
        foreach ($query->getResult() as $row) {
            if ($row->totalGoals > 0) {
                $result[] = $row;
            }
        }
    }

    return $result;
}

	function updateMatchInfo(){
		$league_id 	= 	$this->input->post('league_id');
		$id 	  	= 	$this->input->post('id');
		$round 		= 	$this->input->post('txt_round');
		$group_id 	= 	$this->input->post('group_id');
		$txt_team1	= 	$this->input->post('txt_team1');
		$txt_team2  = 	$this->input->post('txt_team2');
		$txt_date	= 	$this->input->post('txt_date');
		$txt_time   = 	$this->input->post('txt_time');
		$txt_field  = 	$this->input->post('txt_field');
		$txt_refere = 	$this->input->post('txt_refere');
		$team_one	=	$this->get_team1_id($id);
		$team_two	=	$this->get_team2_id($id);
		if($round == 0){
			$responce	=	 $this->get_last_round($league_id,$group_id);
			if($responce > 0){
				$round = $responce+1;
			}else{
				$round		=	$round+1;
			}
		}else{
			$round		=	$round;
		}
			$data = array(
					'round'	 	 => 	$round,
					'team_one'	 => 	$txt_team1,
					'team_two'	 => 	$txt_team2,
					'referee'	 => 	$txt_refere,
					'field'	 	 => 	$txt_field,
					'mdate'		 => 	$txt_date,
					'mtime'		 => 	$txt_time,
				);
			$this->db->where('id', $id);
			$this->db->update('lac_match_calendar', $data);

			$is_round 	=   $this->is_round_available($league_id,$group_id,$round);
			if($is_round == 1){
				$round_data	=	array(
									'league_id'	=> 	$league_id,
									'group_id'	=> 	$group_id,
									'round'		=> 	$round,
									'created_at' => time(),
									'updated_at' => time(),
								);
				$this->db->insert('lac_league_round',$round_data);
			}

			if($txt_team1 != $team_one && $txt_team2 == $team_two){
				$this->db->where('match_id', $id);
				$this->db->where('team_id', $team_one);
				$this->db->delete('lac_match_score');
				for($i=1;$i<=1;$i++){
					$team_id	=	$txt_team1;
					$team_type  =   'first_team';
					$this->db->select('playerId');
					$this->db->from('lac_players');
					$this->db->where('teamId', $team_id);
					$this->db->where('pstatus', 'Active');
					$this->db->where('schedule_status', 1);
					$query 	=	$this->db->get();
					if($query->num_rows() > 0){
						foreach($query->result_array() as $row){
							$playerId	=	$row['playerId'];
							$match_data = array(
									'match_id'		=> 		$id,
									'team_id'	 	=> 		$team_id,
									'player_id'	 	=> 		$playerId,
									'team_type'	 	=> 		$team_type,
									'group_id'		=> 		$group_id,
									'created'	 	=> 		date('Y-m-d h:i:s'),
								);
							$this->db->insert('lac_match_score',$match_data);
						}
					}
				}
			} else if($txt_team1 == $team_one && $txt_team2 != $team_two){
				$this->db->where('match_id', $id);
				$this->db->where('team_id', $team_two);
				$this->db->delete('lac_match_score');
				for($i=1;$i<=1;$i++){
					$team_id	=	$txt_team2;
					$team_type  =   'second_team';
					$this->db->select('playerId');
					$this->db->from('lac_players');
					$this->db->where('teamId', $team_id);
					$this->db->where('pstatus', 'Active');
					$this->db->where('schedule_status', 1);
					$query 	=	$this->db->get();
					if($query->num_rows() > 0){
						foreach($query->result_array() as $row){
							$playerId	=	$row['playerId'];
							$match_data = array(
									'match_id'		=> 		$id,
									'team_id'	 	=> 		$team_id,
									'player_id'	 	=> 		$playerId,
									'team_type'	 	=> 		$team_type,
									'group_id'		=> 		$group_id,
									'created'	 	=> 		date('Y-m-d h:i:s'),
								);
							$this->db->insert('lac_match_score',$match_data);
						}
					}
				}
			} else if($txt_team1 != $team_one && $txt_team2 != $team_two){
				$this->db->where('match_id', $id);
				$this->db->delete('lac_match_score');
				for($i=1;$i<=2;$i++){
					if($i == 1){
						$team_id	=	$txt_team1;
						$team_type  =   'first_team';
					}else if($i == 2){
						$team_id	=	$txt_team2;
						$team_type  =   'second_team';
					}
					$this->db->select('playerId');
					$this->db->from('lac_players');
					$this->db->where('teamId', $team_id);
					$this->db->where('pstatus', 'Active');
					$this->db->where('schedule_status', 1);
					$query 	=	$this->db->get();
					if($query->num_rows() > 0){
						foreach($query->result_array() as $row){
							$playerId	=	$row['playerId'];
							$match_data = array(
									'match_id'		=> 		$id,
									'team_id'	 	=> 		$team_id,
									'player_id'	 	=> 		$playerId,
									'team_type'	 	=> 		$team_type,
									'group_id'		=> 		$group_id,
									'created'	 	=> 		date('Y-m-d h:i:s'),
								);
							$this->db->insert('lac_match_score',$match_data);
						}
					}
				}
			}

			$this->db->select('MC.id,MC.mdate,MC.mtime,rf.refreeName, T1.t_name as f_team , T2.t_name as s_team , T1.t_image as f_image , T2.t_image as s_image ,F.fieldName,F.fieldLocation');
			$this->db->from('lac_match_calendar MC');
			$this->db->join('lac_team T1', 'T1.t_id = MC.team_one');
			$this->db->join('lac_team T2', 'T2.t_id = MC.team_two');
			$this->db->join('lac_fields F', 'MC.field = F.id','left', true);
			$this->db->join('lac_refrees rf', 'MC.referee = rf.refreeId','left', true);
			$this->db->where('MC.id' , $id);
			$query 	=	$this->db->get();
			foreach($query->result_array() as $row){
				$team_1			=	$row['f_team'];
				$team_2			=	$row['s_team'];
				$team_1_image	=	$row['f_image'];
				$team_2_image	=	$row['s_image'];
				$date			=	$row['mdate'];
				$time			=	$row['mtime'];
				$field			=	$row['fieldLocation'];
				$refree			=	$row['refreeName'];
			}
			echo $team_1."/".$team_2."/".$team_1_image."/".$team_2_image."/".$date."/".$time."/".$field."/".$refree."/0";
	}

public function updateMatchInfoByApi($post)
{
    $league_id  = $post['league_id'];
    $id         = $post['match_id'];
    $round      = $post['round'];
    $txt_team1  = $post['l_team_a'];
    $txt_team2  = $post['l_team_b'];
    $txt_date   = $post['l_date'];
    $txt_time   = $post['l_time'];
    $txt_field  = $post['l_location'];
    $txt_refere = $post['l_refree'];

    // Get current team ids
    $team_one = $this->get_team1_id($id);
    $team_two = $this->get_team2_id($id);

    // Validation
    $error = [];
    if ($txt_team1 == '') $error['team_a'] = lang('select_team_one');
    if ($txt_team2 == '') $error['team_b'] = lang('select_team_two');
    if (!empty($txt_team1) && !empty($txt_team2) && $txt_team1 == $txt_team2) $error['teams'] = lang('select_diffrent_team');
    if ($txt_date == '') $error['date'] = lang('select_match_date');
    if ($txt_time == '') $error['time'] = lang('select_match_time');
    if ($txt_field == '') $error['location'] = lang('select_field_location');

    if (!empty($error)) return ['errors' => $error];

    // Get group_id
    $group_id = $this->db->table('lac_match_calendar')->where('id', $id)->get()->getRow()->group_id;

    // Handle round
    if ($round == 0) {
        $response = $this->get_last_round($league_id, $group_id);
        $round = ($response > 0) ? $response + 1 : 1;
    }

    // Update match calendar
    $data = [
        'round'      => $round,
        'team_one'   => $txt_team1,
        'team_two'   => $txt_team2,
        'referee'    => $txt_refere,
        'field'      => $txt_field,
        'mdate'      => $txt_date,
        'mtime'      => $txt_time,
    ];

    $updatedSuccess = $this->db->table('lac_match_calendar')->where('id', $id)->update($data);

    // Check if round exists
    $is_round = $this->is_round_available($league_id, $group_id, $round);
    if ($is_round == 1) {
        $round_data = [
            'league_id'  => $league_id,
            'group_id'   => $group_id,
            'round'      => $round,
            'created_at' => time(),
            'updated_at' => time(),
        ];
        $this->db->table('lac_league_round')->insert($round_data);
    }

    // Update match scores
    $teams_to_update = [];
    if ($txt_team1 != $team_one && $txt_team2 == $team_two) $teams_to_update[] = ['team_id' => $team_one, 'new_team_id' => $txt_team1, 'team_type' => 'first_team'];
    if ($txt_team1 == $team_one && $txt_team2 != $team_two) $teams_to_update[] = ['team_id' => $team_two, 'new_team_id' => $txt_team2, 'team_type' => 'second_team'];
    if ($txt_team1 != $team_one && $txt_team2 != $team_two) {
        $teams_to_update[] = ['team_id' => $team_one, 'new_team_id' => $txt_team1, 'team_type' => 'first_team'];
        $teams_to_update[] = ['team_id' => $team_two, 'new_team_id' => $txt_team2, 'team_type' => 'second_team'];
    }

    foreach ($teams_to_update as $team) {
        // Delete old match_score
        $builder = $this->db->table('lac_match_score');
        $builder->where('match_id', $id);
        $builder->where('team_id', $team['team_id']);
        $builder->delete();

        // Get players of new team
        $players = $this->db->table('lac_players')
            ->select('playerId')
            ->where('teamId', $team['new_team_id'])
            ->where('pstatus', 'Active')
            ->where('schedule_status', 1)
            ->get()
            ->getResultArray();

        // Insert match_score for players
        foreach ($players as $row) {
            $match_data = [
                'match_id'  => $id,
                'team_id'   => $team['new_team_id'],
                'player_id' => $row['playerId'],
                'team_type' => $team['team_type'],
                'group_id'  => $group_id,
                'created'   => date('Y-m-d H:i:s'),
            ];
            $this->db->table('lac_match_score')->insert($match_data);
        }
    }

    if ($updatedSuccess) {
        return ['update' => $id];
    }
}


	
	function fetch_ajax_team_match_calander($uri,$round,$groupId){
		$this->db->select('MC.* ,rf.*, T1.t_name as f_team , T2.t_name as s_team , T1.t_image as f_image , T2.t_image as s_image ,F.fieldName,F.fieldLocation');
		$this->db->from('lac_match_calendar MC');
		$this->db->join('lac_team T1', 'T1.t_id = MC.team_one');
		$this->db->join('lac_team T2', 'T2.t_id = MC.team_two');
		$this->db->join('lac_fields F', 'MC.field = F.id','left', true);
		$this->db->join('lac_refrees rf', 'MC.referee = rf.refreeId','left', true);
		$this->db->where('MC.league_id' , $uri);
		$this->db->where('MC.group_id' , $groupId);
		if($round){
			$this->db->where('round',$round);
		}
		$this->db->order_by('round','ASC');
		if($round==''){
			$this->db->group_by('round');
		}
		return $this->db->get()->result();
	}
	public function get_team_1_total_goals($match_id, $team_id)
{
    $builder = $this->db->table('lac_match_score as lms');
    $builder->select('lms.goal');
    $builder->join('lac_players as lp2', 'lms.player_id = lp2.playerId');
    $builder->where('lms.match_id', $match_id);
    $builder->where('lms.team_id', $team_id);
    $builder->where('lp2.pstatus', 'Active');
    $builder->where('lp2.schedule_status', 1);

    $query = $builder->get()->getResultArray();

    $total_goal = 0;
    foreach ($query as $row) {
        $total_goal += $row['goal'];
    }

    return $total_goal;
}

	function get_team_2_total_goals($team_id){
		$this->db->select('goal');
		$this->db->from('lac_players');
		$this->db->where('teamId',$team_id);
		$this->db->where('pstatus', 'Active');
		$this->db->where('schedule_status', 1);
		$query 	=	$this->db->get();
		$total_goal = '';
		foreach($query->result_array() as $row){
			$total_goal	+=	$row['goal'];
		}
		return $total_goal;
	}
	function showMatchSchedule($league_id){
		$this->db->select('MC.id,MC.league_id,MC.mdate,MC.mtime, T1.t_name as f_team , T2.t_name as s_team , T1.t_image as f_image , T2.t_image as s_image');
		$this->db->from('lac_match_calendar MC');
		$this->db->join('lac_team T1', 'T1.t_id = MC.team_one');
		$this->db->join('lac_team T2', 'T2.t_id = MC.team_two');
		$this->db->where('MC.league_id' , $league_id);
		return $this->db->get()->result();
	}
	function getMatchRounds($match_id){
		$this->db->select('id');
		$this->db->from('lac_knockout');
		$this->db->where('match_id', $match_id);
		$query 	=	$this->db->get();
		if($query->num_rows() > 0){
			return 1;
		}else{
			return 0;
		}
	}
	function get_knockout_rounds($match_id){
		$this->db->select('*');
		$this->db->from('lac_knockout');
		$this->db->where('match_id', $match_id);
		$query 	=	$this->db->get();
		if($query->num_rows() > 0){
			return 1;
		}else{
			return 0;
		}
	}
	function dlete_knockout_Round(){
		$match_id = $this->input->post('match_id');
		$this->db->where('match_id', $match_id);
		$this->db->delete('lac_knockout');
		$this->db->where('id', $match_id);
		$this->db->delete('lac_match_calendar');
		$this->db->where('match_id', $match_id);
		$this->db->delete('lac_match_score');
		$this->db->where('match_id', $match_id);
		$this->db->delete('lac_match_mapping');
	}
	function addRound(){
		$league_id	=	$this->input->post('league_id');
		$team_one	=	$this->input->post('l_team_a');
		$team_two	=	$this->input->post('l_team_b');
		$referee	=	$this->input->post('l_refree');
		$field		=	$this->input->post('l_location');
		$mdate		=	$this->input->post('l_date');
		$mtime		=	$this->input->post('l_time');
		$round_type	=	$this->input->post('round_type');
		$competition_id	=	$this->input->post('competition_id');
		$edit_match_id	=	$this->input->post('match_id');
		if($team_one	==	''){
			echo $this->lang->line('select_team_one');
		} else if($team_two	==	''){
			echo $this->lang->line('select_team_two');
		} else if($team_one == $team_two){
			echo $this->lang->line('select_diffrent_team');
		} else if($mdate	==	''){
			echo $this->lang->line('select_match_date');
		} else if($mtime	==	''){
			echo $this->lang->line('select_match_time');

		} else if($referee	==	''){
			echo $this->lang->line('select_refree');
		} else if($field	==	''){
			echo $this->lang->line('select_field_location');
		} else{
			$data = array(
					'league_id'		=> 		$this->input->post('league_id'),
					'group_id'		=> 		$this->input->post('group_id'),
					'round_type'	=> 		$round_type,
					'competition'	=> 		$competition_id,
					'team_one'	 	=> 		$team_one,
					'team_two'	 	=> 		$team_two,
					'referee'	 	=> 		$referee,
					'field'	 		=> 		$field,
					'mdate'	 		=> 		$mdate,
					'match_create_time' => date('Y-m-d H:i:s'),
					'mtime'	 		=> 		$mtime,
					'status'	 	=> 		'0',
				);
				
			if($edit_match_id > 0){
				
				$this->db->where('id',$edit_match_id)->update('lac_match_calendar',$data);
				$this->db->where('match_id',$edit_match_id)->delete('lac_match_mapping');
				$this->db->where('match_id',$edit_match_id)->delete('lac_knockout');
				$this->db->where('match_id',$edit_match_id)->delete('lac_match_score'); 
				$match_id = $edit_match_id;
				
				
				
			}else{ 
				$this->db->insert('lac_match_calendar',$data);
				//$match_id = $this->db->last_query();
				$match_id = $this->db->insert_id();
			}
			 
			for($i=1;$i<=2;$i++){
					if($i == 1){
						$team_id	=	$team_one;
						$team_type  =   'first_team';
					}else{
						$team_id	=	$team_two;
						$team_type  =   'second_team';
					}
					$this->db->select('playerId');
					$this->db->from('lac_players');
					$this->db->where('teamId', $team_id);
					$this->db->where('pstatus', 'Active');
					$this->db->where('schedule_status', 1);
					$query 	=	$this->db->get();
					if($query->num_rows() > 0){
						foreach($query->result_array() as $row){
							$playerId	=	$row['playerId'];

							$match_data = array(
									'match_id'		=> 		$match_id,
									'team_id'	 	=> 		$team_id,
									'player_id'	 	=> 		$playerId,
									'team_type'	 	=> 		$team_type,
									'group_id'		=> 		0,
									'created'	 	=> 		date('Y-m-d h:i:s'),
								);
							$this->db->insert('lac_match_score',$match_data);
						}
					}
			}
			$match_staus = array(
								'league_id'		=> 		$this->input->post('league_id'),
								'match_id'		=> 		$match_id,
								'group_id'		=> 		0,
								'match_status'	=> 		0,
					);
			$this->db->insert('lac_match_mapping',$match_staus);
			 
			$data1 = array(
							'league_id'		=> 		$league_id,
							'match_id'		=> 		$match_id,
							'created'	 	=> 		time(),
							'updated'	 	=> 		time(),
						);
				$this->db->insert('lac_knockout',$data1);
				$insert_id = $this->db->insert_id();
			echo $insert_id.",1";
		}
	}
	function getLeagueRounds($league_id) {
    $builder = $this->db->table('lac_knockout LK');
    $builder->select('LK.*, MC.team_one, MC.team_two, MC.mdate, MC.mtime, T1.t_name as f_team, T2.t_name as s_team, T1.t_image as f_image, T2.t_image as s_image, lmm.match_status');
    $builder->join('lac_match_calendar MC', 'MC.id = LK.match_id');
    $builder->join('lac_team T1', 'T1.t_id = MC.team_one');
    $builder->join('lac_team T2', 'T2.t_id = MC.team_two');
    $builder->join('lac_match_mapping lmm', 'LK.match_id = lmm.match_id');
    $builder->where('LK.league_id', $league_id);
    $builder->where('MC.round_type', 'knockout');
    
    return $builder->get()->getResult();
}
	function getSingleLeagueRounds($league_id,$round_id){
		$this->db->select('LK.*, MC.team_one, MC.team_two, MC.mdate, MC.mtime, T1.t_name as f_team , T2.t_name as s_team , T1.t_image as f_image , T2.t_image as s_image, lmm.match_status');
		$this->db->from('lac_knockout LK');
		$this->db->join('lac_match_calendar MC', 'MC.id = LK.match_id');
		$this->db->join('lac_team T1', 'T1.t_id = MC.team_one');
		$this->db->join('lac_team T2', 'T2.t_id = MC.team_two');
		$this->db->join('lac_match_mapping lmm', 'LK.match_id = lmm.match_id');
		$this->db->where('LK.id', $round_id);
		$this->db->where('LK.league_id', $league_id);
		$this->db->where('MC.round_type','knockout');
		return $this->db->get()->result();
	}
	function setRoundPosition(){
		$id = $this->input->post('id');
		$x = $this->input->post('x');
		$y = $this->input->post('y');
		$z = $this->input->post('z');

		$data = array(
				'point_x'	 => 	$x,
				'point_y'	 => 	$y,
				'z_index'	 => 	$z,
				'updated'	 => 	time(),
			);
		$this->db->where('match_id', $id);
		$this->db->update('lac_knockout', $data);
		echo "success";
	}
	function setImgRoundPosition(){
		$league_id = $this->input->post('league_id');
		$id = $this->input->post('id');
		$imgId = $this->input->post('imgId');
		$imgPath = $this->input->post('imgPath');
		$type = $this->input->post('type');
		$x = $this->input->post('x');
		$y = $this->input->post('y');
		if($type == 'insert'){
			$data = array(
					'img_id'	 => 	$imgId,
					'img_path'	 => 	$imgPath,
					'league_id'	 => 	$league_id,
					'point_x'	 => 	$x,
					'point_y'	 => 	$y,
					'created'	 => 	time(),
					'updated'	 => 	time(),
				);
			$this->db->insert('lac_knockout_img', $data);
			$insert_id = $this->db->insert_id();
			echo $insert_id;
		}else{
			$data = array(
					'point_x'	 => 	$x,
					'point_y'	 => 	$y,
					'updated'	 => 	time(),
				);
			$this->db->where('id', $id);
			$this->db->update('lac_knockout_img', $data);
			echo $id;
		}
	}
	function get_knockout_img($league_id){
		$this->db->select('*');
		$this->db->from('lac_knockout_img');
		$this->db->where('league_id' , $league_id);
		return $this->db->get()->result();
	}
	public function get_match_status($match_id)
{
    return $this->db->table('lac_match_mapping')
              ->select('match_status')
              ->where('match_id', $match_id)
              ->get()
              ->getResultArray();
}

	public function changeMatchStatus($match_id,$app = true)
{
    $get_status = $this->get_match_status($match_id);

    if (isset($get_status[0]['match_status']) && $get_status[0]['match_status'] == 0) {
        // Update lac_match_mapping
        $this->db->table('lac_match_mapping')
                 ->where('match_id', $match_id)
                 ->update([
                     'match_id' => $match_id,
                     'match_status' => 1
                 ]);

        // Update lac_match_calendar
        $this->db->table('lac_match_calendar')
                 ->where('id', $match_id)
                 ->update([
                     'match_finish_time' => date('Y-m-d H:i:s')
                 ]);

        // Flash message if needed
        if (!$app) {
            session()->setFlashdata('success_message', lang('App.Match_finished_successfully'));
        }

        return 1;
    } else {
        return 0;
    }
}

	function showMatchStatics($group_id,$league_id,$team_id){
		$this->db->select('lmm .*, lms.match_id,lms.team_id,lms.player_id,lms.team_type,lms.goal');
		$this->db->from('lac_match_mapping lmm');
		$this->db->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
		$this->db->where('lmm.match_status', 1);
		$this->db->where('lmm.group_id', $group_id);
		$this->db->where('lmm.league_id', $league_id);
		$this->db->where('lms.team_id', $team_id);
		return $this->db->get()->result();

	}
	function totalPlayMatch($group_id,$league_id,$team_id){
		$this->db->select('distinct(lmm.id)');
		$this->db->from('lac_match_mapping lmm');
		$this->db->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
		$this->db->where('lmm.match_status', 1);
		$this->db->where('lmm.group_id', $group_id);
		$this->db->where('lmm.league_id', $league_id);
		$this->db->where('lms.team_id', $team_id);
		$query 	=	$this->db->get();
		$total = $query->num_rows();
		return $total;
	}
	function totalTeamGoals($group_id,$league_id,$team_id){
		$this->db->select('lmm.id,lms.goal');
		$this->db->from('lac_match_mapping lmm');
		$this->db->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
		$this->db->where('lmm.match_status', 1);
		$this->db->where('lmm.group_id', $group_id);
		$this->db->where('lmm.league_id', $league_id);
		$this->db->where('lms.team_id', $team_id);
		$query 	=	$this->db->get();
		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){
				$total_goal	+=	$row['goal'];
			}
			return $total_goal;
		}else{
			return 0;
		}
	}
	function totalAgainstGoals($group_id,$league_id,$team_id){
		$this->db->select('lmm.id,lms.goal');
		$this->db->from('lac_match_mapping lmm');
		$this->db->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
		$this->db->where('lmm.match_status', 1);
		$this->db->where('lmm.group_id', $group_id);
		$this->db->where('lmm.league_id', $league_id);
		$this->db->where('lms.team_id !=', $team_id);
		$query 	=	$this->db->get();
		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){
				$total_against_goal	+=	$row['goal'];
			}
			return $total_against_goal;
		}else{
			return 0;
		}
	}
	function totalGroupMatch($group_id,$league_id,$team_id){
		$this->db->select('distinct(lmm.match_id)');
		$this->db->from('lac_match_mapping lmm');
		$this->db->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
		$this->db->where('lmm.match_status', 1);
		$this->db->where('lmm.group_id', $group_id);
		$this->db->where('lmm.league_id', $league_id);
		$this->db->where('lms.team_id', $team_id);
		return $this->db->get()->result();
		 //$this->db->last_query() ;
	}
	function matchResult($match_id,$team_id){
		$this->db->select('goal');
		$this->db->from('lac_match_score');
		$this->db->where('match_id', $match_id);
		$this->db->where('team_id', $team_id);
		$query 	=	$this->db->get();
		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){
					$team1_goals +=	$row['goal'];
			}
			return $team1_goals;
		}else{
			return 0;
		}
	}
	function matchResult2($match_id,$team_id){
		$this->db->select('goal');
		$this->db->from('lac_match_score');
		$this->db->where('match_id', $match_id);
		$this->db->where('team_id != ', $team_id);
		$query 	=	$this->db->get();
		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){
				$team2_goals	+=	$row['goal'];
			}
			return $team2_goals;
		}else{
			return 0;
		}
	}
	
	function getPerTeamMatchs($team_id=0){
		if($team_id>0){
			$totalMatchPerTeam = $this->db->query("SELECT count(id) as total_match FROM `lac_match_calendar` where team_one='$team_id' or team_two='$team_id'")->row()->total_match;
			return $totalMatchPerTeam;
			
			//return $this->db->last_query();
		}
	}


	function get_teams($league_id){
		$this->db->select('ltm.id,lt.t_id,lt.t_name,lt.t_image,lt.uri');
		$this->db->from('lac_league_team_mapping as ltm');
		$this->db->join('lac_team as lt', 'ltm.teamId = lt.t_id');
		$this->db->where('ltm.leagueId', $league_id);
		$this->db->where('ltm.status', '1');
		$this->db->order_by('lt.t_name', 'asc');
		return $this->db->get()->result();
	}

	public function get_total_play_match($league_id, $team_id)
{
    $builder = $this->db->table('lac_match_mapping lmm');
    $builder->select('DISTINCT(lmm.id)');
    $builder->join('lac_match_calendar lmc', 'lmm.match_id = lmc.id');
    $builder->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
    $builder->where('lmm.match_status', 1);
    $builder->where('lmm.league_id', $league_id);
    $builder->where('lmc.round_type', 'group');
    $builder->where('lms.team_id', $team_id);

    $query = $builder->get();

    return $query->getNumRows(); // replaces num_rows()
}

	
	function get_total_play_knockout_match($league_id,$team_id){
		$this->db->select('distinct(lmm.id)');
		$this->db->from('lac_match_mapping lmm');
		$this->db->join('lac_match_calendar lmc', 'lmm.match_id = lmc.id');
		$this->db->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
		$this->db->where('lmm.match_status', 1);
		$this->db->where('lmm.league_id', $league_id);
		$this->db->where('lms.team_id', $team_id);
		$this->db->where('lmc.round_type', 'knockout');
		$query 	=	$this->db->get();
		$total = $query->num_rows();
		return $total;

	}
	function get_total_team_goals($league_id,$team_id){
		$this->db->select('lmm.id,lms.goal');
		$this->db->from('lac_match_mapping lmm');
		$this->db->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
		$this->db->where('lmm.match_status', 1);
		$this->db->where('lmm.league_id', $league_id);
		$this->db->where('lmm.league_id', $league_id);
		$this->db->where('lms.team_id', $team_id);
		$query 	=	$this->db->get();
		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){
				$total_goal	+=	$row['goal'];
			}
			return $total_goal;
		}else{
			return 0;
		}
	}
	function total_team_aginst_goals($league_id,$team_id){
		$this->db->select('lmm.id,lms.goal');
		$this->db->from('lac_match_mapping lmm');
		$this->db->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
		$this->db->where('lmm.match_status', 1);
		$this->db->where('lmm.league_id', $league_id);
		$this->db->where('lms.team_id', $team_id);
		$this->db->where('lms.team_type', 'second_team');
		$query 	=	$this->db->get();
		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){
				$total_against_goal	+=	$row['goal'];
			}
			return $total_against_goal;
		}else{
			return 0;
		}
	}
	public function total_group_match($league_id, $team_id)
{
    $builder = $this->db->table('lac_match_mapping lmm');
    $builder->select('DISTINCT(lmm.match_id)');
    $builder->join('lac_match_calendar lmc', 'lmm.match_id = lmc.id');
    $builder->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
    $builder->where('lmm.match_status', 1);
    $builder->where('lmm.league_id', $league_id);
    $builder->where('lms.team_id', $team_id);
    $builder->where('lmc.round_type', 'group');

    $query = $builder->get();
    return $query->getResult(); 
}

	function total_group_match_knockout($league_id,$team_id){
		$this->db->select('distinct(lmm.match_id)');
		$this->db->from('lac_match_mapping lmm');
		$this->db->join('lac_match_calendar lmc', 'lmm.match_id = lmc.id');
		$this->db->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
		$this->db->where('lmm.match_status', 1);
		$this->db->where('lmm.league_id', $league_id);
		$this->db->where('lms.team_id', $team_id);
		$this->db->where('lmc.round_type', 'knockout');
		return $this->db->get()->result();
	}
	

	function get_league_player_cards($league_id,$start=0,$last_record=5){
		$builder = $this->db->table('lac_match_mapping lmm');
    $builder->select('DISTINCT(lp.playerId), lp.pname, lp.uid, us.image, us.uri, 
                      SUM(lms.red_card) as TotalRedCards, 
                      SUM(lms.yellow_card) as TotalYellowCards');
    $builder->join('lac_match_calendar lmc', 'lmm.match_id = lmc.id');
    $builder->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
    $builder->join('lac_players lp', 'lp.playerId = lms.player_id');
    $builder->join('user us', 'us.u_id = lp.uid');
    $builder->where('lmm.match_status', 1);
    $builder->where('lmm.league_id', $league_id);
    $builder->where('lmc.round_type', 'group');
    $builder->groupBy('lp.playerId');
    $builder->orderBy('SUM(lms.red_card)', 'DESC');
    $builder->orderBy('SUM(lms.yellow_card)', 'DESC');
    $builder->orderBy('lp.pname', 'ASC');
    $builder->limit($last_record, $start);

    $query = $builder->get();

    $result = [];
    if ($query->getNumRows() > 0) {
        foreach ($query->getResult() as $row) {
            if ($row->TotalRedCards > 0 || $row->TotalYellowCards > 0) {
                $result[] = $row;
            }
        }
    }

    return $result;
	}
	public function deleteRoundImg($id)
{
    $this->db->table('lac_knockout_img')->where('id', $id)->delete();
}

public function get_team1_id($id)
{
    $result = $this->db->table('lac_match_calendar')
        ->select('team_one')
        ->where('id', $id)
        ->get()
        ->getRowArray();

    return $result['team_one'] ?? null;
}

public function get_team2_id($id)
{
    $result = $this->db->table('lac_match_calendar')
        ->select('team_two')
        ->where('id', $id)
        ->get()
        ->getRowArray();

    return $result['team_two'] ?? null;
}

public function get_group_id($league_id = 0)
{
    $query = $this->db->table('lac_group')
        ->select('1', false)
        ->where('league_id', $league_id)
        ->get();

    return $query->getNumRows() == 0;
}

public function get_league_id($uri)
{
    $result = $this->db->table('lac_league')
        ->select('lid')
        ->where('uri', $uri)
        ->get()
        ->getRowArray();

    return $result['lid'] ?? null;
}

public function get_slug($id)
{
    $result = $this->db->table('lac_league')
        ->select('uri')
        ->where('lid', $id)
        ->get()
        ->getRowArray();

    return $result['uri'] ?? null;
}

public function get_league_status($id)
{
    $result = $this->db->table('lac_league')
        ->select('status')
        ->where('lid', $id)
        ->get()
        ->getRowArray();

    return $result['status'] ?? null;
}


	function assignTeamInFirstGroup($leagueId,$group_id){
		$data = array(
				'group_id'	 	 => 	$group_id,
			);
		$this->db->where('leagueId', $leagueId);
		$this->db->where("(group_id='' OR group_id='0')", NULL, FALSE);
		$this->db->update('lac_league_team_mapping', $data);
		return true;
	}
	function check_blank_group_team($league_id = 0){
		$this->db->select('1', FALSE);
        $this->db->where('leagueId',$league_id);
		$this->db->where("(group_id='' OR group_id='0')", NULL, FALSE);
		$query = $this->db->get('lac_league_team_mapping');
		return $query->num_rows();
	}
	function check_refree_id($league_id = 0, $user_id = 0){
		$this->db->select('1', FALSE);
        $this->db->where('lId',$league_id);
        $this->db->where('ruid',$user_id);
		$query = $this->db->get('lac_refrees');
		return $query->num_rows();
	}
	function get_sports_gameType($sportID = null) {
		if($sportID){
			return $this->db->query("SELECT * FROM lac_gametype where sportId = '".$sportID."' ")->result();
		} else{
			return $sql = $this->db->query("SELECT * FROM lac_gametype")->result();
		}
	}
	public function league_image_upload($file){
		$config['upload_path'] = getcwd() . '/assets/league_pic/';
		$config['allowed_types'] = 'gif|jpg|png|jpeg';
		$this->upload->initialize($config);
		$image = $file['leagueImage']['name'];
		  if($image !=''){
			$image = time().$file['leagueImage']['name'];
			$this->load->library('image_lib');
			if($this->do_upload($image)){
				$config['image_library'] = 'gd2';
				$config['source_image']	= getcwd().'/assets/league_pic/'.$image;
				$config['create_thumb'] = TRUE;
				$config['thumb_marker'] = '';
				$config['width'] = 250;
				$config['height'] = 200;
				$config['new_image'] = getcwd().'/assets/league_pic/250x200/'.$image;
				$this->image_lib->initialize($config);
				$this->image_lib->resize();
				$this->image_lib->clear();
				$config1['image_library'] = 'gd2';
				$config1['source_image']	= getcwd().'/assets/league_pic/'.$image;
				$config1['create_thumb'] = TRUE;
				$config1['thumb_marker'] = '';
				$config1['width'] = 280;
				$config1['height'] = 170;
				$config1['new_image'] = getcwd().'/assets/league_pic/280x170/'.$image;
				$this->image_lib->initialize($config1);
				$this->image_lib->resize();
				$this->image_lib->clear();
				$config2['image_library'] = 'gd2';
				$config2['source_image']	= getcwd().'/assets/league_pic/'.$image;
				$config2['create_thumb'] = TRUE;
				$config2['thumb_marker'] = '';
				$config2['width'] = 50;
				$config2['height'] = 50;
				$config2['new_image'] = getcwd().'/assets/league_pic/50x50/'.$image;
				$this->image_lib->initialize($config2);
				$this->image_lib->resize();
				$this->image_lib->clear();
				$config3['image_library'] = 'gd2';
				$config3['source_image']	= getcwd().'/assets/league_pic/'.$image;
				$config3['create_thumb'] = TRUE;
				$config3['thumb_marker'] = '';
				$config3['width'] = 30;
				$config3['height'] = 30;
				$config3['new_image'] = getcwd().'/assets/league_pic/30x30/'.$image;
				$this->image_lib->initialize($config3);
				$this->image_lib->resize();
				$this->image_lib->clear();
				$config4['image_library'] = 'gd2';
				$config4['source_image']	= getcwd().'/assets/league_pic/'.$image;
				$config4['create_thumb'] = TRUE;
				$config4['thumb_marker'] = '';
				$config4['width'] = 250;
				$config4['height'] = 150;
				$config4['new_image'] = getcwd().'/assets/league_pic/250x150/'.$image;
				$this->image_lib->initialize($config4);
				$this->image_lib->resize();
				$this->image_lib->clear();
			}else{
				$image = '';
			}
      }
      return $image;
	}
	function get_last_inserted_field($id){
		$this->db->select('F.fieldName,F.fieldLocation,F.id,M.status');
		$this->db->from('lac_fields F');
		$this->db->join('lac_league_field_mapping M', 'F.id = M.field_id');
		$this->db->where('F.id', $id);
		return $this->db->get()->row_array();

	}
	function get_last_refree($id){
		$this->db->select('R.*, us.image,us.uri');
		$this->db->from('lac_refrees R');
		$this->db->join('user us', 'us.u_id = R.ruid');
		$this->db->where('R.refreeId',$id);
		return $this->db->get()->row_array();
	}
	
	function count_league_player_goals($league_id){
		$this->db->select('distinct(lp.playerId), lp.pname,lp.uid,us.image,us.uri, SUM(lms.goal) as totalGoals');
		$this->db->from('lac_match_mapping lmm');
		$this->db->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
		$this->db->join('lac_players lp', 'lp.playerId = lms.player_id');
		$this->db->join('user us', 'us.u_id = lp.uid');
		$this->db->where('lmm.match_status', 1);
		$this->db->where('lmm.league_id', $league_id);
		$this->db->group_by('lp.playerId');
		$this->db->order_by('SUM(lms.goal)', 'DESC');
		$result = $this->db->get()->num_rows();
		return $result;
	}
	
	function get_knockout_stage_player_goals($league_id,$start=0,$last_record=5){
		$this->db->select('distinct(lp.playerId), lp.pname,lp.uid,us.image,us.uri, SUM(lms.goal) as totalGoals');
		$this->db->from('lac_match_mapping lmm');
		$this->db->join('lac_match_calendar lmc', 'lmm.match_id = lmc.id');
		$this->db->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
		$this->db->join('lac_players lp', 'lp.playerId = lms.player_id');
		$this->db->join('user us', 'us.u_id = lp.uid');
		$this->db->where('lmm.match_status', 1);
		$this->db->where('lmm.league_id', $league_id);
		$this->db->where('lmc.round_type', 'knockout');
		$this->db->group_by('lp.playerId');
		$this->db->order_by('SUM(lms.goal)', 'DESC');
		$this->db->order_by('lp.pname', 'ASC');
		$this->db->limit($last_record,$start);
		$query 	=	$this->db->get();
		$result	=	array();
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				if($row->totalGoals > 0){
					$result[] = $row;
				}
			}
		}
		return $result;
	}
	
	function get_knockout_stage_player_cards($league_id,$start=0,$last_record=5){
		$this->db->select('distinct(lp.playerId), lp.pname,lp.uid,us.image,us.uri, SUM(lms.red_card) as TotalRedCards, SUM(lms.yellow_card) as TotalYellowCards');
		$this->db->from('lac_match_mapping lmm');
		$this->db->join('lac_match_calendar lmc', 'lmm.match_id = lmc.id');
		$this->db->join('lac_match_score lms', 'lms.match_id = lmm.match_id');
		$this->db->join('lac_players lp', 'lp.playerId = lms.player_id');
		$this->db->join('user us', 'us.u_id = lp.uid');
		$this->db->where('lmm.match_status', 1);
		$this->db->where('lmm.league_id', $league_id);
		$this->db->where('lmc.round_type', 'knockout');
		$this->db->group_by('lp.playerId');
		$this->db->order_by('SUM(lms.red_card)', 'DESC');
		$this->db->order_by('SUM(lms.yellow_card)', 'DESC');
		$this->db->order_by('lp.pname', 'ASC');
		$this->db->limit($last_record,$start);
		$query 	=	$this->db->get();
		$result	=	array();
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				if($row->TotalRedCards > 0 || $row->TotalYellowCards){
					$result[] = $row;
				}
			}
		}
		return $result;
	}
	
	function updateLeagueLocation($league_id){
		$countryId 	= 	$this->input->post('leagueCountry');
		$stateId  	= 	$this->input->post('leagueState');
		$cityId 	= 	$this->input->post('leagueCity');
		$address 	= 	$this->input->post('address_gaje');
		$latitude 	= 	$this->input->post('latitude');
		$longitude 	= 	$this->input->post('longitude');
		$data 		= 	array(	
							'countryId'	=>	$countryId,
							'stateId'	=>	$stateId,
							'cityId'	=>	$cityId,
							'league_add'=>	$address,
							'lat'		=>	$latitude,
							'lon' 		=>	$longitude
						);
		$this->db->where('lid',$league_id);
		$this->db->update('lac_league',$data);
		echo 1;die;
	}
	function get_league_schedule_data($lid = "",$match_date = ""){
		if($lid == ""){
			$uri = $this->uri->segment(2);
		}else{
			$uri	=	$lid;
		}
		if($match_date == ""){
			$match_date = date('Y-m-d');
		}
		
		$this->db->select('MC.* ,rf.*, T1.t_name as f_team , T2.t_name as s_team , T1.t_image as f_image , T2.t_image as s_image ,F.fieldName,F.fieldLocation');
		$this->db->from('lac_match_calendar MC');
		$this->db->join('lac_team T1', 'T1.t_id = MC.team_one');
		$this->db->join('lac_team T2', 'T2.t_id = MC.team_two');
		$this->db->join('lac_fields F', 'MC.field = F.id','left', true);
		$this->db->join('lac_refrees rf', 'MC.referee = rf.refreeId','left', true);
		$this->db->where('MC.league_id' , $uri);
		$this->db->where('MC.mdate' , $match_date);
		$this->db->order_by('league_id','DESC');
		return $this->db->get()->result();
	}




	public function enableDisableLeagueTeam($league_id = "", $team_id = "", $type = null, $t_uid = '')
{
    // Use parameter binding to prevent SQL injection
    $query = $this->db->query("SELECT * FROM lac_match_calendar WHERE league_id = ? AND (team_one = ? OR team_two = ?)", [$league_id, $team_id, $team_id]);
    
    $total_statistics = 0;
    
    // Use getNumRows() instead of num_rows()
    if ($query->getNumRows() > 0) {
        foreach ($query->getResult() as $match) {
            $statistics = $this->checkMatchStatistics($match->id);
            if ($statistics) {
                $total_statistics += $statistics;
            }
        }
        
        if ($total_statistics > 0) {
            if ($type != "direct") {
                $this->updateLeagueTeamStatus($team_id, $league_id);
                $this->removeLeagueMatches($team_id, $league_id, 'disabled');
            }
            return 'disabled';
        } else {
            if ($type != "direct") {
                $this->removeTeamFromLeague($team_id, $league_id);
                $this->removeLeagueMatches($team_id, $league_id, 'removed');
            }
            return 'removed';
        }
    } else {
        if ($type != "direct") {
            $this->removeTeamFromLeague($team_id, $league_id);
        }
        return 'deleted';
    }
}
	function check_match_statistics($match_id){
		$query = $this->db->query("SELECT * from lac_match_score where match_id = $match_id");
		$goals 			= 0;
		$yellow_card 	= 0;
		$red_card 		= 0;
		if($query->num_rows() > 0){
			foreach($query->result() as $match){
				$goals 			+= $match->goal;
				$yellow_card 	+= $match->yellow_card;
				$red_card 		+= $match->red_card;
			}
		}
		$query1 	= $this->db->query("SELECT * from lac_match_mapping where match_id = $match_id AND match_status = 1");
		$completed  = $query1->num_rows();
		if($goals > 0 || $yellow_card > 0 || $red_card > 0 || $completed > 0){
			return 1;
		}
	}
	function update_league_team_status($team_id,$league_id){
		$data = array(
				'disable_status' =>	0,
			);
		$this->db->where('leagueId', $league_id);
		$this->db->where('teamId', $team_id);
		$this->db->update('lac_league_team_mapping', $data);
		return true;
	}
	function remove_team_from_league($team_id,$league_id){
		// pr($team_id);
		// pr($league_id); die;
		$this->db->where('leagueId', $league_id);
		$this->db->where('teamId', $team_id);
		$this->db->delete('lac_league_team_mapping');
		return true;
	}

	function remove_league_matches($team_id, $league_id, $type){
		if($type == 'removed'){
			$this->db->query("delete from lac_match_calendar where league_id = $league_id AND (team_one = $team_id OR team_two = $team_id)");
			return true;
		}else{ 
			
			$this->db->query("delete mc from lac_match_calendar mc LEFT JOIN lac_match_mapping mm ON mm.match_id = mc.id where mm.match_status=0 AND mc.league_id = $league_id AND (mc.team_one = $team_id OR mc.team_two = $team_id)");
			return true;
		}
		
	}


	function update_team_player_status($player_id){
		$data = array(
				'schedule_status' =>	0,
			);
		$this->db->where('playerId', $player_id);
		$this->db->update('lac_players', $data);
		return true;
	}
	
	function remove_player_from_team($player_id, $team_id = 0, $type = '', $t_uid=''){
		$uid	=	$t_uid?$t_uid:$this->session->userdata('u_id');
		$puid = $this->team_model->get_player_details($player_id)->uid;
		// pr($uid);
		 //pr($puid); die();
		
		$this->db->where('playerId', $player_id); 
		$success = $this->db->delete('lac_players');
		if($success){
			if($type == 'auto'){
				$nword = 'left team';
				$sword = 'left equipo';
				$puid = $this->db->where('t_id', $team_id)->get('lac_team')->row('t_uId');
			}else{
				$nword = 'Removed from team';
				$sword = 'Retirado del equipo';
			}
			$notifData = array('sendFrom' => $uid, 'sendTo' => $puid, 'n_content' => $nword, 's_content' => $sword, 'reqfor' => '', 'ndate' => date('Y-m-d H:i:s'), 'action' => 0, 'teamId' => $team_id );
			$this->team_model->notification($notifData);

			// Push Notification work start by shambhu
			$notifiReciever = $this->db->where('u_id', $puid)->get('user')->row();
			if(!empty($notifiReciever->device_token)){
				 
				app_send_push_notification($notifiReciever->device_token,$notifiReciever->device_type,$notifData,'Alert',[],"Alert",$notifiReciever->u_id,$notifiReciever->u_lang);
			}
			// Push Notification work  
		}

		return true;
	}
	function remove_team_matches($team_id,$player_id){
		$this->db->query("delete from lac_match_score where team_id = $team_id AND player_id = $player_id");
		return true;
	}
	
	function enableDisableLeagueTeamPlayer($player_id = "", $team_id = "", $lid = [], $type = null, $t_uid = 0)
{
    if ($player_id > 0 && $team_id > 0) {
        $builder = $this->db->table('lac_match_score ms');
        $builder->select('*');
        $builder->join('lac_match_mapping mm', 'mm.match_id = ms.match_id');
        $builder->where('mm.match_status', '1');
        $builder->where('ms.team_id', $team_id);
        $builder->where('ms.player_id', $player_id);
        $query = $builder->get();
        
        $total_statistics = 0;
        $goals = 0;
        $yellow_card = 0;
        $red_card = 0;
        $completed = 0;
        
        if ($query->getNumRows() > 0) {
            foreach ($query->getResult() as $match) {
                $goals += $match->goal;
                $yellow_card += $match->yellow_card;
                $red_card += $match->red_card;
                
                $builder2 = $this->db->table('lac_match_mapping');
                $builder2->where('match_id', $match->match_id);
                $builder2->where('match_status', 1);
                $query1 = $builder2->get();
                $completed += $query1->getNumRows();
            }
            
            if ($goals > 0 || $yellow_card > 0 || $red_card > 0 || $completed > 0) {
                if ($type != "direct") {
                    $this->update_team_player_status($player_id, $t_uid);
                }
                return 'disabled';
            } else {
                if ($type != "direct") {
                    $this->remove_player_from_team($player_id, $team_id, $type, $t_uid);
                    $this->remove_team_matches($team_id, $player_id, $t_uid);
                }
                return 'removed';
            }
        } else {
            if ($type != "direct") {
                $this->remove_player_from_team($player_id, $team_id, $type, $t_uid);
            }
            return 'deleted';
        }
    }
}
	
	function insert_league_refree($leagueId, $refree_id){
		$fieldData = array('league_id'=>$leagueId, 'refree_id'=>$refree_id);
		$this->db->insert('lac_refree_mapping', $fieldData);
	}
	
	function get_my_personal_league_data(){
		$uid	=	$this->session->userdata('u_id');
			
			echo $query	=	"
						select T1.league_name as name ,T1.uri, T1.lid as id, T1.sportId as sport_id,T1.status as status, T1.league_image as image, T1.league_role as role,ls1.sportName,lg1.gameType,lc1.type as competition_type, T1.league_create_time as league_create_time, Q.leagueRules as leagueRules, Q.leagueId,  T1.cityId as city, T1.stateId as state, T1.countryId  as country, T1.lat as lat, T1.lon as lon,  Q.isPublic,
						IF(ISNULL(urel.item_id), T1.lid, urel.item_id) as relitemid,
						IF(ISNULL(urel.user_id), T1.lid, urel.user_id) as reluserid,
						GROUP_CONCAT(DISTINCT user_role SEPARATOR ', ') as user_relation,
						CASE
						WHEN COUNT(urel.item_id) >0 then 1
						WHEN Q.isPublic=1 then 1
						ELSE 0 END as is_public

						from lac_league as T1 
						INNER JOIN lac_leaguestep as Q ON T1.lid=Q.leagueId
						INNER JOIN lac_sports as ls1 ON T1.sportId=ls1.sportId
						INNER JOIN lac_gametype as lg1 ON T1.gameTypeId=lg1.gameTypeId
						INNER JOIN lac_competition as lc1 ON Q.competition=lc1.id
						LEFT JOIN user_relationships as urel ON (urel.item_id=T1.lid AND urel.user_id='$uid' AND urel.item_type='league' AND urel.status=1)
						where T1.status = 'Active'  AND T1.uid = '$uid' 
						GROUP BY relitemid, reluserid
						HAVING (CASE
						WHEN COUNT(urel.item_id) >0 then 1
						WHEN Q.isPublic=1 then 1
						ELSE 0 END)>0
						ORDER BY league_create_time ";
		/*
		
		$this->db->distinct();
		$this->db->select('L.league_name,L.lid,L.uri, L.league_image, L.league_role, L.status, L.league_create_time,M.leagueRules,M.leagueId,L.countryId as country, L.stateId as state,L.cityId as city, L.league_add as countryName,L.uid,ls.sportName,lg.gameType,lc.type as competition_type');
		$this->db->from('lac_league as L');
		$this->db->join('lac_leaguestep as M', 'L.lid=M.leagueId', 'left');
		$this->db->join('lac_sports as ls', 'L.sportId=ls.sportId');
		$this->db->join('lac_gametype as lg', 'L.gameTypeId=lg.gameTypeId');
		$this->db->join('lac_competition as lc', 'M.competition=lc.id', 'left');
		$this->db->order_by('L.lid', 'desc');
		*/				
		
		$asd	= 	$this->db->query($query);
		
		if($asd->num_rows > 0){
			$asd	=	$asd->result();
			// pr($asd);
			return $asd;
		}else{
			return array();
		}
		
	}
	function get_disable_enable($league_id,$team_1,$team_2){
		$query 	=	 $this->db->query("
						select t.disable_status
						from  lac_league_team_mapping as t
						where (t.teamId='$team_1'OR t.teamId= '$team_2') AND t.leagueId='$league_id'");
		if($query->result_array()){
			$asd	=	$query->result_array();
			// pr($asd);
			
			$disable=1;
			foreach($asd as $key=>$value){
				if($value['disable_status']==1){
					$disable=1;
				}
			}
				return $disable;
		}else{
			return 0;
		}
						
		
	}
	
	function updatePlayerTeamOnAccept($teamid,$join_id){
	 
		$sql = $this->db->query("SELECT lms .*, lac_match_mapping.* FROM lac_match_score AS lms  join lac_match_mapping on lac_match_mapping.match_id=lms.match_id  WHERE lms.team_id=$teamid AND lac_match_mapping.match_status=0 GROUP BY lms.match_id")->result();
			 //*echo $this->db->last_query();die;
			 
		 
	 
		foreach($sql as $single_match_update){
			//print_r($single_match_update);
			$match_id			=	$single_match_update->match_id;
			$team_id			=	$single_match_update->team_id;
			$team_type			=	$single_match_update->team_type;
			$group_id			=	$single_match_update->group_id;
			
			$match_data 		= 	array(
											'match_id'		=> 		$match_id,
											'team_id'	 	=> 		$team_id,
											'player_id'	 	=> 		$join_id,
											'team_type'	 	=> 		$team_type,
											'group_id'		=> 		$group_id,
											'created'	 	=> 		date('Y-m-d h:i:s'),
									);
				
			//print_r($match_data);
			$this->db->insert('lac_match_score',$match_data);
			
		}
		return 1;
	}
	
	function get_team_wise_captain_details($league_id){
		$this->db->select('*');
		$this->db->from('user');
		$this->db->join('lac_team', 'lac_team.t_uId=user.u_id');
		$this->db->join('lac_league_team_mapping', 'lac_league_team_mapping.teamId=lac_team.t_id');
		$this->db->where('lac_league_team_mapping.leagueId', $league_id);
		$this->db->where('lac_league_team_mapping.status', '1');
		$result = $this->db->get()->result_array();
		//echo $sql = $this->db->last_query();
		return $result;
		
	}
	
	function get_groups_details($league_id){
		if($league_id == ""){
			$uri = $this->uri->segment(2);
		}else{
			$uri	=	$league_id;
		}
		//////////
		$this->db->select('*,lac_group.id as group_id, lac_group.group_name');
		$this->db->from('user');
		$this->db->join('lac_league', 'lac_league.uid=user.u_id');
		$this->db->join('lac_group', 'lac_group.league_id=lac_league.lid');
		$this->db->where('lac_group.league_id', $uri);
		$result = $this->db->get()->result_array();
		//echo $sql = $this->db->last_query();
		return $result;
	}
	
	
	public function getLeagueGroups(int $league_id = 0, int $competition_id = 0): array
{
    $builder = $this->db->table('lac_group')
        ->select('id, group_name, league_id, competition')
        ->where('league_id', $league_id);

    if ($competition_id == 1 || $competition_id == 4) {
        $builder->limit(1);
    }

    return $builder->get()->getResultArray();
}


	function get_league_groups($league_id = 0, $competition_id = 0)
{
    $builder = $this->db->table('lac_group')
                  ->select('id, group_name, league_id, competition')
                  ->where('league_id', $league_id);

    if ($competition_id == 1 || $competition_id == 4) {
        // $builder->orderBy('id', 'asc'); // uncomment if needed
        $builder->limit(1);
    }

    $result = $builder->get()->getResultArray();
    return $result;
}
	
	
	
	
	
	
	function get_knockout_teams($league_id){
		//die($league_id);
		if($league_id == ""){
			$uri = $this->uri->segment(2);
		}else{
			$uri	=	$league_id;
		}
		$this->db->select('*');
		$this->db->from('lac_knockout');
		$this->db->where('league_id', $uri);
		return $this->db->get()->result();
	}
	
	function getKnockoutUserDetails($teamName){
		$this->db->select('*');
		$this->db->from('user');
		$this->db->join('lac_team', 'lac_team.t_uId=user.u_id');
		$this->db->where('lac_team.t_name', $teamName);
		$result = $this->db->get()->result_array();
		//echo $sql = $this->db->last_query();
		//die();
		return $result;
		
		//return $teamName;
		
	}
	function get_all_players(){
		$this->db->select('*');
		$this->db->from('lac_players');
		$this->db->where('pstatus', 'Active');
		return $this->db->get()->result_array();
	}
	function get_email_of_user_by_groups($id){
		$this->db->select('*');
		$this->db->from('user as U');
		$this->db->join('lac_league as L', 'L.uid=U.u_id', 'right');
		$this->db->join('lac_group as G', 'G.league_id=L.lid', 'right');
		$this->db->where('G.league_id', $id);
		$result = $this->db->get()->result_array();
		//print_r($result);
		//echo $sql = $this->db->last_query();
		return $result;
		
		
	}
	
	function getuserbyteam_date($id){
		
		$this->db->select('*');
		$this->db->from('lac_team as T');
		$this->db->join('user as U', 'U.u_id=T.t_uId');
		$this->db->where('T.t_id', $id);
		$result = $this->db->get()->result_array();
		//print_r($result);
		//echo $sql = $this->db->last_query();
		return $result;
	}
	
	function getWinner($id){
		$this->db->select('*');
		$this->db->from('lac_league');
		$this->db->where('lid',$id);
		$league_data 	= 	$this->db->get()->result_array();
		return $league_data;
	}
		
	function update_match_status($id){
		$this->db->select('*');
		$this->db->from('lac_match_mapping');
		$this->db->where('league_id',$id);
		$league_data 	= 	$this->db->get()->result_array();
		return $league_data;
	}
		
	public function top_searched_data()
{
    // Build first query for leagues
    $builder1 = $this->db->table('lac_league L');
    $builder1->select("
        L.uid as user_id,
        L.league_name as name,
        L.uri,
        L.lid as id,
        L.league_image as image,
        'Guest' as role,
        L.status,
        M.leagueRules as description,
        ls.sportName,
        lg.gameType,
        lc.type as competition_type,
        L.league_create_time as time,
        L.cityId as cityName,
        L.stateId as state,
        L.countryId as country,
        L.lid as rrange,
        'league' as type,
        L.search_count,
        M.competition
    ");
    $builder1->join('lac_leaguestep M', 'L.lid = M.leagueId', 'left');
    $builder1->join('lac_sports ls', 'L.sportId = ls.sportId', 'left');
    $builder1->join('lac_gametype lg', 'L.gameTypeId = lg.gameTypeId', 'left');
    $builder1->join('lac_competition lc', 'M.competition = lc.id', 'left');
    $builder1->where('M.isPublic', '1');
    $builder1->groupBy('L.lid');
    $q1 = $builder1->getCompiledSelect();

    // Build second query for teams
    $builder2 = $this->db->table('lac_team T');
    $builder2->select("
        T.t_uId as user_id,
        T.t_name as name,
        T.uri,
        T.t_id as id,
        T.t_image as image,
        'Guest' as role,
        T.t_status as status,
        T.t_desc as description,
        ls.sportName,
        '' as gameType,
        '' as competition_type,
        T.t_insertedTime as time,
        T.t_city as cityName,
        T.t_state as state,
        T.t_country as country,
        T.t_id as rrange,
        'team' as type,
        T.search_count,
        '' as competition
    ");
    $builder2->join('lac_sports ls', 'T.t_sport = ls.sportId', 'left');
    $q2 = $builder2->getCompiledSelect();

    // Combine both queries using UNION ALL
    $select = $q1 . ' UNION ALL ' . $q2;

    // Final query with ordering by search_count
    $finalQuery = "SELECT * FROM ( $select ) as tbl ORDER BY search_count DESC LIMIT 10";

    return $this->db->query($finalQuery)->getResult();
}

		
	function get_post_likes($post_id = 0, $user_id = 0){

		$userLike = $this->db->get_where('lac_post_likelist',array('post_id' =>$post_id,'user_id'=>$user_id, 'like_status'=>'1'))->row();

		$totalLike = $this->db->get_where('lac_post_likelist',array('post_id' =>$post_id, 'like_status'=>'1'))->result();
		return array('totallike'=>count($totalLike), 'userlike'=>count($userLike));
	}	


}