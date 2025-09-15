<?php

namespace App\Controllers;

use App\Models\SiteModel;
use App\Models\UsersModel;
use App\Models\AdminModel;
use App\Models\LeagueModel;
use App\Models\MapModel;
use App\Models\TeamModel;

class Site extends BaseController
{
    protected $siteModel;
    protected $usersModel;
    protected $adminModel;
    protected $leagueModel;
    protected $mapModel;
    protected $teamModel;
    protected $session;
    protected $request;
    protected $validation;
    protected $security;

    public function __construct()
    {
        helper(['url', 'form', 'cookie', 'captcha']);

        // Load models
        $this->siteModel   = new SiteModel();
        $this->usersModel  = new UsersModel();
        $this->adminModel  = new AdminModel();
        $this->leagueModel = new LeagueModel();
        $this->mapModel    = new MapModel();
        $this->teamModel   = new TeamModel();

        // Load services
        $this->session     = session();
        $this->request     = service('request');
        $this->validation  = service('validation');
        $this->security    = service('security');

        // Clean input (CI4 way instead of CI3 xss_clean)
        $_POST = $this->request->getPost(null, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $_GET  = $this->request->getGet(null, FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        // Load location into session if not set
        if (! $this->session->get('current_address')) {
            $locations = $this->mapModel->ip2loc();
            $this->session->set('current_address', json_encode($locations));
        }

        // Handle language
        $gd_lan = strtolower($this->session->get('lang') ?? '');
        if ($gd_lan === '') {
            service('language')->setLocale('en');
        } else {
            service('language')->setLocale($gd_lan);
        }

        // Handle slug conversion for certain routes
        $segments = service('uri')->getSegments();
        if (count($segments) >= 2) {
            $segment1 = $segments[0];
            $segment2 = $segments[1];

            if ($segment1 === 'organization-details') {
                $organizationId = $this->siteModel->get_organization_id($segment2);
                $segments[1] = $organizationId;
            } elseif ($segment1 === 'league-details') {
                $this->session->set('slug', $segment2);
                $leagueId = $this->leagueModel->get_league_id($segment2);
                $segments[1] = $leagueId;
            } elseif ($segment1 === 'team-details') {
                $this->session->set('slug', $segment2);
                $teamId = $this->teamModel->get_team_id($segment2);
                $segments[1] = $teamId;
            } elseif ($segment1 === 'profile') {
                $this->session->set('slug', $segment2);
                $userId = $this->usersModel->get_user_id($segment2);
                $segments[1] = $userId;
            } elseif ($segment1 === 'organization') {
                $organizationId = $this->siteModel->get_organization_id($segment2);
                $segments[1] = $organizationId;
            }
        }

        // Save language data globally in session
        $data = $this->siteModel->fetch_language_data();
        $this->session->set('getLanData', $data);
    }

    public function index()
    {
        // Debug test
        // echo "222"; die;

        $data = [];

        if ($this->session->get('u_id')) {
            // League data
            $orgLeague          = $this->leagueModel->get_my_league_data();
            $refereeLeague      = $this->leagueModel->get_referee_league_data();
            $playersLeague      = $this->leagueModel->get_players_league_data();
            $teamPlayersLeague  = $this->leagueModel->get_team_players_league_data();
            $playersTeamLeague2 = $this->leagueModel->get_team_players_league_data2();
            $followersLeague    = $this->leagueModel->get_followers_league_data();

            $mergedArray = array_merge(
                $orgLeague ?: [],
                $refereeLeague ?: [],
                $followersLeague ?: [],
                $playersTeamLeague2 ?: [],
                $teamPlayersLeague ?: []
            );

            $newMergedArray = [];
            foreach ($mergedArray as $info) {
                foreach ($mergedArray as $check) {
                    if (($info->league_role != $check->league_role) && ($info->lid == $check->lid)) {
                        $info->league_role .= ',' . $check->league_role;
                    } elseif (($info->league_role == $check->league_role) && ($info->lid == $check->lid)) {
                        $newMergedArray[] = $info;
                    }
                }
            }

            // Team data
            $players      = $this->teamModel->get_my_team_data_playes();
            $owner        = $this->teamModel->get_my_team_data();
            $followTeams  = $this->teamModel->get_my_team_follow_data();

            $totalTeamsArray = array_merge($owner, $players, $followTeams);
            $totalTeams      = [];

            foreach ($totalTeamsArray as $info) {
                foreach ($totalTeamsArray as $check) {
                    if (($info->t_role != $check->t_role) && ($info->t_id == $check->t_id)) {
                        $info->t_role .= ',' . $check->t_role;
                    } elseif (($info->t_role == $check->t_role) && ($info->t_id == $check->t_id)) {
                        $totalTeams[] = $info;
                    }
                }
            }

            $data['getData']['league'] = $newMergedArray;
            $data['getData']['team']   = $totalTeams;
        }

        // Sports data
        $data['sports'] = $this->teamModel->all_sports();

echo view('site/index', $data);    }

public function help()
{
    $session = \Config\Services::session();
    
    if ($session->get('lang') == 'spanish') {
        return view('site/help_spanish');
    } else {
        return view('site/help_english');
    }
}

public function privacy_terms()
{
    $session = \Config\Services::session();
    
    if ($session->get('lang') == 'spanish') {
        return view('site/privacy_policy_spanish');
    } else {
        return view('site/privacy_policy_english');
    }
}

public function terms()
{
    $session = \Config\Services::session();
    
    if ($session->get('lang') == 'spanish') {
        return view('site/terms_conditions_spanish');
    } else {
        return view('site/terms_conditions_english');
    }
}


public function login()
{
    $siteModel = new \App\Models\SiteModel();
    $res = $siteModel->login();
    return $this->response->setBody($res);
}





}
