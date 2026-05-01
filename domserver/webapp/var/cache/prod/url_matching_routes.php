<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/jury/analysis' => [[['_route' => 'analysis_index', '_controller' => 'App\\Controller\\Jury\\AnalysisController::indexAction'], null, null, null, false, false, null]],
        '/jury/analysis/languages' => [[['_route' => 'analysis_languages', '_controller' => 'App\\Controller\\Jury\\AnalysisController::languagesAction'], null, null, null, false, false, null]],
        '/jury/auditlog' => [[['_route' => 'jury_auditlog', '_controller' => 'App\\Controller\\Jury\\AuditLogController::indexAction'], null, null, null, false, false, null]],
        '/jury/balloons' => [[['_route' => 'jury_balloons', '_controller' => 'App\\Controller\\Jury\\BalloonController::indexAction'], null, null, null, false, false, null]],
        '/jury/clarifications' => [[['_route' => 'jury_clarifications', '_controller' => 'App\\Controller\\Jury\\ClarificationController::indexAction'], null, null, null, false, false, null]],
        '/jury/clarifications/send' => [[['_route' => 'jury_clarification_new', '_controller' => 'App\\Controller\\Jury\\ClarificationController::composeClarificationAction'], null, null, null, false, false, null]],
        '/jury/config' => [[['_route' => 'jury_config', '_controller' => 'App\\Controller\\Jury\\ConfigController::indexAction'], null, null, null, false, false, null]],
        '/jury/config/check' => [[['_route' => 'jury_config_check', '_controller' => 'App\\Controller\\Jury\\ConfigController::checkAction'], null, null, null, false, false, null]],
        '/jury/contests' => [[['_route' => 'jury_contests', '_controller' => 'App\\Controller\\Jury\\ContestController::indexAction'], null, null, null, false, false, null]],
        '/jury/contests/add' => [[['_route' => 'jury_contest_add', '_controller' => 'App\\Controller\\Jury\\ContestController::addAction'], null, null, null, false, false, null]],
        '/jury/executables' => [[['_route' => 'jury_executables', '_controller' => 'App\\Controller\\Jury\\ExecutableController::indexAction'], null, null, null, false, false, null]],
        '/jury/executables/add' => [[['_route' => 'jury_executable_add', '_controller' => 'App\\Controller\\Jury\\ExecutableController::addAction'], null, null, null, false, false, null]],
        '/jury/external-contest' => [[['_route' => 'jury_external_contest', '_controller' => 'App\\Controller\\Jury\\ExternalContestController::indexAction'], null, null, null, true, false, null]],
        '/jury/external-contest/manage' => [[['_route' => 'jury_external_contest_manage', '_controller' => 'App\\Controller\\Jury\\ExternalContestController::manageAction'], null, null, null, false, false, null]],
        '/jury/import-export' => [[['_route' => 'jury_import_export', '_controller' => 'App\\Controller\\Jury\\ImportExportController::indexAction'], null, null, null, false, false, null]],
        '/jury/import-export/export/clarifications.html' => [[['_route' => 'jury_html_export_clarifications', '_controller' => 'App\\Controller\\Jury\\ImportExportController::exportClarificationsHtmlAction'], null, null, null, false, false, null]],
        '/jury/internal-errors' => [[['_route' => 'jury_internal_errors', '_controller' => 'App\\Controller\\Jury\\InternalErrorController::indexAction'], null, null, null, false, false, null]],
        '/jury/judgehosts' => [[['_route' => 'jury_judgehosts', '_controller' => 'App\\Controller\\Jury\\JudgehostController::indexAction'], null, null, null, false, false, null]],
        '/jury/judgehosts/edit/multiple' => [[['_route' => 'jury_judgehost_edit', '_controller' => 'App\\Controller\\Jury\\JudgehostController::editMultipleAction'], null, null, null, false, false, null]],
        '/jury' => [[['_route' => 'jury_index', '_controller' => 'App\\Controller\\Jury\\JuryMiscController::indexAction'], null, null, null, false, false, null]],
        '/jury/updates' => [[['_route' => 'jury_ajax_updates', '_controller' => 'App\\Controller\\Jury\\JuryMiscController::updatesAction'], null, ['GET' => 0], null, false, false, null]],
        '/jury/refresh-cache' => [[['_route' => 'jury_refresh_cache', '_controller' => 'App\\Controller\\Jury\\JuryMiscController::refreshCacheAction'], null, null, null, false, false, null]],
        '/jury/judging-verifier' => [[['_route' => 'jury_judging_verifier', '_controller' => 'App\\Controller\\Jury\\JuryMiscController::judgingVerifierAction'], null, null, null, false, false, null]],
        '/jury/adminer' => [[['_route' => 'jury_adminer', '_controller' => 'App\\Controller\\Jury\\JuryMiscController::adminer'], null, null, null, false, false, null]],
        '/jury/languages' => [[['_route' => 'jury_languages', '_controller' => 'App\\Controller\\Jury\\LanguageController::indexAction'], null, null, null, false, false, null]],
        '/jury/languages/add' => [[['_route' => 'jury_language_add', '_controller' => 'App\\Controller\\Jury\\LanguageController::addAction'], null, null, null, false, false, null]],
        '/jury/print' => [[['_route' => 'jury_print', '_controller' => 'App\\Controller\\Jury\\PrintController::showAction'], null, null, null, false, false, null]],
        '/jury/problems' => [[['_route' => 'jury_problems', '_controller' => 'App\\Controller\\Jury\\ProblemController::indexAction'], null, null, null, false, false, null]],
        '/jury/problems/problemset' => [[['_route' => 'jury_problemset', '_controller' => 'App\\Controller\\Jury\\ProblemController::problemsetAction'], null, null, null, false, false, null]],
        '/jury/problems/delete-multiple' => [[['_route' => 'jury_problem_delete_multiple', '_controller' => 'App\\Controller\\Jury\\ProblemController::deleteMultipleAction'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/jury/problems/add' => [[['_route' => 'jury_problem_add', '_controller' => 'App\\Controller\\Jury\\ProblemController::addAction'], null, null, null, false, false, null]],
        '/jury/queuetasks' => [[['_route' => 'jury_queue_tasks', '_controller' => 'App\\Controller\\Jury\\QueueTaskController::indexAction'], null, null, null, false, false, null]],
        '/jury/rejudgings' => [[['_route' => 'jury_rejudgings', '_controller' => 'App\\Controller\\Jury\\RejudgingController::indexAction'], null, null, null, false, false, null]],
        '/jury/rejudgings/add' => [[['_route' => 'jury_rejudging_add', '_controller' => 'App\\Controller\\Jury\\RejudgingController::addAction'], null, null, null, false, false, null]],
        '/jury/rejudgings/create' => [[['_route' => 'jury_create_rejudge', '_controller' => 'App\\Controller\\Jury\\RejudgingController::createAction'], null, ['POST' => 0], null, false, false, null]],
        '/jury/scoreboard' => [[['_route' => 'jury_scoreboard', '_controller' => 'App\\Controller\\Jury\\ScoreboardController::scoreboardAction'], null, null, null, false, false, null]],
        '/jury/shadow-differences' => [[['_route' => 'jury_shadow_differences', '_controller' => 'App\\Controller\\Jury\\ShadowDifferencesController::indexAction'], null, null, null, false, false, null]],
        '/jury/submissions' => [[['_route' => 'jury_submissions', '_controller' => 'App\\Controller\\Jury\\SubmissionController::indexAction'], null, null, null, false, false, null]],
        '/jury/affiliations' => [[['_route' => 'jury_team_affiliations', '_controller' => 'App\\Controller\\Jury\\TeamAffiliationController::indexAction'], null, null, null, false, false, null]],
        '/jury/affiliations/delete-multiple' => [[['_route' => 'jury_team_affiliation_delete_multiple', '_controller' => 'App\\Controller\\Jury\\TeamAffiliationController::deleteMultipleAction'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/jury/affiliations/add' => [[['_route' => 'jury_team_affiliation_add', '_controller' => 'App\\Controller\\Jury\\TeamAffiliationController::addAction'], null, null, null, false, false, null]],
        '/jury/categories' => [[['_route' => 'jury_team_categories', '_controller' => 'App\\Controller\\Jury\\TeamCategoryController::indexAction'], null, null, null, false, false, null]],
        '/jury/categories/add' => [[['_route' => 'jury_team_category_add', '_controller' => 'App\\Controller\\Jury\\TeamCategoryController::addAction'], null, null, null, false, false, null]],
        '/jury/categories/delete-multiple' => [[['_route' => 'jury_team_category_delete_multiple', '_controller' => 'App\\Controller\\Jury\\TeamCategoryController::deleteMultipleAction'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/jury/teams' => [[['_route' => 'jury_teams', '_controller' => 'App\\Controller\\Jury\\TeamController::indexAction'], null, null, null, false, false, null]],
        '/jury/teams/delete-multiple' => [[['_route' => 'jury_team_delete_multiple', '_controller' => 'App\\Controller\\Jury\\TeamController::deleteMultipleAction'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/jury/teams/add' => [[['_route' => 'jury_team_add', '_controller' => 'App\\Controller\\Jury\\TeamController::addAction'], null, null, null, false, false, null]],
        '/jury/users' => [[['_route' => 'jury_users', '_controller' => 'App\\Controller\\Jury\\UserController::indexAction'], null, null, null, false, false, null]],
        '/jury/users/add' => [[['_route' => 'jury_user_add', '_controller' => 'App\\Controller\\Jury\\UserController::addAction'], null, null, null, false, false, null]],
        '/jury/users/generate-passwords' => [[['_route' => 'jury_generate_passwords', '_controller' => 'App\\Controller\\Jury\\UserController::generatePasswordsAction'], null, null, null, false, false, null]],
        '/jury/users/reset_login_status' => [[['_route' => 'jury_reset_login_status', '_controller' => 'App\\Controller\\Jury\\UserController::resetTeamLoginStatus'], null, null, null, false, false, null]],
        '/jury/users/delete-multiple' => [[['_route' => 'jury_user_delete_multiple', '_controller' => 'App\\Controller\\Jury\\UserController::deleteMultipleAction'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/jury/versions' => [[['_route' => 'jury_versions', '_controller' => 'App\\Controller\\Jury\\VersionController::indexAction'], null, null, null, false, false, null]],
        '/public' => [[['_route' => 'public_index', '_controller' => 'App\\Controller\\PublicController::scoreboardAction'], null, null, null, false, false, null]],
        '/public/scoreboard' => [[['_route' => 'app_public_scoreboard', '_controller' => 'App\\Controller\\PublicController::scoreboardAction'], null, null, null, false, false, null]],
        '/public/scoreboard.zip' => [[['_route' => 'public_scoreboard_data_zip', '_controller' => 'App\\Controller\\PublicController::scoreboardDataZipAction'], null, null, null, false, false, null]],
        '/public/scoreboard-category-color.css' => [[['_route' => 'scoreboard_category_color_css', '_controller' => 'App\\Controller\\PublicController::scoreboardCategoryColorCss'], null, null, null, false, false, null]],
        '/public/problems' => [[['_route' => 'public_problems', '_controller' => 'App\\Controller\\PublicController::problemsAction'], null, null, null, false, false, null]],
        '/public/problemset' => [[['_route' => 'public_contest_problemset', '_controller' => 'App\\Controller\\PublicController::contestProblemsetAction'], null, null, null, false, false, null]],
        '/public/submissions-data.json' => [[['_route' => 'public_submissions_data', '_controller' => 'App\\Controller\\PublicController::submissionsDataAction'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'root', '_controller' => 'App\\Controller\\RootController::redirectAction'], null, null, null, false, false, null]],
        '/markdown-preview' => [[['_route' => 'markdown_preview', '_controller' => 'App\\Controller\\RootController::markdownPreview'], null, ['POST' => 0], null, false, false, null]],
        '/login' => [[['_route' => 'login', '_controller' => 'App\\Controller\\SecurityController::loginAction'], null, null, null, false, false, null]],
        '/register' => [[['_route' => 'register', '_controller' => 'App\\Controller\\SecurityController::registerAction'], null, null, null, false, false, null]],
        '/team/clarifications/add' => [[['_route' => 'team_clarification_add', '_controller' => 'App\\Controller\\Team\\ClarificationController::addAction'], null, null, null, false, false, null]],
        '/team/languages' => [[['_route' => 'team_languages', '_controller' => 'App\\Controller\\Team\\LanguageController::languagesAction'], null, null, null, false, false, null]],
        '/team' => [[['_route' => 'team_index', '_controller' => 'App\\Controller\\Team\\MiscController::homeAction'], null, null, null, false, false, null]],
        '/team/updates' => [[['_route' => 'team_ajax_updates', '_controller' => 'App\\Controller\\Team\\MiscController::updatesAction'], null, ['GET' => 0], null, false, false, null]],
        '/team/print' => [[['_route' => 'team_print', '_controller' => 'App\\Controller\\Team\\MiscController::printAction'], null, null, null, false, false, null]],
        '/team/docs' => [[['_route' => 'team_docs', '_controller' => 'App\\Controller\\Team\\MiscController::docsAction'], null, null, null, false, false, null]],
        '/team/problemset' => [[['_route' => 'team_contest_problemset', '_controller' => 'App\\Controller\\Team\\MiscController::contestProblemsetAction'], null, null, null, false, false, null]],
        '/team/problems' => [[['_route' => 'team_problems', '_controller' => 'App\\Controller\\Team\\ProblemController::problemsAction'], null, null, null, false, false, null]],
        '/team/scoreboard' => [[['_route' => 'team_scoreboard', '_controller' => 'App\\Controller\\Team\\ScoreboardController::scoreboardAction'], null, null, null, false, false, null]],
        '/api/v4/contests' => [
            [['_route' => 'v4_app_api_contest_addcontest', '_controller' => 'App\\Controller\\API\\ContestController::addContestAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'v4_app_api_contest_list', '_controller' => 'App\\Controller\\API\\ContestController::listAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
        ],
        '/api/v4/version' => [[['_route' => 'v4_app_api_generalinfo_getversion', '_controller' => 'App\\Controller\\API\\GeneralInfoController::getVersionAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/v4/info' => [[['_route' => 'v4_app_api_generalinfo_getinfo', '_controller' => 'App\\Controller\\API\\GeneralInfoController::getInfoAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/v4' => [[['_route' => 'v4_api_root', '_controller' => 'App\\Controller\\API\\GeneralInfoController::getInfoAction', '_format' => 'json'], null, ['GET' => 0], null, true, false, null]],
        '/api/v4/status' => [[['_route' => 'v4_app_api_generalinfo_getstatus', '_controller' => 'App\\Controller\\API\\GeneralInfoController::getStatusAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/v4/user' => [[['_route' => 'v4_app_api_generalinfo_getuser', '_controller' => 'App\\Controller\\API\\GeneralInfoController::getUserAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/v4/config' => [
            [['_route' => 'v4_app_api_generalinfo_getdatabaseconfiguration', '_controller' => 'App\\Controller\\API\\GeneralInfoController::getDatabaseConfigurationAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'v4_app_api_generalinfo_updateconfiguration', '_controller' => 'App\\Controller\\API\\GeneralInfoController::updateConfigurationAction', '_format' => 'json'], null, ['PUT' => 0], null, false, false, null],
        ],
        '/api/v4/config/check' => [[['_route' => 'v4_app_api_generalinfo_getconfigcheck', '_controller' => 'App\\Controller\\API\\GeneralInfoController::getConfigCheckAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/v4/problems' => [[['_route' => 'v4_app_api_generalinfo_addproblem', '_controller' => 'App\\Controller\\API\\GeneralInfoController::addProblemAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null]],
        '/api/v4/judgehosts' => [
            [['_route' => 'v4_app_api_judgehost_getjudgehosts', '_controller' => 'App\\Controller\\API\\JudgehostController::getJudgehostsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'v4_app_api_judgehost_createjudgehost', '_controller' => 'App\\Controller\\API\\JudgehostController::createJudgehostAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/v4/judgements' => [[['_route' => 'v4_app_api_judgement_list_1', '_controller' => 'App\\Controller\\API\\JudgementController::listAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/v4/languages' => [
            [['_route' => 'v4_app_api_language_list', '_controller' => 'App\\Controller\\API\\LanguageController::listAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'v4_app_api_language_configurelanguages', '_controller' => 'App\\Controller\\API\\LanguageController::configureLanguagesAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/v4/metrics/prometheus' => [[['_route' => 'v4_app_api_metrics_prometheus', '_controller' => 'App\\Controller\\API\\MetricsController::prometheusAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/v4/organizations' => [
            [['_route' => 'v4_app_api_organization_list_1', '_controller' => 'App\\Controller\\API\\OrganizationController::listAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'v4_app_api_organization_add_1', '_controller' => 'App\\Controller\\API\\OrganizationController::addAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/v4/printing/team' => [[['_route' => 'v4_app_api_print_printasteam', '_controller' => 'App\\Controller\\API\\PrintController::printAsTeam', '_format' => 'json'], null, ['POST' => 0], null, false, false, null]],
        '/api/v4/submissions' => [[['_route' => 'v4_app_api_submission_list', '_controller' => 'App\\Controller\\API\\SubmissionController::listAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/v4/teams' => [
            [['_route' => 'v4_app_api_team_list_1', '_controller' => 'App\\Controller\\API\\TeamController::listAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'v4_app_api_team_add_1', '_controller' => 'App\\Controller\\API\\TeamController::addAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/v4/users/groups' => [[['_route' => 'v4_app_api_user_addgroups', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::addGroupsAction'], null, ['POST' => 0], null, false, false, null]],
        '/api/v4/users/organizations' => [[['_route' => 'v4_app_api_user_addorganizations', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::addOrganizationsAction'], null, ['POST' => 0], null, false, false, null]],
        '/api/v4/users/teams' => [[['_route' => 'v4_app_api_user_addteams', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::addTeamsAction'], null, ['POST' => 0], null, false, false, null]],
        '/api/v4/users/accounts' => [[['_route' => 'v4_app_api_user_addaccounts', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::addAccountsAction'], null, ['POST' => 0], null, false, false, null]],
        '/api/v4/users' => [
            [['_route' => 'v4_app_api_user_list', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::listAction'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'v4_app_api_user_add', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::addAction'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/contests' => [
            [['_route' => 'current_app_api_contest_addcontest', '_controller' => 'App\\Controller\\API\\ContestController::addContestAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
            [['_route' => 'current_app_api_contest_list', '_controller' => 'App\\Controller\\API\\ContestController::listAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
        ],
        '/api/version' => [[['_route' => 'current_app_api_generalinfo_getversion', '_controller' => 'App\\Controller\\API\\GeneralInfoController::getVersionAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/info' => [[['_route' => 'current_app_api_generalinfo_getinfo', '_controller' => 'App\\Controller\\API\\GeneralInfoController::getInfoAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api' => [[['_route' => 'current_api_root', '_controller' => 'App\\Controller\\API\\GeneralInfoController::getInfoAction', '_format' => 'json'], null, ['GET' => 0], null, true, false, null]],
        '/api/status' => [[['_route' => 'current_app_api_generalinfo_getstatus', '_controller' => 'App\\Controller\\API\\GeneralInfoController::getStatusAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/user' => [[['_route' => 'current_app_api_generalinfo_getuser', '_controller' => 'App\\Controller\\API\\GeneralInfoController::getUserAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/config' => [
            [['_route' => 'current_app_api_generalinfo_getdatabaseconfiguration', '_controller' => 'App\\Controller\\API\\GeneralInfoController::getDatabaseConfigurationAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'current_app_api_generalinfo_updateconfiguration', '_controller' => 'App\\Controller\\API\\GeneralInfoController::updateConfigurationAction', '_format' => 'json'], null, ['PUT' => 0], null, false, false, null],
        ],
        '/api/config/check' => [[['_route' => 'current_app_api_generalinfo_getconfigcheck', '_controller' => 'App\\Controller\\API\\GeneralInfoController::getConfigCheckAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/problems' => [[['_route' => 'current_app_api_generalinfo_addproblem', '_controller' => 'App\\Controller\\API\\GeneralInfoController::addProblemAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null]],
        '/api/judgehosts' => [
            [['_route' => 'current_app_api_judgehost_getjudgehosts', '_controller' => 'App\\Controller\\API\\JudgehostController::getJudgehostsAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'current_app_api_judgehost_createjudgehost', '_controller' => 'App\\Controller\\API\\JudgehostController::createJudgehostAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/judgements' => [[['_route' => 'current_app_api_judgement_list_1', '_controller' => 'App\\Controller\\API\\JudgementController::listAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/languages' => [
            [['_route' => 'current_app_api_language_list', '_controller' => 'App\\Controller\\API\\LanguageController::listAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'current_app_api_language_configurelanguages', '_controller' => 'App\\Controller\\API\\LanguageController::configureLanguagesAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/metrics/prometheus' => [[['_route' => 'current_app_api_metrics_prometheus', '_controller' => 'App\\Controller\\API\\MetricsController::prometheusAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/organizations' => [
            [['_route' => 'current_app_api_organization_list_1', '_controller' => 'App\\Controller\\API\\OrganizationController::listAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'current_app_api_organization_add_1', '_controller' => 'App\\Controller\\API\\OrganizationController::addAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/printing/team' => [[['_route' => 'current_app_api_print_printasteam', '_controller' => 'App\\Controller\\API\\PrintController::printAsTeam', '_format' => 'json'], null, ['POST' => 0], null, false, false, null]],
        '/api/submissions' => [[['_route' => 'current_app_api_submission_list', '_controller' => 'App\\Controller\\API\\SubmissionController::listAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null]],
        '/api/teams' => [
            [['_route' => 'current_app_api_team_list_1', '_controller' => 'App\\Controller\\API\\TeamController::listAction', '_format' => 'json'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'current_app_api_team_add_1', '_controller' => 'App\\Controller\\API\\TeamController::addAction', '_format' => 'json'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/users/groups' => [[['_route' => 'current_app_api_user_addgroups', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::addGroupsAction'], null, ['POST' => 0], null, false, false, null]],
        '/api/users/organizations' => [[['_route' => 'current_app_api_user_addorganizations', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::addOrganizationsAction'], null, ['POST' => 0], null, false, false, null]],
        '/api/users/teams' => [[['_route' => 'current_app_api_user_addteams', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::addTeamsAction'], null, ['POST' => 0], null, false, false, null]],
        '/api/users/accounts' => [[['_route' => 'current_app_api_user_addaccounts', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::addAccountsAction'], null, ['POST' => 0], null, false, false, null]],
        '/api/users' => [
            [['_route' => 'current_app_api_user_list', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::listAction'], null, ['GET' => 0], null, false, false, null],
            [['_route' => 'current_app_api_user_add', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::addAction'], null, ['POST' => 0], null, false, false, null],
        ],
        '/api/doc.json' => [[['_route' => 'app.swagger', '_controller' => 'nelmio_api_doc.controller.swagger'], null, ['GET' => 0], null, false, false, null]],
        '/api/doc' => [[['_route' => 'app.swagger_ui', '_controller' => 'nelmio_api_doc.controller.swagger_ui'], null, ['GET' => 0], null, false, false, null]],
        '/logout' => [[['_route' => 'logout'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/jury/(?'
                    .'|a(?'
                        .'|nalysis/(?'
                            .'|team/([^/]++)(*:44)'
                            .'|problem/([^/]++)(*:67)'
                        .')'
                        .'|jax/([^/]++)(*:87)'
                        .'|ffiliations/(?'
                            .'|(\\d+)(*:114)'
                            .'|(\\d+)/edit(*:132)'
                            .'|(\\d+)/delete(*:152)'
                        .')'
                    .')'
                    .'|balloons/([^/]++)/done(*:184)'
                    .'|c(?'
                        .'|larifications/(?'
                            .'|(\\d+)(*:218)'
                            .'|(\\d+)/claim(*:237)'
                            .'|(\\d+)/set\\-answered(*:264)'
                            .'|(\\d+)/change\\-subject(*:293)'
                            .'|(\\d+)/change\\-queue(*:320)'
                        .')'
                        .'|on(?'
                            .'|fig/(?'
                                .'|tail\\-log/([a-z0-9-]+\\.log)(*:368)'
                                .'|download\\-log/([a-z0-9-]+\\.log)(*:407)'
                            .')'
                            .'|tests/(?'
                                .'|(\\d+)(*:430)'
                                .'|([^/]++)/toggle/(submit|balloons|tiebreaker|medals|public)(*:496)'
                                .'|(\\d+)/remove\\-interval/([^/]++)(*:535)'
                                .'|(\\d+)/edit(*:553)'
                                .'|(\\d+)/delete(*:573)'
                                .'|(\\d+)/problems/(\\d+)/delete(*:608)'
                                .'|(\\d+)/prefetch(*:630)'
                                .'|(\\d+)/finalize(*:652)'
                                .'|(\\d+)/([^/]++)/doNow(*:680)'
                                .'|(\\d+)/request\\-remaining(*:712)'
                                .'|(\\d+)/problems/(\\d+)/request\\-remaining(*:759)'
                                .'|(\\d+)/lock(*:777)'
                                .'|(\\d+)/unlock(*:797)'
                                .'|(\\d+)/samples\\.zip(*:823)'
                                .'|(\\d+)/(public|unfrozen)\\-scoreboard\\.zip(*:871)'
                                .'|(\\d+)/problemset(*:895)'
                            .')'
                        .')'
                        .'|hange\\-contest/(-?\\d+)(*:927)'
                        .'|ategories/(?'
                            .'|(\\d+)(*:953)'
                            .'|(\\d+)/edit(*:971)'
                            .'|(\\d+)/delete(*:991)'
                            .'|(\\d+)/request\\-remaining(*:1023)'
                        .')'
                    .')'
                    .'|executables/([^/]++)(?'
                        .'|(*:1057)'
                        .'|/d(?'
                            .'|ownload(?'
                                .'|(*:1081)'
                                .'|/([^/]++)(*:1099)'
                            .')'
                            .'|elete(?'
                                .'|/([^/]++)(*:1126)'
                                .'|(*:1135)'
                            .')'
                        .')'
                    .')'
                    .'|i(?'
                        .'|mport\\-export/export/(groups|teams|wf_results|full_results)\\.tsv(*:1215)'
                        .'|nternal\\-errors/(?'
                            .'|(\\d+)(*:1248)'
                            .'|(\\d+)/(ignore|resolve)(*:1279)'
                        .')'
                    .')'
                    .'|judgehosts/(?'
                        .'|([^/]++)(?'
                            .'|(*:1315)'
                            .'|/(?'
                                .'|d(?'
                                    .'|elete(*:1337)'
                                    .'|isable(*:1352)'
                                .')'
                                .'|enable(*:1368)'
                            .')'
                        .')'
                        .'|enable\\-all(*:1390)'
                        .'|disable\\-all(*:1411)'
                        .'|autohide(*:1428)'
                    .')'
                    .'|languages/([^/]++)(?'
                        .'|(*:1459)'
                        .'|/(?'
                            .'|toggle\\-(?'
                                .'|submit(*:1489)'
                                .'|judge(*:1503)'
                                .'|filter\\-compiler\\-flags(*:1535)'
                            .')'
                            .'|edit(*:1549)'
                            .'|delete(*:1564)'
                            .'|request\\-remaining(*:1591)'
                        .')'
                    .')'
                    .'|problems/(?'
                        .'|(\\d+)/samples\\.zip(*:1632)'
                        .'|(\\d+)/export(*:1653)'
                        .'|(\\d+)(*:1667)'
                        .'|(\\d+)/statement(*:1691)'
                        .'|(\\d+)/testcases(*:1715)'
                        .'|(\\d+)/testcases/(\\d+)/move/(up|down)(*:1760)'
                        .'|(\\d+)/testcases/(\\d+)/fetch/(input|output|image)(*:1817)'
                        .'|(\\d+)/edit(*:1836)'
                        .'|(\\d+)/delete(*:1857)'
                        .'|attachments/(?'
                            .'|(\\d+)(*:1886)'
                            .'|(\\d+)/delete(*:1907)'
                        .')'
                        .'|(\\d+)/delete_testcase(*:1938)'
                        .'|(\\d+)/request\\-remaining(*:1971)'
                        .'|([^/]++)/([^/]++)/toggle/(judge|submit)(*:2019)'
                    .')'
                    .'|queuetasks/([^/]++)/(?'
                        .'|change\\-priority/([^/]++)(*:2077)'
                        .'|judgetasks(*:2096)'
                    .')'
                    .'|rejudgings/(?'
                        .'|(\\d+)(*:2125)'
                        .'|(\\d+)/(cancel|apply)(*:2154)'
                    .')'
                    .'|submissions/(?'
                        .'|(\\d+)(*:2184)'
                        .'|request\\-(?'
                            .'|full\\-debug/([^/]++)(*:2225)'
                            .'|output/([^/]++)/([^/]++)(*:2258)'
                        .')'
                        .'|download\\-full\\-debug/([^/]++)(*:2298)'
                        .'|by\\-(?'
                            .'|judging\\-id/([^/]++)(*:2334)'
                            .'|external\\-(?'
                                .'|judgement\\-id/([^/]++)(*:2378)'
                                .'|id/([^/]++)(*:2398)'
                            .')'
                            .'|contest\\-and\\-external\\-id/([^/]++)/([^/]++)(*:2452)'
                        .')'
                        .'|([^/]++)/(?'
                            .'|runs/([^/]++)/([^/]++)/team\\-output(*:2509)'
                            .'|source(*:2524)'
                            .'|edit\\-source(*:2545)'
                        .')'
                        .'|(\\d+)/request\\-remaining(*:2579)'
                        .'|(\\d+)/update\\-status(*:2608)'
                        .'|(\\d+)/verify(*:2629)'
                        .'|shadow\\-difference/(\\d+)/verify(*:2669)'
                        .'|(\\d+)/create\\-tasks(*:2697)'
                    .')'
                    .'|teams/(?'
                        .'|(\\d+)(*:2721)'
                        .'|(\\d+)/edit(*:2740)'
                        .'|(\\d+)/delete(*:2761)'
                    .')'
                    .'|users/(?'
                        .'|(\\d+)(*:2785)'
                        .'|(\\d+)/edit(*:2804)'
                        .'|(\\d+)/delete(*:2825)'
                    .')'
                    .'|versions/(?'
                        .'|(\\d+)/promote_compiler(*:2869)'
                        .'|(\\d+)/promote_runner(*:2898)'
                    .')'
                .')'
                .'|/public/(?'
                    .'|change\\-contest/(-?\\d+)(*:2943)'
                    .'|team/(\\d+)(*:2962)'
                    .'|problems/(\\d+)/statement(*:2995)'
                    .'|(\\d+)/attachment/(\\d+)(*:3026)'
                    .'|(\\d+)/samples\\.zip(*:3053)'
                    .'|submissions(?'
                        .'|/team/([^/]++)/problem/([^/]++)(*:3107)'
                        .'|\\-data/team/([^/]++)/problem/([^/\\.]++)\\.json(*:3161)'
                    .')'
                .')'
                .'|/team/(?'
                    .'|c(?'
                        .'|larifications/(?'
                            .'|by\\-problem/(\\d+)(*:3219)'
                            .'|(\\d+)(*:3233)'
                        .')'
                        .'|hange\\-contest/(-?\\d+)(*:3265)'
                    .')'
                    .'|problems/(\\d+)/statement(*:3299)'
                    .'|(\\d+)/attachment/(\\d+)(*:3330)'
                    .'|(\\d+)/samples\\.zip(*:3357)'
                    .'|team/(\\d+)(*:3376)'
                    .'|submi(?'
                        .'|t(?:/([^/]++))?(*:3408)'
                        .'|ssion/(?'
                            .'|(\\d+)(*:3431)'
                            .'|(\\d+)/download(*:3454)'
                        .')'
                    .')'
                .')'
                .'|/api/(?'
                    .'|v4/(?'
                        .'|co(?'
                            .'|ntests/([^/]++)(?'
                                .'|/(?'
                                    .'|a(?'
                                        .'|cc(?'
                                            .'|ess(*:3519)'
                                            .'|ount(?'
                                                .'|s(?'
                                                    .'|(*:3539)'
                                                    .'|/([^/]++)(*:3557)'
                                                .')'
                                                .'|(*:3567)'
                                            .')'
                                        .')'
                                        .'|wards(?'
                                            .'|(*:3586)'
                                            .'|/([^/]++)(*:3604)'
                                        .')'
                                    .')'
                                    .'|ba(?'
                                        .'|lloons(?'
                                            .'|(*:3629)'
                                            .'|/(\\d+)/done(*:3649)'
                                        .')'
                                        .'|nner(?'
                                            .'|(*:3666)'
                                        .')'
                                    .')'
                                    .'|c(?'
                                        .'|larifications(?'
                                            .'|(*:3697)'
                                            .'|/([^/]++)(?'
                                                .'|(*:3718)'
                                            .')'
                                            .'|(*:3728)'
                                        .')'
                                        .'|ontest\\-yaml(*:3750)'
                                    .')'
                                    .'|problems(?'
                                        .'|et(?'
                                            .'|(*:3776)'
                                        .')'
                                        .'|/(?'
                                            .'|add\\-data(*:3799)'
                                            .'|([^/]++)(?'
                                                .'|(*:3819)'
                                                .'|/(?'
                                                    .'|statement(*:3841)'
                                                    .'|attachment/([^/]++)(*:3869)'
                                                .')'
                                            .')'
                                        .')'
                                        .'|(*:3881)'
                                    .')'
                                    .'|s(?'
                                        .'|tat(?'
                                            .'|e(*:3902)'
                                            .'|us(*:3913)'
                                        .')'
                                        .'|amples\\.zip(*:3934)'
                                        .'|coreboard(*:3952)'
                                        .'|ubmissions(?'
                                            .'|(*:3974)'
                                            .'|/([^/]++)(?'
                                                .'|(*:3995)'
                                                .'|/(?'
                                                    .'|files(*:4013)'
                                                    .'|source\\-code(*:4034)'
                                                .')'
                                            .')'
                                            .'|(*:4045)'
                                        .')'
                                    .')'
                                    .'|event\\-feed(*:4067)'
                                    .'|groups(?'
                                        .'|(*:4085)'
                                        .'|/([^/]++)(?'
                                            .'|(*:4106)'
                                        .')'
                                        .'|(*:4116)'
                                    .')'
                                    .'|judgement(?'
                                        .'|s(?'
                                            .'|(*:4142)'
                                            .'|/(\\d+)(*:4157)'
                                        .')'
                                        .'|\\-types(?'
                                            .'|(*:4177)'
                                            .'|/([^/]++)(*:4195)'
                                        .')'
                                    .')'
                                    .'|languages(?'
                                        .'|(*:4218)'
                                        .'|/([^/]++)(*:4236)'
                                    .')'
                                    .'|organizations(?'
                                        .'|(*:4262)'
                                        .'|/([^/]++)(?'
                                            .'|(*:4283)'
                                            .'|/logo(?'
                                                .'|(*:4300)'
                                            .')'
                                        .')'
                                        .'|(*:4311)'
                                    .')'
                                    .'|runs(?'
                                        .'|(*:4328)'
                                        .'|/(\\d+)(*:4343)'
                                    .')'
                                    .'|teams(?'
                                        .'|(*:4361)'
                                        .'|/([^/]++)(?'
                                            .'|(*:4382)'
                                            .'|/photo(?'
                                                .'|(*:4400)'
                                            .')'
                                        .')'
                                        .'|(*:4411)'
                                    .')'
                                .')'
                                .'|(*:4422)'
                            .')'
                            .'|untry\\-flags/([^/]++)/([^/]++)(*:4462)'
                        .')'
                        .'|executables/([^/]++)(*:4492)'
                        .'|judge(?'
                            .'|hosts/(?'
                                .'|([^/]++)(*:4526)'
                                .'|update\\-judging/([^/]++)/(\\d+)(*:4565)'
                                .'|add\\-(?'
                                    .'|debug\\-info/([^/]++)/(\\d+)(*:4608)'
                                    .'|judging\\-run/([^/]++)/(\\d+)(*:4644)'
                                .')'
                                .'|internal\\-error(*:4669)'
                                .'|get_(?'
                                    .'|files/([^/]++)/(\\d+)(*:4705)'
                                    .'|version_commands/(\\d+)(*:4736)'
                                .')'
                                .'|check_versions/([^/]++)(*:4769)'
                                .'|fetch\\-work(*:4789)'
                            .')'
                            .'|ments/(\\d+)(*:4810)'
                        .')'
                        .'|languages/([^/]++)(?'
                            .'|(*:4841)'
                            .'|/executable(*:4861)'
                        .')'
                        .'|organizations/([^/]++)(?'
                            .'|(*:4896)'
                            .'|/logo(?'
                                .'|(*:4913)'
                            .')'
                        .')'
                        .'|submissions/([^/]++)(?'
                            .'|(*:4947)'
                            .'|/files(*:4962)'
                        .')'
                        .'|teams/([^/]++)(?'
                            .'|(*:4989)'
                            .'|/photo(?'
                                .'|(*:5007)'
                            .')'
                        .')'
                        .'|users/([^/]++)(?'
                            .'|(*:5035)'
                        .')'
                    .')'
                    .'|co(?'
                        .'|ntests/([^/]++)(?'
                            .'|/(?'
                                .'|a(?'
                                    .'|cc(?'
                                        .'|ess(*:5085)'
                                        .'|ount(?'
                                            .'|s(?'
                                                .'|(*:5105)'
                                                .'|/([^/]++)(*:5123)'
                                            .')'
                                            .'|(*:5133)'
                                        .')'
                                    .')'
                                    .'|wards(?'
                                        .'|(*:5152)'
                                        .'|/([^/]++)(*:5170)'
                                    .')'
                                .')'
                                .'|ba(?'
                                    .'|lloons(?'
                                        .'|(*:5195)'
                                        .'|/(\\d+)/done(*:5215)'
                                    .')'
                                    .'|nner(?'
                                        .'|(*:5232)'
                                    .')'
                                .')'
                                .'|c(?'
                                    .'|larifications(?'
                                        .'|(*:5263)'
                                        .'|/([^/]++)(?'
                                            .'|(*:5284)'
                                        .')'
                                        .'|(*:5294)'
                                    .')'
                                    .'|ontest\\-yaml(*:5316)'
                                .')'
                                .'|problems(?'
                                    .'|et(?'
                                        .'|(*:5342)'
                                    .')'
                                    .'|/(?'
                                        .'|add\\-data(*:5365)'
                                        .'|([^/]++)(?'
                                            .'|(*:5385)'
                                            .'|/(?'
                                                .'|statement(*:5407)'
                                                .'|attachment/([^/]++)(*:5435)'
                                            .')'
                                        .')'
                                    .')'
                                    .'|(*:5447)'
                                .')'
                                .'|s(?'
                                    .'|tat(?'
                                        .'|e(*:5468)'
                                        .'|us(*:5479)'
                                    .')'
                                    .'|amples\\.zip(*:5500)'
                                    .'|coreboard(*:5518)'
                                    .'|ubmissions(?'
                                        .'|(*:5540)'
                                        .'|/([^/]++)(?'
                                            .'|(*:5561)'
                                            .'|/(?'
                                                .'|files(*:5579)'
                                                .'|source\\-code(*:5600)'
                                            .')'
                                        .')'
                                        .'|(*:5611)'
                                    .')'
                                .')'
                                .'|event\\-feed(*:5633)'
                                .'|groups(?'
                                    .'|(*:5651)'
                                    .'|/([^/]++)(?'
                                        .'|(*:5672)'
                                    .')'
                                    .'|(*:5682)'
                                .')'
                                .'|judgement(?'
                                    .'|s(?'
                                        .'|(*:5708)'
                                        .'|/(\\d+)(*:5723)'
                                    .')'
                                    .'|\\-types(?'
                                        .'|(*:5743)'
                                        .'|/([^/]++)(*:5761)'
                                    .')'
                                .')'
                                .'|languages(?'
                                    .'|(*:5784)'
                                    .'|/([^/]++)(*:5802)'
                                .')'
                                .'|organizations(?'
                                    .'|(*:5828)'
                                    .'|/([^/]++)(?'
                                        .'|(*:5849)'
                                        .'|/logo(?'
                                            .'|(*:5866)'
                                        .')'
                                    .')'
                                    .'|(*:5877)'
                                .')'
                                .'|runs(?'
                                    .'|(*:5894)'
                                    .'|/(\\d+)(*:5909)'
                                .')'
                                .'|teams(?'
                                    .'|(*:5927)'
                                    .'|/([^/]++)(?'
                                        .'|(*:5948)'
                                        .'|/photo(?'
                                            .'|(*:5966)'
                                        .')'
                                    .')'
                                    .'|(*:5977)'
                                .')'
                            .')'
                            .'|(*:5988)'
                        .')'
                        .'|untry\\-flags/([^/]++)/([^/]++)(*:6028)'
                    .')'
                    .'|executables/([^/]++)(*:6058)'
                    .'|judge(?'
                        .'|hosts/(?'
                            .'|([^/]++)(*:6092)'
                            .'|update\\-judging/([^/]++)/(\\d+)(*:6131)'
                            .'|add\\-(?'
                                .'|debug\\-info/([^/]++)/(\\d+)(*:6174)'
                                .'|judging\\-run/([^/]++)/(\\d+)(*:6210)'
                            .')'
                            .'|internal\\-error(*:6235)'
                            .'|get_(?'
                                .'|files/([^/]++)/(\\d+)(*:6271)'
                                .'|version_commands/(\\d+)(*:6302)'
                            .')'
                            .'|check_versions/([^/]++)(*:6335)'
                            .'|fetch\\-work(*:6355)'
                        .')'
                        .'|ments/(\\d+)(*:6376)'
                    .')'
                    .'|languages/([^/]++)(?'
                        .'|(*:6407)'
                        .'|/executable(*:6427)'
                    .')'
                    .'|organizations/([^/]++)(?'
                        .'|(*:6462)'
                        .'|/logo(?'
                            .'|(*:6479)'
                        .')'
                    .')'
                    .'|submissions/([^/]++)(?'
                        .'|(*:6513)'
                        .'|/files(*:6528)'
                    .')'
                    .'|teams/([^/]++)(?'
                        .'|(*:6555)'
                        .'|/photo(?'
                            .'|(*:6573)'
                        .')'
                    .')'
                    .'|users/([^/]++)(?'
                        .'|(*:6601)'
                    .')'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        44 => [[['_route' => 'analysis_team', '_controller' => 'App\\Controller\\Jury\\AnalysisController::teamAction'], ['team'], null, null, false, true, null]],
        67 => [[['_route' => 'analysis_problem', '_controller' => 'App\\Controller\\Jury\\AnalysisController::problemAction'], ['probid'], null, null, false, true, null]],
        87 => [[['_route' => 'jury_ajax_data', '_controller' => 'App\\Controller\\Jury\\JuryMiscController::ajaxDataAction'], ['datatype'], ['GET' => 0], null, false, true, null]],
        114 => [[['_route' => 'jury_team_affiliation', '_controller' => 'App\\Controller\\Jury\\TeamAffiliationController::viewAction'], ['affilId'], null, null, false, true, null]],
        132 => [[['_route' => 'jury_team_affiliation_edit', '_controller' => 'App\\Controller\\Jury\\TeamAffiliationController::editAction'], ['affilId'], null, null, false, false, null]],
        152 => [[['_route' => 'jury_team_affiliation_delete', '_controller' => 'App\\Controller\\Jury\\TeamAffiliationController::deleteAction'], ['affilId'], null, null, false, false, null]],
        184 => [[['_route' => 'jury_balloons_setdone', '_controller' => 'App\\Controller\\Jury\\BalloonController::setDoneAction'], ['balloonId'], null, null, false, false, null]],
        218 => [[['_route' => 'jury_clarification', '_controller' => 'App\\Controller\\Jury\\ClarificationController::viewAction'], ['id'], null, null, false, true, null]],
        237 => [[['_route' => 'jury_clarification_claim', '_controller' => 'App\\Controller\\Jury\\ClarificationController::toggleClaimAction'], ['clarId'], null, null, false, false, null]],
        264 => [[['_route' => 'jury_clarification_set_answered', '_controller' => 'App\\Controller\\Jury\\ClarificationController::toggleAnsweredAction'], ['clarId'], null, null, false, false, null]],
        293 => [[['_route' => 'jury_clarification_change_subject', '_controller' => 'App\\Controller\\Jury\\ClarificationController::changeSubjectAction'], ['clarId'], null, null, false, false, null]],
        320 => [[['_route' => 'jury_clarification_change_queue', '_controller' => 'App\\Controller\\Jury\\ClarificationController::changeQueueAction'], ['clarId'], null, null, false, false, null]],
        368 => [[['_route' => 'jury_tail_log', '_controller' => 'App\\Controller\\Jury\\ConfigController::tailLogAction'], ['logFile'], null, null, false, true, null]],
        407 => [[['_route' => 'jury_download_log', '_controller' => 'App\\Controller\\Jury\\ConfigController::downloadLogAction'], ['logFile'], null, null, false, true, null]],
        430 => [[['_route' => 'jury_contest', '_controller' => 'App\\Controller\\Jury\\ContestController::viewAction'], ['contestId'], null, null, false, true, null]],
        496 => [[['_route' => 'jury_contest_toggle', '_controller' => 'App\\Controller\\Jury\\ContestController::toggleSubmitAction'], ['contestId', 'type'], null, null, false, true, null]],
        535 => [[['_route' => 'jury_contest_remove_interval', '_controller' => 'App\\Controller\\Jury\\ContestController::removeIntervalAction'], ['contestId', 'intervalId'], ['POST' => 0], null, false, true, null]],
        553 => [[['_route' => 'jury_contest_edit', '_controller' => 'App\\Controller\\Jury\\ContestController::editAction'], ['contestId'], null, null, false, false, null]],
        573 => [[['_route' => 'jury_contest_delete', '_controller' => 'App\\Controller\\Jury\\ContestController::deleteAction'], ['contestId'], null, null, false, false, null]],
        608 => [[['_route' => 'jury_contest_problem_delete', '_controller' => 'App\\Controller\\Jury\\ContestController::deleteProblemAction'], ['contestId', 'probId'], null, null, false, false, null]],
        630 => [[['_route' => 'jury_contest_prefetch', '_controller' => 'App\\Controller\\Jury\\ContestController::prefetchAction'], ['contestId'], null, null, false, false, null]],
        652 => [[['_route' => 'jury_contest_finalize', '_controller' => 'App\\Controller\\Jury\\ContestController::finalizeAction'], ['contestId'], null, null, false, false, null]],
        680 => [[['_route' => 'jury_contest_donow', '_controller' => 'App\\Controller\\Jury\\ContestController::doNowAction'], ['contestId', 'time'], null, null, false, false, null]],
        712 => [[['_route' => 'jury_contest_request_remaining', '_controller' => 'App\\Controller\\Jury\\ContestController::requestRemainingRunsWholeContestAction'], ['contestId'], null, null, false, false, null]],
        759 => [[['_route' => 'jury_contest_problem_request_remaining', '_controller' => 'App\\Controller\\Jury\\ContestController::requestRemainingRunsContestProblemAction'], ['contestId', 'probId'], null, null, false, false, null]],
        777 => [[['_route' => 'jury_contest_lock', '_controller' => 'App\\Controller\\Jury\\ContestController::lockAction'], ['contestId'], null, null, false, false, null]],
        797 => [[['_route' => 'jury_contest_unlock', '_controller' => 'App\\Controller\\Jury\\ContestController::unlockAction'], ['contestId'], null, null, false, false, null]],
        823 => [[['_route' => 'jury_contest_samples_data_zip', '_controller' => 'App\\Controller\\Jury\\ContestController::samplesDataZipAction'], ['contestId'], null, null, false, false, null]],
        871 => [[['_route' => 'jury_scoreboard_data_zip', '_controller' => 'App\\Controller\\Jury\\ContestController::scoreboardDataZipAction'], ['contestId', 'type'], null, null, false, false, null]],
        895 => [[['_route' => 'jury_contest_problemset', '_controller' => 'App\\Controller\\Jury\\ContestController::viewProblemsetAction'], ['cid'], null, null, false, false, null]],
        927 => [[['_route' => 'jury_change_contest', '_controller' => 'App\\Controller\\Jury\\JuryMiscController::changeContestAction'], ['contestId'], null, null, false, true, null]],
        953 => [[['_route' => 'jury_team_category', '_controller' => 'App\\Controller\\Jury\\TeamCategoryController::viewAction'], ['categoryId'], null, null, false, true, null]],
        971 => [[['_route' => 'jury_team_category_edit', '_controller' => 'App\\Controller\\Jury\\TeamCategoryController::editAction'], ['categoryId'], null, null, false, false, null]],
        991 => [[['_route' => 'jury_team_category_delete', '_controller' => 'App\\Controller\\Jury\\TeamCategoryController::deleteAction'], ['categoryId'], null, null, false, false, null]],
        1023 => [[['_route' => 'jury_team_category_request_remaining', '_controller' => 'App\\Controller\\Jury\\TeamCategoryController::requestRemainingRunsWholeTeamCategoryAction'], ['categoryId'], null, null, false, false, null]],
        1057 => [[['_route' => 'jury_executable', '_controller' => 'App\\Controller\\Jury\\ExecutableController::viewAction'], ['execId'], null, null, false, true, null]],
        1081 => [[['_route' => 'jury_executable_download', '_controller' => 'App\\Controller\\Jury\\ExecutableController::downloadAction'], ['execId'], null, null, false, false, null]],
        1099 => [[['_route' => 'jury_executable_download_single', '_controller' => 'App\\Controller\\Jury\\ExecutableController::downloadSingleAction'], ['execId', 'rank'], null, null, false, true, null]],
        1126 => [[['_route' => 'jury_executable_delete_single', '_controller' => 'App\\Controller\\Jury\\ExecutableController::deleteSingleAction'], ['execId', 'rankToDelete'], null, null, false, true, null]],
        1135 => [[['_route' => 'jury_executable_delete', '_controller' => 'App\\Controller\\Jury\\ExecutableController::deleteAction'], ['execId'], null, null, false, false, null]],
        1215 => [[['_route' => 'jury_tsv_export', '_controller' => 'App\\Controller\\Jury\\ImportExportController::exportTsvAction'], ['type'], null, null, false, false, null]],
        1248 => [[['_route' => 'jury_internal_error', '_controller' => 'App\\Controller\\Jury\\InternalErrorController::viewAction'], ['errorId'], ['GET' => 0], null, false, true, null]],
        1279 => [[['_route' => 'jury_internal_error_handle', '_controller' => 'App\\Controller\\Jury\\InternalErrorController::handleAction'], ['errorId', 'action'], ['POST' => 0], null, false, true, null]],
        1315 => [[['_route' => 'jury_judgehost', '_controller' => 'App\\Controller\\Jury\\JudgehostController::viewAction'], ['judgehostid'], ['GET' => 0], null, false, true, null]],
        1337 => [[['_route' => 'jury_judgehost_delete', '_controller' => 'App\\Controller\\Jury\\JudgehostController::deleteAction'], ['judgehostid'], null, null, false, false, null]],
        1352 => [[['_route' => 'jury_judgehost_disable', '_controller' => 'App\\Controller\\Jury\\JudgehostController::disableAction'], ['judgehostid'], null, null, false, false, null]],
        1368 => [[['_route' => 'jury_judgehost_enable', '_controller' => 'App\\Controller\\Jury\\JudgehostController::enableAction'], ['judgehostid'], null, null, false, false, null]],
        1390 => [[['_route' => 'jury_judgehost_enable_all', '_controller' => 'App\\Controller\\Jury\\JudgehostController::enableAllAction'], [], ['POST' => 0], null, false, false, null]],
        1411 => [[['_route' => 'jury_judgehost_disable_all', '_controller' => 'App\\Controller\\Jury\\JudgehostController::disableAllAction'], [], ['POST' => 0], null, false, false, null]],
        1428 => [[['_route' => 'jury_judgehost_autohide', '_controller' => 'App\\Controller\\Jury\\JudgehostController::autohideInactive'], [], ['POST' => 0], null, false, false, null]],
        1459 => [[['_route' => 'jury_language', '_controller' => 'App\\Controller\\Jury\\LanguageController::viewAction'], ['langId'], null, null, false, true, null]],
        1489 => [[['_route' => 'jury_language_toggle_submit', '_controller' => 'App\\Controller\\Jury\\LanguageController::toggleSubmitAction'], ['langId'], null, null, false, false, null]],
        1503 => [[['_route' => 'jury_language_toggle_judge', '_controller' => 'App\\Controller\\Jury\\LanguageController::toggleJudgeAction'], ['langId'], null, null, false, false, null]],
        1535 => [[['_route' => 'jury_language_toggle_filter_compiler_files', '_controller' => 'App\\Controller\\Jury\\LanguageController::toggleFilterCompilerFlagsAction'], ['langId'], null, null, false, false, null]],
        1549 => [[['_route' => 'jury_language_edit', '_controller' => 'App\\Controller\\Jury\\LanguageController::editAction'], ['langId'], null, null, false, false, null]],
        1564 => [[['_route' => 'jury_language_delete', '_controller' => 'App\\Controller\\Jury\\LanguageController::deleteAction'], ['langId'], null, null, false, false, null]],
        1591 => [[['_route' => 'jury_language_request_remaining', '_controller' => 'App\\Controller\\Jury\\LanguageController::requestRemainingRunsWholeLanguageAction'], ['langId'], null, null, false, false, null]],
        1632 => [[['_route' => 'jury_problem_sample_zip', '_controller' => 'App\\Controller\\Jury\\ProblemController::sampleZipAction'], ['probId'], null, null, false, false, null]],
        1653 => [[['_route' => 'jury_export_problem', '_controller' => 'App\\Controller\\Jury\\ProblemController::exportAction'], ['problemId'], null, null, false, false, null]],
        1667 => [[['_route' => 'jury_problem', '_controller' => 'App\\Controller\\Jury\\ProblemController::viewAction'], ['probId'], null, null, false, true, null]],
        1691 => [[['_route' => 'jury_problem_statement', '_controller' => 'App\\Controller\\Jury\\ProblemController::viewTextAction'], ['probId'], null, null, false, false, null]],
        1715 => [[['_route' => 'jury_problem_testcases', '_controller' => 'App\\Controller\\Jury\\ProblemController::testcasesAction'], ['probId'], null, null, false, false, null]],
        1760 => [[['_route' => 'jury_problem_testcase_move', '_controller' => 'App\\Controller\\Jury\\ProblemController::moveTestcaseAction'], ['probId', 'rank', 'direction'], null, null, false, true, null]],
        1817 => [[['_route' => 'jury_problem_testcase_fetch', '_controller' => 'App\\Controller\\Jury\\ProblemController::fetchTestcaseAction'], ['probId', 'rank', 'type'], null, null, false, true, null]],
        1836 => [[['_route' => 'jury_problem_edit', '_controller' => 'App\\Controller\\Jury\\ProblemController::editAction'], ['probId'], null, null, false, false, null]],
        1857 => [[['_route' => 'jury_problem_delete', '_controller' => 'App\\Controller\\Jury\\ProblemController::deleteAction'], ['probId'], null, null, false, false, null]],
        1886 => [[['_route' => 'jury_attachment_fetch', '_controller' => 'App\\Controller\\Jury\\ProblemController::fetchAttachmentAction'], ['attachmentId'], null, null, false, true, null]],
        1907 => [[['_route' => 'jury_attachment_delete', '_controller' => 'App\\Controller\\Jury\\ProblemController::deleteAttachmentAction'], ['attachmentId'], null, null, false, false, null]],
        1938 => [[['_route' => 'jury_testcase_delete', '_controller' => 'App\\Controller\\Jury\\ProblemController::deleteTestcaseAction'], ['testcaseId'], null, null, false, false, null]],
        1971 => [[['_route' => 'jury_problem_request_remaining', '_controller' => 'App\\Controller\\Jury\\ProblemController::requestRemainingRunsWholeProblemAction'], ['probId'], null, null, false, false, null]],
        2019 => [[['_route' => 'jury_problem_toggle', '_controller' => 'App\\Controller\\Jury\\ProblemController::toggleSubmitAction'], ['contestId', 'probId', 'type'], null, null, false, true, null]],
        2077 => [[['_route' => 'jury_queue_task_change_priority', '_controller' => 'App\\Controller\\Jury\\QueueTaskController::changePriorityAction'], ['queueTaskId', 'priority'], null, null, false, true, null]],
        2096 => [[['_route' => 'jury_queue_task_judge_tasks', '_controller' => 'App\\Controller\\Jury\\QueueTaskController::viewJudgeTasksAction'], ['queueTaskId'], null, null, false, false, null]],
        2125 => [[['_route' => 'jury_rejudging', '_controller' => 'App\\Controller\\Jury\\RejudgingController::viewAction'], ['rejudgingId'], null, null, false, true, null]],
        2154 => [[['_route' => 'jury_rejudging_finish', '_controller' => 'App\\Controller\\Jury\\RejudgingController::finishAction'], ['rejudgingId', 'action'], null, null, false, true, null]],
        2184 => [[['_route' => 'jury_submission', '_controller' => 'App\\Controller\\Jury\\SubmissionController::viewAction'], ['submitId'], null, null, false, true, null]],
        2225 => [[['_route' => 'request_full_debug', '_controller' => 'App\\Controller\\Jury\\SubmissionController::requestFullDebug'], ['jid'], null, null, false, true, null]],
        2258 => [[['_route' => 'request_output', '_controller' => 'App\\Controller\\Jury\\SubmissionController::requestOutput'], ['jid', 'jrid'], null, null, false, true, null]],
        2298 => [[['_route' => 'download_full_debug', '_controller' => 'App\\Controller\\Jury\\SubmissionController::downloadFullDebug'], ['debug_package_id'], null, null, false, true, null]],
        2334 => [[['_route' => 'jury_submission_by_judging', '_controller' => 'App\\Controller\\Jury\\SubmissionController::viewForJudgingAction'], ['jid'], null, null, false, true, null]],
        2378 => [[['_route' => 'jury_submission_by_external_judgement', '_controller' => 'App\\Controller\\Jury\\SubmissionController::viewForExternalJudgementAction'], ['externalJudgement'], null, null, false, true, null]],
        2398 => [[['_route' => 'jury_submission_by_external_id', '_controller' => 'App\\Controller\\Jury\\SubmissionController::viewForExternalIdAction'], ['externalId'], null, null, false, true, null]],
        2452 => [[['_route' => 'jury_submission_by_context_external_id', '_controller' => 'App\\Controller\\Jury\\SubmissionController::viewForContestExternalIdAction'], ['externalContestId', 'externalId'], null, null, false, true, null]],
        2509 => [[['_route' => 'jury_submission_team_output', '_controller' => 'App\\Controller\\Jury\\SubmissionController::teamOutputAction'], ['submission', 'contest', 'run'], null, null, false, false, null]],
        2524 => [[['_route' => 'jury_submission_source', '_controller' => 'App\\Controller\\Jury\\SubmissionController::sourceAction'], ['submission'], null, null, false, false, null]],
        2545 => [[['_route' => 'jury_submission_edit_source', '_controller' => 'App\\Controller\\Jury\\SubmissionController::editSourceAction'], ['submission'], null, null, false, false, null]],
        2579 => [[['_route' => 'jury_submission_request_remaining', '_controller' => 'App\\Controller\\Jury\\SubmissionController::requestRemainingRuns'], ['judgingId'], ['POST' => 0], null, false, false, null]],
        2608 => [[['_route' => 'jury_submission_update_status', '_controller' => 'App\\Controller\\Jury\\SubmissionController::updateStatusAction'], ['submitId'], ['POST' => 0], null, false, false, null]],
        2629 => [[['_route' => 'jury_judging_verify', '_controller' => 'App\\Controller\\Jury\\SubmissionController::verifyAction'], ['judgingId'], ['POST' => 0], null, false, false, null]],
        2669 => [[['_route' => 'jury_shadow_difference_verify', '_controller' => 'App\\Controller\\Jury\\SubmissionController::verifyShadowDifferenceAction'], ['extjudgementid'], ['POST' => 0], null, false, false, null]],
        2697 => [[['_route' => 'jury_submission_create_tasks', '_controller' => 'App\\Controller\\Jury\\SubmissionController::createJudgeTasks'], ['submitId'], null, null, false, false, null]],
        2721 => [[['_route' => 'jury_team', '_controller' => 'App\\Controller\\Jury\\TeamController::viewAction'], ['teamId'], null, null, false, true, null]],
        2740 => [[['_route' => 'jury_team_edit', '_controller' => 'App\\Controller\\Jury\\TeamController::editAction'], ['teamId'], null, null, false, false, null]],
        2761 => [[['_route' => 'jury_team_delete', '_controller' => 'App\\Controller\\Jury\\TeamController::deleteAction'], ['teamId'], null, null, false, false, null]],
        2785 => [[['_route' => 'jury_user', '_controller' => 'App\\Controller\\Jury\\UserController::viewAction'], ['userId'], null, null, false, true, null]],
        2804 => [[['_route' => 'jury_user_edit', '_controller' => 'App\\Controller\\Jury\\UserController::editAction'], ['userId'], null, null, false, false, null]],
        2825 => [[['_route' => 'jury_user_delete', '_controller' => 'App\\Controller\\Jury\\UserController::deleteAction'], ['userId'], null, null, false, false, null]],
        2869 => [[['_route' => 'jury_compiler_promote', '_controller' => 'App\\Controller\\Jury\\VersionController::promoteCompilerAction'], ['versionId'], null, null, false, false, null]],
        2898 => [[['_route' => 'jury_runner_promote', '_controller' => 'App\\Controller\\Jury\\VersionController::promoteRunnerAction'], ['versionId'], null, null, false, false, null]],
        2943 => [[['_route' => 'public_change_contest', '_controller' => 'App\\Controller\\PublicController::changeContestAction'], ['contestId'], null, null, false, true, null]],
        2962 => [[['_route' => 'public_team', '_controller' => 'App\\Controller\\PublicController::teamAction'], ['teamId'], null, null, false, true, null]],
        2995 => [[['_route' => 'public_problem_statement', '_controller' => 'App\\Controller\\PublicController::problemStatementAction'], ['probId'], null, null, false, false, null]],
        3026 => [[['_route' => 'public_problem_attachment', '_controller' => 'App\\Controller\\PublicController::attachmentAction'], ['probId', 'attachmentId'], null, null, false, true, null]],
        3053 => [[['_route' => 'public_problem_sample_zip', '_controller' => 'App\\Controller\\PublicController::sampleZipAction'], ['probId'], null, null, false, false, null]],
        3107 => [[['_route' => 'public_submissions', '_controller' => 'App\\Controller\\PublicController::submissionsAction'], ['teamId', 'problemId'], null, null, false, true, null]],
        3161 => [[['_route' => 'public_submissions_data_cell', '_controller' => 'App\\Controller\\PublicController::submissionsDataAction'], ['teamId', 'problemId'], null, null, false, false, null]],
        3219 => [[['_route' => 'team_clarification_by_prob', '_controller' => 'App\\Controller\\Team\\ClarificationController::viewByProblemAction'], ['probId'], null, null, false, true, null]],
        3233 => [[['_route' => 'team_clarification', '_controller' => 'App\\Controller\\Team\\ClarificationController::viewAction'], ['clarId'], null, null, false, true, null]],
        3265 => [[['_route' => 'team_change_contest', '_controller' => 'App\\Controller\\Team\\MiscController::changeContestAction'], ['contestId'], null, null, false, true, null]],
        3299 => [[['_route' => 'team_problem_statement', '_controller' => 'App\\Controller\\Team\\ProblemController::problemStatementAction'], ['probId'], null, null, false, false, null]],
        3330 => [[['_route' => 'team_problem_attachment', '_controller' => 'App\\Controller\\Team\\ProblemController::attachmentAction'], ['probId', 'attachmentId'], null, null, false, true, null]],
        3357 => [[['_route' => 'team_problem_sample_zip', '_controller' => 'App\\Controller\\Team\\ProblemController::sampleZipAction'], ['probId'], null, null, false, false, null]],
        3376 => [[['_route' => 'team_team', '_controller' => 'App\\Controller\\Team\\ScoreboardController::teamAction'], ['teamId'], null, null, false, true, null]],
        3408 => [[['_route' => 'team_submit', 'problem' => null, '_controller' => 'App\\Controller\\Team\\SubmissionController::createAction'], ['problem'], null, null, false, true, null]],
        3431 => [[['_route' => 'team_submission', '_controller' => 'App\\Controller\\Team\\SubmissionController::viewAction'], ['submitId'], null, null, false, true, null]],
        3454 => [[['_route' => 'team_submission_download', '_controller' => 'App\\Controller\\Team\\SubmissionController::downloadAction'], ['submitId'], null, null, false, false, null]],
        3519 => [[['_route' => 'v4_app_api_access_getstatus', '_controller' => 'App\\Controller\\API\\AccessController::getStatusAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        3539 => [[['_route' => 'v4_app_api_account_list', '_controller' => 'App\\Controller\\API\\AccountController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        3557 => [[['_route' => 'v4_app_api_account_single', '_controller' => 'App\\Controller\\API\\AccountController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        3567 => [[['_route' => 'v4_app_api_account_getcurrent', '_controller' => 'App\\Controller\\API\\AccountController::getCurrentAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        3586 => [[['_route' => 'v4_app_api_awards_list', '_controller' => 'App\\Controller\\API\\AwardsController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        3604 => [[['_route' => 'v4_app_api_awards_single', '_controller' => 'App\\Controller\\API\\AwardsController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        3629 => [[['_route' => 'v4_app_api_balloon_list', '_controller' => 'App\\Controller\\API\\BalloonController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        3649 => [[['_route' => 'v4_app_api_balloon_markdone', '_controller' => 'App\\Controller\\API\\BalloonController::markDoneAction', '_format' => 'json'], ['cid', 'balloonId'], ['POST' => 0], null, false, false, null]],
        3666 => [
            [['_route' => 'v4_contest_banner', '_controller' => 'App\\Controller\\API\\ContestController::bannerAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null],
            [['_route' => 'v4_delete_contest_banner', '_controller' => 'App\\Controller\\API\\ContestController::deleteBannerAction', '_format' => 'json'], ['cid'], ['DELETE' => 0], null, false, false, null],
            [['_route' => 'v4_post_contest_banner', '_controller' => 'App\\Controller\\API\\ContestController::setBannerAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null],
            [['_route' => 'v4_put_contest_banner', '_controller' => 'App\\Controller\\API\\ContestController::setBannerAction', '_format' => 'json'], ['cid'], ['PUT' => 0], null, false, false, null],
        ],
        3697 => [[['_route' => 'v4_app_api_clarification_list', '_controller' => 'App\\Controller\\API\\ClarificationController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        3718 => [
            [['_route' => 'v4_app_api_clarification_single', '_controller' => 'App\\Controller\\API\\ClarificationController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null],
            [['_route' => 'v4_app_api_clarification_add_1', '_controller' => 'App\\Controller\\API\\ClarificationController::addAction', '_format' => 'json'], ['cid', 'id'], ['PUT' => 0], null, false, true, null],
        ],
        3728 => [[['_route' => 'v4_app_api_clarification_add', '_controller' => 'App\\Controller\\API\\ClarificationController::addAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null]],
        3750 => [[['_route' => 'v4_app_api_contest_getcontestyaml', '_controller' => 'App\\Controller\\API\\ContestController::getContestYamlAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        3776 => [
            [['_route' => 'v4_delete_contest_problemset', '_controller' => 'App\\Controller\\API\\ContestController::deleteProblemsetAction', '_format' => 'json'], ['cid'], ['DELETE' => 0], null, false, false, null],
            [['_route' => 'v4_post_contest_problemset', '_controller' => 'App\\Controller\\API\\ContestController::setProblemsetAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null],
            [['_route' => 'v4_put_contest_problemset', '_controller' => 'App\\Controller\\API\\ContestController::setProblemsetAction', '_format' => 'json'], ['cid'], ['PUT' => 0], null, false, false, null],
            [['_route' => 'v4_contest_problemset', '_controller' => 'App\\Controller\\API\\ContestController::problemsetAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null],
        ],
        3799 => [[['_route' => 'v4_app_api_problem_addproblems', '_controller' => 'App\\Controller\\API\\ProblemController::addProblemsAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null]],
        3819 => [
            [['_route' => 'v4_app_api_problem_unlinkproblem', '_controller' => 'App\\Controller\\API\\ProblemController::unlinkProblemAction', '_format' => 'json'], ['cid', 'id'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'v4_app_api_problem_linkproblem', '_controller' => 'App\\Controller\\API\\ProblemController::linkProblemAction', '_format' => 'json'], ['cid', 'id'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'v4_app_api_problem_single', '_controller' => 'App\\Controller\\API\\ProblemController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null],
        ],
        3841 => [[['_route' => 'v4_app_api_problem_statement', '_controller' => 'App\\Controller\\API\\ProblemController::statementAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, false, null]],
        3869 => [[['_route' => 'v4_app_api_problem_attachment', '_controller' => 'App\\Controller\\API\\ProblemController::attachmentAction', '_format' => 'json'], ['cid', 'id', 'filename'], ['GET' => 0], null, false, true, null]],
        3881 => [
            [['_route' => 'v4_app_api_problem_list', '_controller' => 'App\\Controller\\API\\ProblemController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null],
            [['_route' => 'v4_app_api_problem_addproblem', '_controller' => 'App\\Controller\\API\\ProblemController::addProblemAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null],
        ],
        3902 => [[['_route' => 'v4_app_api_contest_getconteststate', '_controller' => 'App\\Controller\\API\\ContestController::getContestStateAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        3913 => [[['_route' => 'v4_app_api_contest_getstatus', '_controller' => 'App\\Controller\\API\\ContestController::getStatusAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        3934 => [[['_route' => 'v4_samples_data_zip', '_controller' => 'App\\Controller\\API\\ContestController::samplesDataZipAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        3952 => [[['_route' => 'v4_app_api_scoreboard_getscoreboard', '_controller' => 'App\\Controller\\API\\ScoreboardController::getScoreboardAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        3974 => [[['_route' => 'v4_app_api_submission_list_1', '_controller' => 'App\\Controller\\API\\SubmissionController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        3995 => [
            [['_route' => 'v4_app_api_submission_single_1', '_controller' => 'App\\Controller\\API\\SubmissionController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null],
            [['_route' => 'v4_app_api_submission_addsubmission_1', '_controller' => 'App\\Controller\\API\\SubmissionController::addSubmissionAction', '_format' => 'json'], ['cid', 'id'], ['PUT' => 0], null, false, true, null],
        ],
        4013 => [[['_route' => 'v4_submission_files', '_controller' => 'App\\Controller\\API\\SubmissionController::getSubmissionFilesAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, false, null]],
        4034 => [[['_route' => 'v4_app_api_submission_getsubmissionsourcecode', '_controller' => 'App\\Controller\\API\\SubmissionController::getSubmissionSourceCodeAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, false, null]],
        4045 => [[['_route' => 'v4_app_api_submission_addsubmission', '_controller' => 'App\\Controller\\API\\SubmissionController::addSubmissionAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null]],
        4067 => [[['_route' => 'v4_app_api_contest_geteventfeed', '_controller' => 'App\\Controller\\API\\ContestController::getEventFeedAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        4085 => [[['_route' => 'v4_app_api_group_list', '_controller' => 'App\\Controller\\API\\GroupController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        4106 => [
            [['_route' => 'v4_app_api_group_single', '_controller' => 'App\\Controller\\API\\GroupController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null],
            [['_route' => 'v4_app_api_group_update', '_controller' => 'App\\Controller\\API\\GroupController::updateAction', '_format' => 'json'], ['cid', 'id'], ['PUT' => 0], null, false, true, null],
        ],
        4116 => [[['_route' => 'v4_app_api_group_add', '_controller' => 'App\\Controller\\API\\GroupController::addAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null]],
        4142 => [[['_route' => 'v4_app_api_judgement_list', '_controller' => 'App\\Controller\\API\\JudgementController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        4157 => [[['_route' => 'v4_app_api_judgement_single', '_controller' => 'App\\Controller\\API\\JudgementController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        4177 => [[['_route' => 'v4_app_api_judgementtype_list', '_controller' => 'App\\Controller\\API\\JudgementTypeController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        4195 => [[['_route' => 'v4_app_api_judgementtype_single', '_controller' => 'App\\Controller\\API\\JudgementTypeController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        4218 => [[['_route' => 'v4_app_api_language_list_1', '_controller' => 'App\\Controller\\API\\LanguageController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        4236 => [[['_route' => 'v4_app_api_language_single_1', '_controller' => 'App\\Controller\\API\\LanguageController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        4262 => [[['_route' => 'v4_app_api_organization_list', '_controller' => 'App\\Controller\\API\\OrganizationController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        4283 => [[['_route' => 'v4_app_api_organization_single', '_controller' => 'App\\Controller\\API\\OrganizationController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        4300 => [
            [['_route' => 'v4_organization_logo', '_controller' => 'App\\Controller\\API\\OrganizationController::logoAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, false, null],
            [['_route' => 'v4_delete_organization_logo', '_controller' => 'App\\Controller\\API\\OrganizationController::deleteLogoAction', '_format' => 'json'], ['cid', 'id'], ['DELETE' => 0], null, false, false, null],
            [['_route' => 'v4_post_organization_logo', '_controller' => 'App\\Controller\\API\\OrganizationController::setLogoAction', '_format' => 'json'], ['cid', 'id'], ['POST' => 0], null, false, false, null],
            [['_route' => 'v4_put_organization_logo', '_controller' => 'App\\Controller\\API\\OrganizationController::setLogoAction', '_format' => 'json'], ['cid', 'id'], ['PUT' => 0], null, false, false, null],
        ],
        4311 => [[['_route' => 'v4_app_api_organization_add', '_controller' => 'App\\Controller\\API\\OrganizationController::addAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null]],
        4328 => [[['_route' => 'v4_app_api_run_list', '_controller' => 'App\\Controller\\API\\RunController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        4343 => [[['_route' => 'v4_app_api_run_single', '_controller' => 'App\\Controller\\API\\RunController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        4361 => [[['_route' => 'v4_app_api_team_list', '_controller' => 'App\\Controller\\API\\TeamController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        4382 => [[['_route' => 'v4_app_api_team_single', '_controller' => 'App\\Controller\\API\\TeamController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        4400 => [
            [['_route' => 'v4_team_photo', '_controller' => 'App\\Controller\\API\\TeamController::photoAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, false, null],
            [['_route' => 'v4_delete_team_photo', '_controller' => 'App\\Controller\\API\\TeamController::deletePhotoAction', '_format' => 'json'], ['cid', 'id'], ['DELETE' => 0], null, false, false, null],
            [['_route' => 'v4_post_team_photo', '_controller' => 'App\\Controller\\API\\TeamController::setPhotoAction', '_format' => 'json'], ['cid', 'id'], ['POST' => 0], null, false, false, null],
            [['_route' => 'v4_put_team_photo', '_controller' => 'App\\Controller\\API\\TeamController::setPhotoAction', '_format' => 'json'], ['cid', 'id'], ['PUT' => 0], null, false, false, null],
        ],
        4411 => [[['_route' => 'v4_app_api_team_add', '_controller' => 'App\\Controller\\API\\TeamController::addAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null]],
        4422 => [
            [['_route' => 'v4_app_api_contest_single', '_controller' => 'App\\Controller\\API\\ContestController::singleAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, true, null],
            [['_route' => 'v4_app_api_contest_changestarttime', '_controller' => 'App\\Controller\\API\\ContestController::changeStartTimeAction', '_format' => 'json'], ['cid'], ['PATCH' => 0], null, false, true, null],
        ],
        4462 => [[['_route' => 'v4_app_api_generalinfo_countryflag', '_controller' => 'App\\Controller\\API\\GeneralInfoController::countryFlagAction', '_format' => 'json'], ['countryCode', 'size'], ['GET' => 0], null, false, true, null]],
        4492 => [[['_route' => 'v4_app_api_executable_single', '_controller' => 'App\\Controller\\API\\ExecutableController::singleAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, true, null]],
        4526 => [[['_route' => 'v4_app_api_judgehost_updatejudgehost', '_controller' => 'App\\Controller\\API\\JudgehostController::updateJudgeHostAction', '_format' => 'json'], ['hostname'], ['PUT' => 0], null, false, true, null]],
        4565 => [[['_route' => 'v4_app_api_judgehost_updatejudging', '_controller' => 'App\\Controller\\API\\JudgehostController::updateJudgingAction', '_format' => 'json'], ['hostname', 'judgetaskid'], ['PUT' => 0], null, false, true, null]],
        4608 => [[['_route' => 'v4_app_api_judgehost_adddebuginfo', '_controller' => 'App\\Controller\\API\\JudgehostController::addDebugInfo', '_format' => 'json'], ['hostname', 'judgeTaskId'], ['POST' => 0], null, false, true, null]],
        4644 => [[['_route' => 'v4_app_api_judgehost_addjudgingrun', '_controller' => 'App\\Controller\\API\\JudgehostController::addJudgingRunAction', '_format' => 'json'], ['hostname', 'judgeTaskId'], ['POST' => 0], null, false, true, null]],
        4669 => [[['_route' => 'v4_app_api_judgehost_internalerror', '_controller' => 'App\\Controller\\API\\JudgehostController::internalErrorAction', '_format' => 'json'], [], ['POST' => 0], null, false, false, null]],
        4705 => [[['_route' => 'v4_app_api_judgehost_getfiles', '_controller' => 'App\\Controller\\API\\JudgehostController::getFilesAction', '_format' => 'json'], ['type', 'id'], ['GET' => 0], null, false, true, null]],
        4736 => [[['_route' => 'v4_app_api_judgehost_getversioncommands', '_controller' => 'App\\Controller\\API\\JudgehostController::getVersionCommands', '_format' => 'json'], ['judgetaskid'], ['GET' => 0], null, false, true, null]],
        4769 => [[['_route' => 'v4_app_api_judgehost_checkversions', '_controller' => 'App\\Controller\\API\\JudgehostController::checkVersions', '_format' => 'json'], ['judgetaskid'], ['PUT' => 0], null, false, true, null]],
        4789 => [[['_route' => 'v4_app_api_judgehost_getjudgetasks', '_controller' => 'App\\Controller\\API\\JudgehostController::getJudgeTasksAction', '_format' => 'json'], [], ['POST' => 0], null, false, false, null]],
        4810 => [[['_route' => 'v4_app_api_judgement_single_1', '_controller' => 'App\\Controller\\API\\JudgementController::singleAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, true, null]],
        4841 => [[['_route' => 'v4_app_api_language_single', '_controller' => 'App\\Controller\\API\\LanguageController::singleAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, true, null]],
        4861 => [[['_route' => 'v4_app_api_language_updateexecutableactions', '_controller' => 'App\\Controller\\API\\LanguageController::updateExecutableActions', '_format' => 'json'], ['id'], ['POST' => 0], null, false, false, null]],
        4896 => [[['_route' => 'v4_app_api_organization_single_1', '_controller' => 'App\\Controller\\API\\OrganizationController::singleAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, true, null]],
        4913 => [
            [['_route' => 'v4_no_contest_organization_logo', '_controller' => 'App\\Controller\\API\\OrganizationController::logoAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, false, null],
            [['_route' => 'v4_app_api_organization_deletelogo', '_controller' => 'App\\Controller\\API\\OrganizationController::deleteLogoAction', '_format' => 'json'], ['id'], ['DELETE' => 0], null, false, false, null],
            [['_route' => 'v4_app_api_organization_setlogo', '_controller' => 'App\\Controller\\API\\OrganizationController::setLogoAction', '_format' => 'json'], ['id'], ['POST' => 0], null, false, false, null],
            [['_route' => 'v4_app_api_organization_setlogo_1', '_controller' => 'App\\Controller\\API\\OrganizationController::setLogoAction', '_format' => 'json'], ['id'], ['PUT' => 0], null, false, false, null],
        ],
        4947 => [[['_route' => 'v4_app_api_submission_single', '_controller' => 'App\\Controller\\API\\SubmissionController::singleAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, true, null]],
        4962 => [[['_route' => 'v4_submission_files_root', '_controller' => 'App\\Controller\\API\\SubmissionController::getSubmissionFilesAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, false, null]],
        4989 => [[['_route' => 'v4_app_api_team_single_1', '_controller' => 'App\\Controller\\API\\TeamController::singleAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, true, null]],
        5007 => [
            [['_route' => 'v4_no_contest_team_photo', '_controller' => 'App\\Controller\\API\\TeamController::photoAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, false, null],
            [['_route' => 'v4_app_api_team_deletephoto', '_controller' => 'App\\Controller\\API\\TeamController::deletePhotoAction', '_format' => 'json'], ['id'], ['DELETE' => 0], null, false, false, null],
            [['_route' => 'v4_app_api_team_setphoto', '_controller' => 'App\\Controller\\API\\TeamController::setPhotoAction', '_format' => 'json'], ['id'], ['POST' => 0], null, false, false, null],
            [['_route' => 'v4_app_api_team_setphoto_1', '_controller' => 'App\\Controller\\API\\TeamController::setPhotoAction', '_format' => 'json'], ['id'], ['PUT' => 0], null, false, false, null],
        ],
        5035 => [
            [['_route' => 'v4_app_api_user_single', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::singleAction'], ['id'], ['GET' => 0], null, false, true, null],
            [['_route' => 'v4_app_api_user_update', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::updateAction'], ['id'], ['PUT' => 0], null, false, true, null],
        ],
        5085 => [[['_route' => 'current_app_api_access_getstatus', '_controller' => 'App\\Controller\\API\\AccessController::getStatusAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5105 => [[['_route' => 'current_app_api_account_list', '_controller' => 'App\\Controller\\API\\AccountController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5123 => [[['_route' => 'current_app_api_account_single', '_controller' => 'App\\Controller\\API\\AccountController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        5133 => [[['_route' => 'current_app_api_account_getcurrent', '_controller' => 'App\\Controller\\API\\AccountController::getCurrentAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5152 => [[['_route' => 'current_app_api_awards_list', '_controller' => 'App\\Controller\\API\\AwardsController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5170 => [[['_route' => 'current_app_api_awards_single', '_controller' => 'App\\Controller\\API\\AwardsController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        5195 => [[['_route' => 'current_app_api_balloon_list', '_controller' => 'App\\Controller\\API\\BalloonController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5215 => [[['_route' => 'current_app_api_balloon_markdone', '_controller' => 'App\\Controller\\API\\BalloonController::markDoneAction', '_format' => 'json'], ['cid', 'balloonId'], ['POST' => 0], null, false, false, null]],
        5232 => [
            [['_route' => 'current_contest_banner', '_controller' => 'App\\Controller\\API\\ContestController::bannerAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null],
            [['_route' => 'current_delete_contest_banner', '_controller' => 'App\\Controller\\API\\ContestController::deleteBannerAction', '_format' => 'json'], ['cid'], ['DELETE' => 0], null, false, false, null],
            [['_route' => 'current_post_contest_banner', '_controller' => 'App\\Controller\\API\\ContestController::setBannerAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null],
            [['_route' => 'current_put_contest_banner', '_controller' => 'App\\Controller\\API\\ContestController::setBannerAction', '_format' => 'json'], ['cid'], ['PUT' => 0], null, false, false, null],
        ],
        5263 => [[['_route' => 'current_app_api_clarification_list', '_controller' => 'App\\Controller\\API\\ClarificationController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5284 => [
            [['_route' => 'current_app_api_clarification_single', '_controller' => 'App\\Controller\\API\\ClarificationController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null],
            [['_route' => 'current_app_api_clarification_add_1', '_controller' => 'App\\Controller\\API\\ClarificationController::addAction', '_format' => 'json'], ['cid', 'id'], ['PUT' => 0], null, false, true, null],
        ],
        5294 => [[['_route' => 'current_app_api_clarification_add', '_controller' => 'App\\Controller\\API\\ClarificationController::addAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null]],
        5316 => [[['_route' => 'current_app_api_contest_getcontestyaml', '_controller' => 'App\\Controller\\API\\ContestController::getContestYamlAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5342 => [
            [['_route' => 'current_delete_contest_problemset', '_controller' => 'App\\Controller\\API\\ContestController::deleteProblemsetAction', '_format' => 'json'], ['cid'], ['DELETE' => 0], null, false, false, null],
            [['_route' => 'current_post_contest_problemset', '_controller' => 'App\\Controller\\API\\ContestController::setProblemsetAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null],
            [['_route' => 'current_put_contest_problemset', '_controller' => 'App\\Controller\\API\\ContestController::setProblemsetAction', '_format' => 'json'], ['cid'], ['PUT' => 0], null, false, false, null],
            [['_route' => 'current_contest_problemset', '_controller' => 'App\\Controller\\API\\ContestController::problemsetAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null],
        ],
        5365 => [[['_route' => 'current_app_api_problem_addproblems', '_controller' => 'App\\Controller\\API\\ProblemController::addProblemsAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null]],
        5385 => [
            [['_route' => 'current_app_api_problem_unlinkproblem', '_controller' => 'App\\Controller\\API\\ProblemController::unlinkProblemAction', '_format' => 'json'], ['cid', 'id'], ['DELETE' => 0], null, false, true, null],
            [['_route' => 'current_app_api_problem_linkproblem', '_controller' => 'App\\Controller\\API\\ProblemController::linkProblemAction', '_format' => 'json'], ['cid', 'id'], ['PUT' => 0], null, false, true, null],
            [['_route' => 'current_app_api_problem_single', '_controller' => 'App\\Controller\\API\\ProblemController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null],
        ],
        5407 => [[['_route' => 'current_app_api_problem_statement', '_controller' => 'App\\Controller\\API\\ProblemController::statementAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, false, null]],
        5435 => [[['_route' => 'current_app_api_problem_attachment', '_controller' => 'App\\Controller\\API\\ProblemController::attachmentAction', '_format' => 'json'], ['cid', 'id', 'filename'], ['GET' => 0], null, false, true, null]],
        5447 => [
            [['_route' => 'current_app_api_problem_list', '_controller' => 'App\\Controller\\API\\ProblemController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null],
            [['_route' => 'current_app_api_problem_addproblem', '_controller' => 'App\\Controller\\API\\ProblemController::addProblemAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null],
        ],
        5468 => [[['_route' => 'current_app_api_contest_getconteststate', '_controller' => 'App\\Controller\\API\\ContestController::getContestStateAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5479 => [[['_route' => 'current_app_api_contest_getstatus', '_controller' => 'App\\Controller\\API\\ContestController::getStatusAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5500 => [[['_route' => 'current_samples_data_zip', '_controller' => 'App\\Controller\\API\\ContestController::samplesDataZipAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5518 => [[['_route' => 'current_app_api_scoreboard_getscoreboard', '_controller' => 'App\\Controller\\API\\ScoreboardController::getScoreboardAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5540 => [[['_route' => 'current_app_api_submission_list_1', '_controller' => 'App\\Controller\\API\\SubmissionController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5561 => [
            [['_route' => 'current_app_api_submission_single_1', '_controller' => 'App\\Controller\\API\\SubmissionController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null],
            [['_route' => 'current_app_api_submission_addsubmission_1', '_controller' => 'App\\Controller\\API\\SubmissionController::addSubmissionAction', '_format' => 'json'], ['cid', 'id'], ['PUT' => 0], null, false, true, null],
        ],
        5579 => [[['_route' => 'current_submission_files', '_controller' => 'App\\Controller\\API\\SubmissionController::getSubmissionFilesAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, false, null]],
        5600 => [[['_route' => 'current_app_api_submission_getsubmissionsourcecode', '_controller' => 'App\\Controller\\API\\SubmissionController::getSubmissionSourceCodeAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, false, null]],
        5611 => [[['_route' => 'current_app_api_submission_addsubmission', '_controller' => 'App\\Controller\\API\\SubmissionController::addSubmissionAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null]],
        5633 => [[['_route' => 'current_app_api_contest_geteventfeed', '_controller' => 'App\\Controller\\API\\ContestController::getEventFeedAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5651 => [[['_route' => 'current_app_api_group_list', '_controller' => 'App\\Controller\\API\\GroupController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5672 => [
            [['_route' => 'current_app_api_group_single', '_controller' => 'App\\Controller\\API\\GroupController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null],
            [['_route' => 'current_app_api_group_update', '_controller' => 'App\\Controller\\API\\GroupController::updateAction', '_format' => 'json'], ['cid', 'id'], ['PUT' => 0], null, false, true, null],
        ],
        5682 => [[['_route' => 'current_app_api_group_add', '_controller' => 'App\\Controller\\API\\GroupController::addAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null]],
        5708 => [[['_route' => 'current_app_api_judgement_list', '_controller' => 'App\\Controller\\API\\JudgementController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5723 => [[['_route' => 'current_app_api_judgement_single', '_controller' => 'App\\Controller\\API\\JudgementController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        5743 => [[['_route' => 'current_app_api_judgementtype_list', '_controller' => 'App\\Controller\\API\\JudgementTypeController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5761 => [[['_route' => 'current_app_api_judgementtype_single', '_controller' => 'App\\Controller\\API\\JudgementTypeController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        5784 => [[['_route' => 'current_app_api_language_list_1', '_controller' => 'App\\Controller\\API\\LanguageController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5802 => [[['_route' => 'current_app_api_language_single_1', '_controller' => 'App\\Controller\\API\\LanguageController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        5828 => [[['_route' => 'current_app_api_organization_list', '_controller' => 'App\\Controller\\API\\OrganizationController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5849 => [[['_route' => 'current_app_api_organization_single', '_controller' => 'App\\Controller\\API\\OrganizationController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        5866 => [
            [['_route' => 'current_organization_logo', '_controller' => 'App\\Controller\\API\\OrganizationController::logoAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, false, null],
            [['_route' => 'current_delete_organization_logo', '_controller' => 'App\\Controller\\API\\OrganizationController::deleteLogoAction', '_format' => 'json'], ['cid', 'id'], ['DELETE' => 0], null, false, false, null],
            [['_route' => 'current_post_organization_logo', '_controller' => 'App\\Controller\\API\\OrganizationController::setLogoAction', '_format' => 'json'], ['cid', 'id'], ['POST' => 0], null, false, false, null],
            [['_route' => 'current_put_organization_logo', '_controller' => 'App\\Controller\\API\\OrganizationController::setLogoAction', '_format' => 'json'], ['cid', 'id'], ['PUT' => 0], null, false, false, null],
        ],
        5877 => [[['_route' => 'current_app_api_organization_add', '_controller' => 'App\\Controller\\API\\OrganizationController::addAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null]],
        5894 => [[['_route' => 'current_app_api_run_list', '_controller' => 'App\\Controller\\API\\RunController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5909 => [[['_route' => 'current_app_api_run_single', '_controller' => 'App\\Controller\\API\\RunController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        5927 => [[['_route' => 'current_app_api_team_list', '_controller' => 'App\\Controller\\API\\TeamController::listAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, false, null]],
        5948 => [[['_route' => 'current_app_api_team_single', '_controller' => 'App\\Controller\\API\\TeamController::singleAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, true, null]],
        5966 => [
            [['_route' => 'current_team_photo', '_controller' => 'App\\Controller\\API\\TeamController::photoAction', '_format' => 'json'], ['cid', 'id'], ['GET' => 0], null, false, false, null],
            [['_route' => 'current_delete_team_photo', '_controller' => 'App\\Controller\\API\\TeamController::deletePhotoAction', '_format' => 'json'], ['cid', 'id'], ['DELETE' => 0], null, false, false, null],
            [['_route' => 'current_post_team_photo', '_controller' => 'App\\Controller\\API\\TeamController::setPhotoAction', '_format' => 'json'], ['cid', 'id'], ['POST' => 0], null, false, false, null],
            [['_route' => 'current_put_team_photo', '_controller' => 'App\\Controller\\API\\TeamController::setPhotoAction', '_format' => 'json'], ['cid', 'id'], ['PUT' => 0], null, false, false, null],
        ],
        5977 => [[['_route' => 'current_app_api_team_add', '_controller' => 'App\\Controller\\API\\TeamController::addAction', '_format' => 'json'], ['cid'], ['POST' => 0], null, false, false, null]],
        5988 => [
            [['_route' => 'current_app_api_contest_single', '_controller' => 'App\\Controller\\API\\ContestController::singleAction', '_format' => 'json'], ['cid'], ['GET' => 0], null, false, true, null],
            [['_route' => 'current_app_api_contest_changestarttime', '_controller' => 'App\\Controller\\API\\ContestController::changeStartTimeAction', '_format' => 'json'], ['cid'], ['PATCH' => 0], null, false, true, null],
        ],
        6028 => [[['_route' => 'current_app_api_generalinfo_countryflag', '_controller' => 'App\\Controller\\API\\GeneralInfoController::countryFlagAction', '_format' => 'json'], ['countryCode', 'size'], ['GET' => 0], null, false, true, null]],
        6058 => [[['_route' => 'current_app_api_executable_single', '_controller' => 'App\\Controller\\API\\ExecutableController::singleAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, true, null]],
        6092 => [[['_route' => 'current_app_api_judgehost_updatejudgehost', '_controller' => 'App\\Controller\\API\\JudgehostController::updateJudgeHostAction', '_format' => 'json'], ['hostname'], ['PUT' => 0], null, false, true, null]],
        6131 => [[['_route' => 'current_app_api_judgehost_updatejudging', '_controller' => 'App\\Controller\\API\\JudgehostController::updateJudgingAction', '_format' => 'json'], ['hostname', 'judgetaskid'], ['PUT' => 0], null, false, true, null]],
        6174 => [[['_route' => 'current_app_api_judgehost_adddebuginfo', '_controller' => 'App\\Controller\\API\\JudgehostController::addDebugInfo', '_format' => 'json'], ['hostname', 'judgeTaskId'], ['POST' => 0], null, false, true, null]],
        6210 => [[['_route' => 'current_app_api_judgehost_addjudgingrun', '_controller' => 'App\\Controller\\API\\JudgehostController::addJudgingRunAction', '_format' => 'json'], ['hostname', 'judgeTaskId'], ['POST' => 0], null, false, true, null]],
        6235 => [[['_route' => 'current_app_api_judgehost_internalerror', '_controller' => 'App\\Controller\\API\\JudgehostController::internalErrorAction', '_format' => 'json'], [], ['POST' => 0], null, false, false, null]],
        6271 => [[['_route' => 'current_app_api_judgehost_getfiles', '_controller' => 'App\\Controller\\API\\JudgehostController::getFilesAction', '_format' => 'json'], ['type', 'id'], ['GET' => 0], null, false, true, null]],
        6302 => [[['_route' => 'current_app_api_judgehost_getversioncommands', '_controller' => 'App\\Controller\\API\\JudgehostController::getVersionCommands', '_format' => 'json'], ['judgetaskid'], ['GET' => 0], null, false, true, null]],
        6335 => [[['_route' => 'current_app_api_judgehost_checkversions', '_controller' => 'App\\Controller\\API\\JudgehostController::checkVersions', '_format' => 'json'], ['judgetaskid'], ['PUT' => 0], null, false, true, null]],
        6355 => [[['_route' => 'current_app_api_judgehost_getjudgetasks', '_controller' => 'App\\Controller\\API\\JudgehostController::getJudgeTasksAction', '_format' => 'json'], [], ['POST' => 0], null, false, false, null]],
        6376 => [[['_route' => 'current_app_api_judgement_single_1', '_controller' => 'App\\Controller\\API\\JudgementController::singleAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, true, null]],
        6407 => [[['_route' => 'current_app_api_language_single', '_controller' => 'App\\Controller\\API\\LanguageController::singleAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, true, null]],
        6427 => [[['_route' => 'current_app_api_language_updateexecutableactions', '_controller' => 'App\\Controller\\API\\LanguageController::updateExecutableActions', '_format' => 'json'], ['id'], ['POST' => 0], null, false, false, null]],
        6462 => [[['_route' => 'current_app_api_organization_single_1', '_controller' => 'App\\Controller\\API\\OrganizationController::singleAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, true, null]],
        6479 => [
            [['_route' => 'current_no_contest_organization_logo', '_controller' => 'App\\Controller\\API\\OrganizationController::logoAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, false, null],
            [['_route' => 'current_app_api_organization_deletelogo', '_controller' => 'App\\Controller\\API\\OrganizationController::deleteLogoAction', '_format' => 'json'], ['id'], ['DELETE' => 0], null, false, false, null],
            [['_route' => 'current_app_api_organization_setlogo', '_controller' => 'App\\Controller\\API\\OrganizationController::setLogoAction', '_format' => 'json'], ['id'], ['POST' => 0], null, false, false, null],
            [['_route' => 'current_app_api_organization_setlogo_1', '_controller' => 'App\\Controller\\API\\OrganizationController::setLogoAction', '_format' => 'json'], ['id'], ['PUT' => 0], null, false, false, null],
        ],
        6513 => [[['_route' => 'current_app_api_submission_single', '_controller' => 'App\\Controller\\API\\SubmissionController::singleAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, true, null]],
        6528 => [[['_route' => 'current_submission_files_root', '_controller' => 'App\\Controller\\API\\SubmissionController::getSubmissionFilesAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, false, null]],
        6555 => [[['_route' => 'current_app_api_team_single_1', '_controller' => 'App\\Controller\\API\\TeamController::singleAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, true, null]],
        6573 => [
            [['_route' => 'current_no_contest_team_photo', '_controller' => 'App\\Controller\\API\\TeamController::photoAction', '_format' => 'json'], ['id'], ['GET' => 0], null, false, false, null],
            [['_route' => 'current_app_api_team_deletephoto', '_controller' => 'App\\Controller\\API\\TeamController::deletePhotoAction', '_format' => 'json'], ['id'], ['DELETE' => 0], null, false, false, null],
            [['_route' => 'current_app_api_team_setphoto', '_controller' => 'App\\Controller\\API\\TeamController::setPhotoAction', '_format' => 'json'], ['id'], ['POST' => 0], null, false, false, null],
            [['_route' => 'current_app_api_team_setphoto_1', '_controller' => 'App\\Controller\\API\\TeamController::setPhotoAction', '_format' => 'json'], ['id'], ['PUT' => 0], null, false, false, null],
        ],
        6601 => [
            [['_route' => 'current_app_api_user_single', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::singleAction'], ['id'], ['GET' => 0], null, false, true, null],
            [['_route' => 'current_app_api_user_update', '_format' => 'json', '_controller' => 'App\\Controller\\API\\UserController::updateAction'], ['id'], ['PUT' => 0], null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];
