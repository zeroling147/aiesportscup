<?php

use App\Http\Controllers\Api as Api;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TeamController;
use App\Http\Controllers\Api\ApiUserController;
use App\Http\Controllers\Api\ApiMatchController;
use App\Http\Controllers\Api\ApiTournamentController;
use App\Http\Controllers\Api\UserPortfolioController;


Route::post('/sign-in', [Api\Auth\AuthController::class, 'login']);
Route::post('check-username', [Api\Auth\AuthController::class,'checkUserName']);
Route::post('/submit-otp', [Api\Auth\AuthController::class, 'submitOtp']);
Route::post('/sign-up', [Api\Auth\AuthController::class, 'signUp']);
Route::post('resend-otp', [Api\Auth\AuthController::class, 'resendOtp']);
Route::get('get-games',[Api\FrontEndController::class,'getGames']);
Route::get('region-list', [Api\FrontEndController::class, 'getRegions']);
Route::get('get-banners', [Api\FrontEndController::class, 'getBanners']);
Route::get('get-blogs', [Api\FrontEndController::class, 'getBlogs']);
Route::get('get-blog/{id}', [Api\FrontEndController::class, 'getBlogDetails']);
Route::post('send-notification', [Api\FrontEndController::class, 'sendPushNotification']);
Route::post('reset-password', [Api\Auth\AuthController::class, 'reset_password']);
Route::post('reset-password-verified', [Api\Auth\AuthController::class, 'reset_password_verified']);
Route::post('change-password', [Api\Auth\AuthController::class, 'changePassword']);
Route::post('contact-us', [Api\FrontEndController::class, 'contactUs']);
Route::post('social_login', [Api\Auth\AuthController::class, 'socialLogin']);
Route::get('get-site-setting', [Api\Auth\AuthController::class, 'getSiteSettings']);


    // Route::post('/send-reset-code',[Api\Auth\AcnooForgotPasswordController::class, 'sendResetCode']);
    // Route::post('/verify-reset-code',[Api\Auth\AcnooForgotPasswordController::class, 'verifyResetCode']);
    // Route::post('/password-reset',[Api\Auth\AcnooForgotPasswordController::class, 'resetPassword']);

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('user-profile', [Api\ApiUserController::class, 'getUserData']);
    Route::post('update-profile', [Api\ApiUserController::class, 'updateProfile']);
    Route::post('sign-out', [Api\Auth\AuthController::class, 'signOut']);

    Route::post('change-user-password', [Api\ApiUserController::class, 'changePassword']);
    Route::get('get-all-organizations',[Api\OrganizationController::class,'getAllOrganizations']);
    Route::post('update-organization',[Api\OrganizationController::class,'updateOrganization']);
    Route::post('delete-organization',[Api\OrganizationController::class,'deleteOrganization']);

    Route::post('create-organization',[Api\OrganizationController::class,'createOrganization']);
    Route::get('my-organizations',[Api\OrganizationController::class,'getMyOrganizaitons']);
    Route::post('follow-organization',[Api\OrganizationController::class,'followOrganization']);
    Route::get('get-followed-organizations',[Api\OrganizationController::class,'getFollowedOrganizations']);
    Route::get('get-user-organizations',[Api\OrganizationController::class,'getUserOrganizations']);
    Route::get('get-organization-details',[Api\OrganizationController::class,'getOrganizationDetail']);
    Route::get('get-popular-organizations',[Api\OrganizationController::class,'getPopularOrganization']);
    Route::post('upgrade-to-pro', [ApiUserController::class, 'upgradeToPro']);
    Route::get('get-all-packages', [ApiUserController::class, 'getAllPackages']);
    Route::post('generate-agora-token', [Api\ChannelController::class, 'generateAgoraToken']);
    Route::post('leave-livestream', [Api\ChannelController::class, 'leaveLivestream']);
   



    Route::post('end-livestream', [Api\ChannelController::class, 'endLiveStream']);
    Route::get('livestream-list', [Api\ChannelController::class, 'LivestreamList']);
    Route::get('get-user-by-id', [ApiUserController::class, 'getUserById']);

    Route::post('add-team',[Api\TeamController::class,'addTeam']);
    Route::post('update-team',[Api\TeamController::class,'updateTeam']);
    Route::post('follow-user',[ApiUserController::class,'followUser']);
    Route::get('user-following-list',[ApiUserController::class,'getfollowing']);
    Route::get('user-follower-list',[ApiUserController::class,'getfollowers']);

    Route::post('add-team-member',[Api\TeamController::class,'addTeamMember']);
    Route::get('get-my-teams',[Api\TeamController::class,'myTeams']);
    Route::get('get-team-member', [Api\TeamController::class, 'getTeamMemberList']);
    Route::post('delete-team-member', [Api\TeamController::class, 'deleteTeamMember']);
    Route::get('get-team-details',[Api\TeamController::class,'teamDetails']);
    Route::get('get-tournament-teams',[Api\TeamController::class,'getTournamentTeam']);
    Route::post('team-invitation-action', [TeamController::class, 'teamInvitationAction']);
    Route::post('delete-tournament-participent', [ApiTournamentController::class, 'deleteParticipant']);


    Route::post('send-message',[ApiTournamentController::class,'sendMessage']);
    Route::get('tournament-history',[ApiTournamentController::class,'tournamentHistory']);

    Route::get('get-tournament-messages',[ApiTournamentController::class,'fetchMessage']);

    Route::post('start-tournament', [ApiMatchController::class, 'startTournament']);
    Route::post('update-match-score', [ApiMatchController::class, 'updateScore']);
    Route::post('match-detail', [ApiMatchController::class, 'matchdetails']);
    Route::post('check-in-match', [ApiMatchController::class, 'checkInMatch']);

    Route::get('match-detail', [ApiMatchController::class, 'matchdetails']);
    Route::post('deposit-amount', [ApiUserController::class, 'depositAmount']);

    // Notification
    Route::get('get-notifications', [Api\ApiUserController::class, 'getNotifications']);
    Route::get('get-old-notifications', [Api\ApiUserController::class, 'getOldNotifications']);
    Route::post('mark-all-as-read', [Api\ApiUserController::class, 'markAsRead']);
    Route::post('delete-all-notifications', [Api\ApiUserController::class, 'deleteAllNotification']);

    // Tournament
    Route::post('add-tournament',[Api\ApiTournamentController::class,'create']);
    Route::post('join-tournament',[Api\ApiTournamentController::class,'joinTournament']);
    Route::get('get-tournaments',[Api\ApiTournamentController::class,'getTournaments']);
    Route::get('my-tournaments',[Api\ApiTournamentController::class,'myTournaments']);
    Route::get('tournament-details',[Api\ApiTournamentController::class,'tournamentDetails']);
    Route::get('get-tournament-by-org',[Api\ApiTournamentController::class,'getTournamentByOrg']);
    Route::get('get-team-by-game', [Api\TeamController::class, 'getTeamByGameId']);
    
    Route::get('tournament-participants', [ApiTournamentController::class, 'tournamentParticipants']);
    Route::get('get-game-tournaments', [ApiTournamentController::class, 'getGamesTournamentList']);
    // channel
    Route::post('create-channel',[Api\ChannelController::class,'create']);
    Route::post('update-channel',[Api\ChannelController::class,'updateChannel']);
    Route::post('delete-channel',[Api\ChannelController::class,'deleteChannel']);
    
    Route::get('get-channels',[Api\ChannelController::class,'getChannel']);
    Route::get('channel-detail',[Api\ChannelController::class,'channelDetail']);
    Route::post('subscribe-channel',[Api\ChannelController::class,'subscribeChannel']);
    Route::get('get-channels-by-org',[Api\ChannelController::class,'getChannelByOrg']);
    Route::get('get-subscribed-channels',[Api\ChannelController::class,'getSubscribedChannels']);
    Route::get('get-channel-media',[Api\ChannelController::class,'getChannelMedia']);
    Route::post('upload-channel-media',[Api\ChannelController::class,'uploadChannelMedia']);
    Route::post('delete-channel-media',[Api\ChannelController::class,'deleteChannelMedia']);
    // withdraw
    Route::post('withdraw-request', [Api\WithdrawRequestController::class, 'create']);
    Route::get('withdraw-history', [Api\WithdrawRequestController::class, 'withdrawHistory']);
    Route::get('transaction-history', [Api\WithdrawRequestController::class, 'transactionHistory']);
    Route::get('search', [Api\ApiUserController::class, 'globalsearch']);
    Route::get('get-user-wallet', [Api\ApiUserController::class, 'getUserWallet']);
    Route::post('transfer-amount', [Api\ApiUserController::class,'transferAmount']);
    Route::get('deposit/history', [Api\ApiUserController::class,'getDepositHistory']);

    Route::post('create-livestream', [Api\LiveStreamController::class, 'create']);
    Route::post('join-livestream', [Api\LiveStreamController::class, 'joinLiveStream']);
    Route::get('get-livestream-viewer-count', [Api\LiveStreamController::class, 'liveStreamViewCount']);

    Route::post('end-livestream', [Api\LiveStreamController::class, 'endLiveStream']);
    Route::get('get-livestream-members', [Api\LiveStreamController::class, 'liveStreamMembers']);
    Route::get('get-comments',[Api\LiveStreamController::class,'getCmment']);
    Route::post('add-comment',[Api\LiveStreamController::class,'addComment']);

    Route::get('get-portfolio-by-userid',[UserPortfolioController::class,'getPortFolioByUserId']);
    Route::get('get-user-portfolio',[UserPortfolioController::class,'usersPortfolio']);
    Route::get('get-my-portfolio',[UserPortfolioController::class,'myPortfolio']);
    Route::post('create-portfolio',[UserPortfolioController::class,'createPortfolio']);
    Route::post('delete-portfolio',[UserPortfolioController::class,'deletePortfolio']);
    Route::post('update-portfolio',[UserPortfolioController::class,'updatePortfolio']);
});
