<?php

use App\Http\Controllers as Web;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\GameController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Middleware\CheckIfInstalled;
use App\Http\Controllers\Api\ApiUserController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\Api\ApiMatchController;
use App\Http\Controllers\Api\ApiTournamentController;
use App\Http\Controllers\Api\UserPortfolioController;
use App\Http\Controllers\UserDashboard\UserController;
use App\Http\Controllers\Api\WithdrawRequestController;
use App\Http\Controllers\UserDashboard\UserTeamController;
use App\Http\Controllers\UserDashboard\DashboardController;
use App\Http\Controllers\UserDashboard\TournamentController;
use App\Http\Controllers\UserDashboard\UserWalletController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Installation\InstallationController;
use App\Http\Controllers\UserDashboard\OrganizationController;

// Route::get('/', [AuthenticatedSessionController::class, 'create'])->name('home');
Route::middleware([CheckIfInstalled::class])->group(function () {
  Route::get('/', [WebController::class, 'index'])->name('index');
});
Route::get('term-conditions', [WebController::class, 'terms']);
Route::get('privacy-policy', [WebController::class, 'privacyPolicy']);
Route::get('about-us', [WebController::class, 'about'])->name('about');
Route::post('newsletter', [WebController::class, 'newsletter'])->name('newsletter');


Route::get('delete-account', [WebController::class, 'dataDeletion']);
Route::get('/tournament-detail/{id}', [WebController::class, 'tournamentDetail'])->name('tournament_detail');
Route::get('tournaments', [WebController::class, 'tournaments'])->name('tournaments.index');
Route::get('tournament-details/{id}', [WebController::class, 'tournament_detail'])->name('tournaments.show');
Route::get('/brackets/{id}', [WebController::class, 'brackets'])->name('bracket');

// Google OAuth Routes
Route::get('auth/google', [AuthenticatedSessionController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [AuthenticatedSessionController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::group([
  'prefix' => 'dashboard',
  'as' => 'dashboard.',
  'middleware' => ['auth','checkifInstalled']
], function () {
  Route::get('/', [DashboardController::class, 'index'])->name('index');
  Route::get('create-tournament', [TournamentController::class, 'createTournament'])->name('createTournament');
  Route::get('edit-tournament/{id}', [TournamentController::class, 'editTournament'])->name('editTournament');
  
  Route::get('my-tournaments', [TournamentController::class, 'myTournament'])->name('myTournaments');
  Route::get('upcoming-tournaments', [TournamentController::class, 'upcomingTournament'])->name('tournaments');
  Route::get('joined-tournaments', [TournamentController::class, 'joinedTournament'])->name('joinedTournament');
  Route::get('/tournament-detail/{id}', [TournamentController::class, 'tournamentDetail'])->name('tournament.detail');
  Route::get('/tournament-detail_participants/{id}', [TournamentController::class, 'tournamentDetailparticipants'])->name('tournament.detail.participants');
  Route::get('/tournament-detail-brackets/{id}', [TournamentController::class, 'tournamentBrackets'])->name('tournament.detail.brackets');
  Route::get('wallet', [UserController::class, 'wallet'])->name('wallet');
  Route::get('deposit', [UserController::class, 'deposit'])->name('deposit');
  Route::post('/add_balance', [UserController::class, 'addBalance'])->name('add_balance');
  Route::get('/stripe/success', [UserController::class, 'stripeSuccess'])->name('stripe.success');
  Route::get('/stripe/cancel', [UserController::class, 'stripeCancel'])->name('stripe.cancel');
  Route::get('deposit-list', [UserController::class, 'depositList'])->name('depositlist');
  Route::get('withdraw', [UserController::class, 'withdraw'])->name('withdraw');
  Route::get('withdraw-list', [UserController::class, 'withdraw_list'])->name('withdraw_list');

  Route::get('transfer-amount', [UserController::class, 'transferAmount'])->name('transferAmount');
  Route::get('get_users', [UserController::class, 'get_users'])->name('getusers');

  // Team Data
  Route::get('my-teams', [UserTeamController::class, 'myTeams'])->name('myteams');
  
  Route::get('edit-team/{id}', [UserTeamController::class, 'editTeam'])->name('editTeam');
  Route::post('update-team', [UserTeamController::class, 'updateTeam'])->name('updateTeam');
  Route::get('team-details/{id}', [UserTeamController::class, 'teamDetails'])->name('teamdetails');
  Route::get('get-free-users', [UserTeamController::class, 'getFreeUsers'])->name('getfreeusers');
  Route::get('setting', [UserController::class, 'setting'])->name('setting');
  Route::post('update-payment-settings', [UserController::class, 'updatePaymentSettings'])->name('updatePaymentSettings');
  Route::post('deposit-from-profile', [UserController::class, 'depositFromProfile'])->name('depositFromProfile');
  Route::post('withdraw-from-profile', [UserController::class, 'withdrawFromProfile'])->name('withdrawFromProfile');
  Route::post('change-password', [UserController::class, 'changePassword'])->name('changePassword');
  Route::get('portfolios', [UserController::class, 'portfolios'])->name('portfolios');
  Route::get('create-portfolio', [UserController::class, 'createPortfolio'])->name('createportfolio');
  Route::get('edit-portfolio/{id}', [UserController::class, 'editPortfolio'])->name('editportfolio');

  Route::get('/profile-info/{id}', [UserController::class, 'profileInfo'])->name('profileinfo');
  Route::get('create-tournament', [TournamentController::class, 'createTournament'])->name('createTournament');
  Route::get('/match-details/{match}', [TournamentController::class, 'matchDetails'])->name('matchDetails');
  Route::get('my-organizations', [OrganizationController::class, 'myOrganizations'])->name('my-organizations');
  Route::get('create-orgnization', [OrganizationController::class, 'createOrganization'])->name('createOrganization');
  Route::get('eidt-orgnization/{id}', [OrganizationController::class, 'edit'])->name('editOrganization');

  Route::get('notifications', [UserController::class, 'getAllNotification'])->name('notifications');
  
  // Channels Management
  Route::get('channels', [App\Http\Controllers\UserDashboard\ChannelController::class, 'index'])->name('channels');
  Route::post('channels/create', [App\Http\Controllers\UserDashboard\ChannelController::class, 'create'])->name('channels.create');
  Route::post('channels/{id}/update', [App\Http\Controllers\UserDashboard\ChannelController::class, 'update'])->name('channels.update');
  Route::delete('channels/{id}', [App\Http\Controllers\UserDashboard\ChannelController::class, 'delete'])->name('channels.delete');
  

  // Package routes
  Route::get('plans', [App\Http\Controllers\UserDashboard\UserController::class, 'plans'])->name('plans');
  
  // Course Management routes
  Route::get('courses', [App\Http\Controllers\UserDashboard\CourseController::class, 'index'])->name('courses.index');
  Route::get('courses/{id}', [App\Http\Controllers\UserDashboard\CourseController::class, 'show'])->name('courses.show');
  Route::delete('courses/{id}/unenroll', [App\Http\Controllers\UserDashboard\CourseController::class, 'unenroll'])->name('courses.unenroll');
});
Route::prefix('web_api')->name('webapi.')->middleware(['auth'])->group(function () {
  Route::post('create-tournament', [ApiTournamentController::class, 'create'])->name('createtournament');
  Route::post('join-tournament', [ApiTournamentController::class, 'joinTournament'])->name('join-tournament');
  Route::post('start-tournament',  [ApiMatchController::class, 'startTournament'])->name('startTournament');
  Route::post('create-withdraw', [WithdrawRequestController::class, 'create'])->name('withdraw');
  Route::post('createTeam',  [App\Http\Controllers\Api\TeamController::class, 'addTeam'])->name('addTeam');
  Route::post('deleteTeam',  [App\Http\Controllers\Api\TeamController::class, 'deleteTeam'])->name('deleteTeam');
  Route::post('choose-caption',  [App\Http\Controllers\Api\TeamController::class, 'chooseCaption'])->name('chooseCaptain');
  Route::post('delete-tournament-participent', [ApiTournamentController::class, 'deleteParticipant'])->name('deleteparticipants');
  Route::post('upgrade-to-pro', [ApiUserController::class, 'upgradeToPro'])->name('upgradToPro');

  Route::post('addTeamMember',  [App\Http\Controllers\Api\TeamController::class, 'addTeamMember'])->name('addteamMember');
  Route::post('updateTeam',  [App\Http\Controllers\Api\TeamController::class, 'updateTeam'])->name('updateTeam');
  Route::post('delete-tournament', [ApiTournamentController::class, 'deleteTournament'])->name('deleteTournament');
  Route::post('delete-team-member', [App\Http\Controllers\Api\TeamController::class, 'deleteTeamMember'])->name('deleteTeamMember');
  Route::post('team-invite-action', [App\Http\Controllers\Api\TeamController::class, 'teamInvitationAction'])->name('teamInvitationAction');

  Route::post('leave-team', [App\Http\Controllers\Api\TeamController::class, 'leaveTeam'])->name('leaveTeam');
  Route::post('transfer-amount', [ApiUserController::class, 'transferAmount'])->name('transferAmount');
  Route::post('change-password', [ApiUserController::class, 'changePassword'])->name('changepassword');
  Route::post('update-profile', [ApiUserController::class, 'updateProfile'])->name('updateprofile');
  Route::post('create-portfolio', [UserPortfolioController::class, 'createPortfolio'])->name('createportfolio');
  Route::post('delete-portfolio', [UserPortfolioController::class, 'deletePortfolio'])->name('deleteportfolio');
  Route::post('update-portfolio', [UserPortfolioController::class, 'updatePortfolio'])->name('updateportfolio');
  Route::post('send-message', [ApiTournamentController::class, 'sendMessage'])->name('sendMessage');
  Route::post('get-tournament-messages', [ApiTournamentController::class, 'fetchMessage'])->name('tournamentchat');
  Route::post('update-match-score', [ApiMatchController::class, 'updateScore'])->name('updatescore');
  Route::post('check-in-match', [ApiMatchController::class, 'checkInMatch'])->name('checkin_match');
  Route::post('add-organization', [App\Http\Controllers\Api\OrganizationController::class, 'createOrganization'])->name('addorganization');
  Route::post('updateorganization', [App\Http\Controllers\Api\OrganizationController::class, 'updateOrganization'])->name('updateorganization');
  Route::post('delete-organization', [App\Http\Controllers\Api\OrganizationController::class, 'deleteOrganization'])->name('deleteOrganization');
  
});

// News/Blog routes
Route::get('news', [NewsController::class, 'index'])->name('news.index');
Route::get('news/{slug}', [NewsController::class, 'show'])->name('news.show');

// Games routes
Route::get('games', [WebController::class, 'games'])->name('games.index');
Route::get('games/{id}', [WebController::class, 'game_detail'])->name('games.show');

// Learning routes
Route::get('learning', [App\Http\Controllers\LearningController::class, 'index'])->name('learning.index');
Route::get('learning/{id}', [App\Http\Controllers\LearningController::class, 'show'])->name('learning.show');
Route::post('learning/{id}/enroll', [App\Http\Controllers\LearningController::class, 'enroll'])->name('learning.enroll')->middleware('auth');

// Tournaments routes


// Teams routes
Route::get('teams', [WebController::class, 'teams'])->name('teams.index');
Route::get('teams/{id}', [WebController::class, 'team_detail'])->name('teams.show');

// Channels routes (public access)
Route::get('channels', [WebController::class, 'channels'])->name('channels.index');

// Organizations routes (public access)
Route::get('organizations', [WebController::class, 'organizations'])->name('organizations.index');

// Users routes (public access)
Route::get('users', [WebController::class, 'users'])->name('users.index');

// Contact routes
Route::get('contact', [WebController::class, 'contact'])->name('contact.index');
Route::post('contact', [WebController::class, 'saveContact'])->name('contact.save');

// Pages routes
Route::get('page/{slug}', [PageController::class, 'show'])->name('page.show');

// User Profile route
Route::get('player/{username}', [UserProfileController::class, 'show'])->name('user.profile');

require __DIR__ . '/auth.php';

// Installation Routes - without middleware to avoid conflicts
Route::middleware('web')->group(function () {
    Route::get('install', [InstallationController::class, 'welcome'])->name('installation.welcome');
    Route::get('install/requirements', [InstallationController::class, 'requirements'])->name('installation.requirements');
    Route::get('install/permissions', [InstallationController::class, 'permissions'])->name('installation.permissions');
    Route::get('install/environment', [InstallationController::class, 'environment'])->name('installation.environment');
    Route::post('install/environment/save', [InstallationController::class, 'environmentSave'])->name('installation.environment.save');
    Route::get('install/database', [InstallationController::class, 'database'])->name('installation.database');
    Route::post('install/database/setup', [InstallationController::class, 'databaseSetup'])->name('installation.database.setup');
    Route::get('install/import', [InstallationController::class, 'import'])->name('installation.import');
    Route::post('install/import/process', [InstallationController::class, 'importProcess'])->name('installation.import.process');
    Route::get('install/settings', [InstallationController::class, 'settings'])->name('installation.settings');
    Route::post('install/settings/save', [InstallationController::class, 'settingsSave'])->name('installation.settings.save');
    Route::get('install/complete', [InstallationController::class, 'complete'])->name('installation.complete');
    
    // Backward compatibility with original routes
    Route::get('step6', [InstallationController::class, 'step6'])->name('step6');
});
 
