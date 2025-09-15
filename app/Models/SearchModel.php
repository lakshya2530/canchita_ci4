<?php

namespace App\Models;

use CodeIgniter\Model;

class SearchModel extends Model
{
    // The model is a repository class to handle all database interactions.
    // CI4 models provide powerful query builder support, validation, and automatic database connection.
    // For a simple repository class like this, we can extend the base Model class.

    protected $db;
    protected $session;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
        $this->session = \Config\Services::session();
    }

    private function slatlon(string $s, float $lat = 0.0, float $lon = 0.0)
    {
        return '(((acos(sin((' .
            $lat .
            '*pi()/180)) * sin((' .
            $s .
            '.lat*pi()/180))+cos((' .
            $lat .
            '*pi()/180)) * cos((' .
            $s .
            '.lat*pi()/180)) * cos(((' .
            $lon .
            '- ' .
            $s .
            '.lon)* pi()/180))))*180/pi())*60*1.1515)';
    }

    private function qlatlon(string $s, float $lat = 0.0, float $lon = 0.0, float $dist = 0)
    {
        if ($dist > 0) {
            return 'AND (((acos(sin((' . $lat . '*pi()/180)) * sin((' . $s . '.lat*pi()/180))+cos((' . $lat . '*pi()/180)) * cos((' . $s . '.lat*pi()/180)) * cos(((' . $lon . '- ' . $s . '.lon)* pi()/180))))*180/pi())*60*1.1515) < ' . $dist;
        } else {
            return 'AND (((acos(sin((' . $lat . '*pi()/180)) * sin((' . $s . '.lat*pi()/180))+cos((' . $lat . '*pi()/180)) * cos((' . $s . '.lat*pi()/180)) * cos(((' . $lon . '- ' . $s . '.lon)* pi()/180))))*180/pi())*60*1.1515) < ' . $dist;
        }
    }

   public function getTeamsLeagues(
    array $filter_by,
    int $start,
    int $record,
    ?string $uri = null,
    int $user_id = 0,
    bool $AppSide = false
) {
    $uid = $this->session->get('u_id') ?? $user_id;

    // --- LAT / LON ---
    if (!empty($filter_by['center_lat_lon'])) {
        $lat_lan = explode('_', $filter_by['center_lat_lon']);
        $lat = (float)($lat_lan[0] ?? 0.0);
        $lon = (float)($lat_lan[1] ?? 0.0);
    } else {
        $current_address = $this->session->get('current_address');
        $lat = (float)($current_address['geoplugin_latitude'] ?? 0.0);
        $lon = (float)($current_address['geoplugin_longitude'] ?? 0.0);
    }

    $keyword = $filter_by['keyword'] ?? '';
    $distance = (int)($filter_by['dist'] ?? 0);

    // --- LEAGUE QUERY ---
    $builderL = $this->db->table('lac_league L')
        ->select(
            "L.uid as user_id,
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
             M.competition,
             " . $this->slatlon('L', $lat, $lon) . " AS distance"
        )
        ->join('lac_leaguestep M', 'L.lid = M.leagueId AND M.isPublic="1"')
        ->join('lac_sports ls', 'L.sportId = ls.sportId')
        ->join('lac_gametype lg', 'L.gameTypeId = lg.gameTypeId')
        ->join('lac_competition lc', 'M.competition = lc.id')
        ->where('L.status', 'Active');

    if ($distance > 0) {
        $latlonl = $this->qlatlon('L', $lat, $lon, $distance);
        if (!empty($latlonl)) $builderL->where($latlonl);
    }

    if (!empty($keyword)) {
        $builderL->like('L.league_name', $keyword);
    }

    if ($uid) {
        $builderL->join(
            'user_relationships urel',
            "(urel.item_id=L.lid AND urel.user_id=$uid AND urel.item_type='league' 
              AND ((urel.user_role !='refree' AND urel.user_role !='follower') 
              OR (urel.status='2' AND (urel.user_role='refree' OR urel.user_role='follower'))))",
            'left'
        );
        $builderL->select("GROUP_CONCAT(DISTINCT IF(user_id=$uid, user_role, NULL) SEPARATOR ', ') as role");
    }

    $builderL->groupBy('L.lid');
    $q1 = $builderL->getCompiledSelect();

    // --- TEAM QUERY ---
    $builderT = $this->db->table('lac_team T')
        ->select(
            "T.t_uId as user_id,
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
             '' as competition,
             " . $this->slatlon('T', $lat, $lon) . " AS distance"
        )
        ->join('lac_sports ls', 'T.t_sport = ls.sportId')
        ->where('T.t_status', '1');

    if ($distance > 0) {
        $latlont = $this->qlatlon('T', $lat, $lon, $distance);
        if (!empty($latlont)) $builderT->where($latlont);
    }

    if (!empty($keyword)) {
        $builderT->like('T.t_name', $keyword);
    }

    if ($uid) {
        $builderT->join(
            'user_relationships urel',
            "(urel.item_id=T.t_id AND urel.item_type='team' 
              AND (urel.user_role !='follower' OR (urel.status='2' AND urel.user_role='follower')))",
            'left'
        );
        $builderT->select("GROUP_CONCAT(DISTINCT IF(user_id=$uid, user_role, NULL) SEPARATOR ', ') as role");
        $builderT->groupBy('T.t_id');
    }

    $q2 = $builderT->getCompiledSelect();

    // --- UNION ---
    if ($uri == 'team') {
        $select = $q2;
    } elseif ($uri == 'league') {
        $select = $q1;
    } else {
        $select = $q1 . ' UNION ALL ' . $q2;
    }

    // --- FINAL QUERY ---
    $outerQuery = $AppSide
        ? "SELECT * FROM ($select) AS tbl WHERE user_id IS NOT NULL"
        : "SELECT * FROM ($select) AS tbl WHERE user_id IS NOT NULL LIMIT $start, $record";

    return $this->db->query($outerQuery)->getResult() ?: [];
}

    public function getTeam(array $filter_by, int $start, int $record)
    {
        $uid = $this->session->get('u_id');
        $lat = 0.0;
        $lon = 0.0;
        if (isset($filter_by['center_lat_lon'])) {
            $lat_lan = explode('_', $filter_by['center_lat_lon']);
            $lat = (float)($lat_lan[0] ?? 0.0);
            $lon = (float)($lat_lan[1] ?? 0.0);
        } else {
            $current_address = $this->session->get('current_address');
            $lat = (float)($current_address['geoplugin_latitude'] ?? 0.0);
            $lon = (float)($current_address['geoplugin_longitude'] ?? 0.0);
        }

        $builder = $this->db->table('lac_team as T');
        $builder->select(
            "T.t_name as name,T.uri,T.t_id as id, T.t_sport as sport_id,T.t_status as status, T.t_image as image,T.t_role as t_role, T.t_desc as description, T.t_insertedTime as time,ls.sportName, T.t_city as cityName, T.t_state as state, T.t_country as country, T.lat as lat, T.lon as lon, " .
            $this->slatlon('T', $lat, $lon) .
            " as rrange, 'team' as type"
        );
        $builder->join('lac_sports as ls', 'T.t_sport=ls.sportId');
        $builder->where('T.t_status', '1');

        $dist = $filter_by['dist'] ?? 50;
        $builder->where($this->qlatlon('T', $lat, $lon, $dist));

        if ($uid && !isset($filter_by['keyword'])) {
            $query = $this->db->table('lac_team')->select('t_id as id')->where('t_uId', $uid)->where('t_status', '1')->get()->getResult();
            if (count($query) > 0) {
                $builder->where('T.t_uId', $uid);
            }
        }

        if (isset($filter_by['keyword'])) {
            $builder->like('T.t_name', $filter_by['keyword']);
        }

        $builder->orderBy('time', 'DESC');
        $builder->limit($record, $start);

        $result = $builder->get()->getResult();
        return $result;
    }

    public function getLeague(array $filter_by, int $start, int $record)
    {
        $uid = $this->session->get('u_id');
        $lat = 0.0;
        $lon = 0.0;

        if (isset($filter_by['center_lat_lon'])) {
            $lat_lan = explode('_', $filter_by['center_lat_lon']);
            $lat = (float)($lat_lan[0] ?? 0.0);
            $lon = (float)($lat_lan[1] ?? 0.0);
        } else {
            $current_address = $this->session->get('current_address');
            $lat = (float)($current_address['geoplugin_latitude'] ?? 0.0);
            $lon = (float)($current_address['geoplugin_longitude'] ?? 0.0);
        }

        $builder = $this->db->table('lac_league as L');
        $builder->select(
            "L.league_name as name ,L.uri, L.lid as id, L.sportId as sport_id,L.status as status, L.league_image as image, L.league_role as league_role,ls.sportName,lg.gameType,lc.type as competition_type, L.league_create_time as time, M.leagueRules as description, M.leagueId, L.cityId as cityName, L.stateId as state, L.countryId  as country, L.lat as lat, L.lon as lon, " .
            $this->slatlon('L', $lat, $lon) .
            " as rrange , 'league' as type, 'Guest' as role"
        );
        $builder->join('lac_leaguestep as M', 'L.lid=M.leagueId');
        $builder->join('lac_sports as ls', 'L.sportId=ls.sportId');
        $builder->join('lac_gametype as lg', 'L.gameTypeId=lg.gameTypeId');
        $builder->join('lac_competition as lc', 'M.competition=lc.id');
        $builder->where('L.status', 'Active');
        $builder->where('M.isPublic', '1');

        $dist = $filter_by['dist'] ?? 50;
        $builder->where($this->qlatlon('L', $lat, $lon, $dist));

        if ($uid && !isset($filter_by['keyword'])) {
            $query = $this->db->table('lac_league')->select('lid as id')->where('uid', $uid)->where('status', 'Active')->get()->getResult();
            if (count($query) > 0) {
                $builder->where('L.uid', $uid);
            }
        }
        
        if (isset($filter_by['keyword'])) {
            $builder->like('L.league_name', $filter_by['keyword']);
        }
        
        $builder->orderBy('time', 'DESC');
        $builder->limit($record, $start);
        
        $result = $builder->get()->getResult();
        return $result;
    }

    public function getPlayer(array $filter_by, int $start, int $record)
    {
        $lat = 0.0;
        $lon = 0.0;

        if (isset($filter_by['center_lat_lon'])) {
            $lat_lan = explode('_', $filter_by['center_lat_lon']);
            $lat = (float)($lat_lan[0] ?? 0.0);
            $lon = (float)($lat_lan[1] ?? 0.0);
        } else {
            $current_address = $this->session->get('current_address');
            $lat = (float)($current_address['geoplugin_latitude'] ?? 0.0);
            $lon = (float)($current_address['geoplugin_longitude'] ?? 0.0);
        }
        
        $builder = $this->db->table('lac_players as P');
        $builder->select(
            "T.t_name as name, U.uri, U.u_id,U.name as p_name,U.dob as p_dob,U.gender as p_gender,U.image as p_image,U.country as p_country,U.state as p_state,U.image as p_city, T.t_id as id, T.t_sport as sport_id,T.t_status as status, T.t_image as image, T.t_desc as description, T.t_insertedTime as time, T.t_city as cityName, T.t_state as state, T.t_country as country, T.lat as lat, T.lon as lon, " .
            $this->slatlon('T', $lat, $lon) .
            " as rrange, 'player' as type"
        );
        $builder->join('lac_team as T', 'P.teamId=T.t_id');
        $builder->join('user as U', 'P.uid=U.u_id');
        $builder->where('T.t_status', '1');

        $dist = $filter_by['dist'] ?? 50;
        $builder->where($this->qlatlon('T', $lat, $lon, $dist));
        
        if (isset($filter_by['sport'])) {
            $builder->where('T.t_sport', $filter_by['sport']);
        }
        
        $builder->groupBy('U.u_id');
        $builder->orderBy('rrange', 'asc');
        $builder->limit($record, $start);

        $result = $builder->get()->getResult();
        return $result;
    }
}