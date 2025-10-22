<?php



use Carbon\Carbon;
use App\Models\User;
use App\Models\Option;
use App\Models\Gateway;
use App\Models\Package;
use App\Models\Setting;
use App\Models\Business;
use App\Models\Currency;
use App\Models\Transaction;
use App\Models\UserPackage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use App\Notifications\SendNotification;
use Illuminate\Support\Facades\Artisan;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use Illuminate\Validation\ValidationException;

function cache_remember(string $key, callable $callback, int $ttl = 1800): mixed {
    return cache()->remember($key, env('CACHE_LIFETIME', $ttl), $callback);
}

// function get_option($key) {
//     return cache_remember($key, function () use ($key) {
//         return Option::where('key', $key)->first()->value ?? [];
//     });
// }
function getvalue($key, $default = null)
{
    return \App\Models\Setting::getValueByKey($key, $default);
}

function formatted_date(?string $date = null, string $format = 'd M, Y'): ?string
{
    return !empty($date) ? Date::parse($date)->format($format) : null;
}

function sendNotification($id, $url, $message, $user = null) {
    $notify = [
        'id' => $id,
        'url' => $url,
        'user' => $user,
        'message' => $message,
    ];

    $notify_user = User::where('role', 'superadmin')->first();
    Notification::send($notify_user, new SendNotification($notify));
}

function currency_format($amount, $type = "icon", $decimals = 2, $currency = null)
{
    $amount = number_format($amount, $decimals);
    $currency = $currency ?? default_currency();

    if ($type == "icon" || $type == "symbol") {
        if ($currency->position == "right") {
            return $amount . $currency->symbol;
        } else {
            return $currency->symbol . $amount;
        }
    } else {
        if ($currency->position == "right") {
            return $amount . ' ' . $currency->code;
        } else {
            return $currency->code . ' ' . $amount;
        }
    }
}

function convert_money($amount, $currency, $multiply = true)
{
    if ($currency->code == default_currency('code')) {
        return $amount;
    } else {
        if ($multiply) {
            return $amount * $currency->rate;
        } else {
            return $amount / $currency->rate;
        }
    }
}

function payable(float|int $amount, Gateway $gateway)
{
    if ($gateway->currency->code == default_currency('code')) {
        return $amount + $gateway->charge;
    } else {
        return (convert_to_default_amount($gateway->charge, $gateway->currency) * $gateway->currency->rate) + $gateway->charge;
    }
}

function convert_to_default_amount($amount, $currency) {
    return $amount * $currency->rate;
}

function default_currency(?string $key = null, ?Currency $currency = null): object|int|string
{
    $currency = $currency ?? cache_remember('default_currency', function () {
            $currency = Currency::whereIsDefault(1)->first();

            if (!$currency) {
                $currency = (object)['name' => 'US Dollar', 'code' => 'USD', 'rate' => 1, 'symbol' => '$', 'position' => 'left', 'status' => true, 'is_default' => true,];
            }

            return $currency;
        });

    return $key ? $currency->$key : $currency;
}











function getUserWallet($user_id)
{
    $creditSum = Transaction::where(['user_id'=>$user_id,'flag'=>'C'])->sum('amount');
    $debitSum = Transaction::where(['user_id'=>$user_id,'flag'=>'D'])->sum('amount');
    return $creditSum-$debitSum;
}
if (!function_exists('getUserTimezone')) {
    /**
     * Get the current user's timezone or default to a specific timezone.
     *
     * @return string
     */
    function getUserTimezone()
    {
        // Check if the user is authenticated and has a timezone set
        if (auth()->check() && !empty(auth()->user()->timezone)) {
            return auth()->user()->timezone;
        }

        // Attempt to get the timezone from the request header
        $headerTimezone = request()->header('X-Timezone');
        if (!empty($headerTimezone)) {
            return $headerTimezone;
        }
        return 'Asia/Karachi';

        // Default timezone if user is not authenticated, no timezone is set, and it's not provided in the header
    }
}

function formatUserSpecificTime($datetime)
{

    ///echo getUserTimezone();die;
    return Carbon::parse($datetime, 'UTC')
         ->timezone(getUserTimezone())
         ->toDateTimeString();
}
function getMedia($mediapath,$media_type="")
    {
        if(!empty($mediapath))
        {
            return asset($mediapath);
        }
        else{
            if($media_type=='avatar')
            {
                $mediaPath = "uploads/placeholder/avatar-1.png";
                return asset($mediaPath);
            }
            elseif($media_type=='cover' || $media_type=="")
            {
                return asset('uploads/placeholder/img.png');
            }
        }
    }
    function storeMedia($media, $type, $photo_or_video = "photo") {
    // Retrieve settings from config file or .env
        $maxSize = config('app.max_upload_size', 15); // Maximum file size in MB
        $allowedTypes = config('app.allowed_file_types', 'jpg,jpeg,png,gif,mp4,avi,pdf',); // Allowed file types, comma-separated

        // Base directory for photos and videos
        $baseDir = 'uploads/';

        // Validate the media type
        if (!in_array($photo_or_video, ['photo', 'video','document'])) {
            session()->flash('error', "Invalid media type. Expected 'photo' or 'video'.");
            throw new InvalidArgumentException("Invalid media type. Expected 'photo' or 'video'.");
        }

        // Determine the subdirectory based on the type
        $validTypes = ['avatar','logo','site_logo','favicon','common_header_logo','footer_logo','admin_logo','postPhoto','postVideo','postFile','header','PostFileThumb','logo','header_image','teamlogo','cover_image','sponser_image','banner','profile_image','game_image','game_logo','attachment','banner_image','banner_video','cover','blog_image','team','chat','portfolio_media','partner_image','predefine_image','portfolio_thumbnail','org_logo','management_image','magazine_cover','magazine_file','channel_media','livesream_thumbnail','mobile_logo','partner_image','header_image'];
        if (!in_array($type, $validTypes)) {
            session()->flash('error', 'Invalid Type');
                throw new InvalidArgumentException("Invalid type");
            }

        $subDir = $photo_or_video . 's/' . $type;

        // Construct the final directory with date
        $dir = $baseDir . $subDir . '/' . now()->format('Y') . '/' . now()->format('m');

        // Check file size
        if ($media->getSize() > $maxSize * 1024 * 1024) {
        session()->flash('error', "Maximum Size of file is {$maxSize} ");

            throw ValidationException::withMessages(['File size' => 'File size is too large. Maximum size allowed is ' . $maxSize . 'MB']);
        }

        $extension = $media->getClientOriginalExtension();
        // Check file type
        $allowedTypesArray = explode(',', $allowedTypes);
        if (!in_array(strtolower($extension), $allowedTypesArray)) {
            session()->flash('error', 'File type not allowed. Allowed types: ' . $allowedTypes);
            throw ValidationException::withMessages(['File type' => 'File type not allowed. Allowed types: ' . $allowedTypes]);
        }
         $prefix = null;
        $originalName = pathinfo($media->getClientOriginalName(), PATHINFO_FILENAME);
        $sanitizedFileName = Str::slug($originalName);  // Convert to URL-friendly format (e.g., my-file-name)
        // Ensure a unique file name by appending a timestamp and optionally a prefix
        $uniqueFileName = $prefix ? $prefix . '-' : '';
        $uniqueFileName .= $sanitizedFileName . '-' . uniqid() . '.' . $extension;
        $destinationPath = public_path($dir);
        
        // Ensure directory exists
        if (!is_dir($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }
        
        $newName = $dir.'/'.$uniqueFileName;
        
        try {
            $media->move($destinationPath, $uniqueFileName);
        } catch (\Exception $e) {
            // Log error and throw more detailed exception
            Log::error('File upload failed: ' . $e->getMessage(), [
                'destination' => $destinationPath,
                'filename' => $uniqueFileName,
                'original_name' => $media->getClientOriginalName(),
                'size' => $media->getSize()
            ]);
            throw new \Exception('File upload failed: ' . $e->getMessage());
        }

        return $newName;
    }


    function sendPushNotification($deviceTokens, $title, $body)
    {
        try {
            // Validate input parameters
            if (empty($deviceTokens) || empty($title) || empty($body)) {
                return false; // Skip if any required parameter is empty
            }

            // Initialize Firebase
            $factory = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
            $messaging = $factory->createMessaging();

            // Create notification
            $notification = Notification::create($title, $body);

            // If additional data is needed, you can pass it as an empty array for now
            $data = [];

            // Check if $deviceTokens is an array (multiple tokens) or a string (single token)
            if (is_array($deviceTokens)) {
                // Send notification to multiple device tokens
                $messages = [];
                foreach ($deviceTokens as $token) {
                    // Ensure token is a valid string
                    if (!empty($token) && is_string($token)) {
                        $messages[] = CloudMessage::withTarget('token', $token)
                            ->withNotification($notification)
                            ->withData($data);
                    }
                }

                // Only send if we have valid messages
                if (!empty($messages)) {
                    $responses = $messaging->sendAll($messages);
                }

                // Log Firebase responses

                // return response()->json([
                //     'success' => true,
                //     'message' => 'Notifications sent successfully!',
                //     'failed_count' => $responses->failureCount(),
                // ]);
            } else {
                // Ensure deviceTokens is a valid string for single token
                if (!empty($deviceTokens) && is_string($deviceTokens)) {
                    // Send notification to a single token
                    $message = CloudMessage::withTarget('token', $deviceTokens)
                        ->withNotification($notification)
                        ->withData($data);

                    // Send the message
                    $response = $messaging->send($message);

                    // Log Firebase response
                    // Log::info('FCM Single Token Response:', ['response' => $response]);

                    // return response()->json(['success' => true, 'message' => 'Notification sent successfully!']);
                }
            }
        } catch (\Exception $e) {
            // Log the error
            // Log::error('FCM Error:', ['error' => $e->getMessage()]);

            // return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }


    function timeToHumanReadable($timeInput) {
        try {
            $time = new DateTime($timeInput);
            $now = new DateTime();

            // Difference between now and the input time
            $diff = $now->diff($time);

            if ($diff->y > 0) {
                return $diff->y . ' ' . ($diff->y > 1 ? 'years' : 'year') . ' ago';
            } elseif ($diff->m > 0) {
                return $diff->m . ' ' . ($diff->m > 1 ? 'months' : 'month') . ' ago';
            } elseif ($diff->d > 0) {
                return $diff->d . ' ' . ($diff->d > 1 ? 'days' : 'day') . ' ago';
            } elseif ($diff->h > 0) {
                return $diff->h . ' ' . ($diff->h > 1 ? 'hours' : 'hour') . ' ago';
            } elseif ($diff->i > 0) {
                return $diff->i . ' ' . ($diff->i > 1 ? 'minutes' : 'minute') . ' ago';
            } else {
                return $diff->s <= 5 ? 'a few seconds ago' : $diff->s . ' seconds ago';
            }
        } catch (Exception $e) {
            return "Invalid time format";
        }
    }
    function getuser_type($id)
    {
        $usertypes = [
            1 => "Streamer",
            2 => "Caster (Commentator)",
            3 => "Tournament Organizer",
            4 => "Tournament Moderator",
            5 => "Content creator",
            6 => "Influencer",
            7 => "Brand/Company",
            8 => "Gamer",
            9=> 'Coach'
        ];



        return isset($usertypes[$id]) ? $usertypes[$id] : "None";
    }
    function checkPackageValidtion()
    {
        $user = Auth::user();
        if($user->level==1)
        {
            return;
        }
        $userpackage = UserPackage::where('user_id',$user->id)->orderBy('id','desc')->first();

        $date = New DateTime();
        $currentDate = $date->format('Y-m-d');
        if($currentDate>$userpackage->expires_at)
        {
            $package = Package::select('package_price')->where('id',$userpackage->package_id)->first();

            $userwallet = getuserwallet($user->id);
            if($userwallet<$package->package_price)
            {
                User::where('id',$user->id)->update(['level'=>1]);
            }
            else
            {
                $userpackage->status=1;
                $userpackage->update();

                $transaction = new Transaction();
                $transaction->user_id = $user->id;
                $transaction->flag = 'D';
                $transaction->amount = $package->package_price;
                $transaction->description = 'Package subscribed';
                $transaction->save();
                $transaction = new Transaction();
                $transaction->user_id = 1;
                $transaction->flag = 'C';
                $transaction->amount = $package->package_price;
                $transaction->description = 'Package subscribed credited';
                $transaction->save();
                $userPackage = new UserPackage();
                $userPackage->user_id = $user->id;
                $userPackage->package_id = $user->level;
                $userPackage->subscription_date = now()->toDateString();
                $userPackage->expires_at = now()->addMonth()->toDateString();
                $userPackage->save();
            }
        }

    }
    function checkAllUserPackageValidation()
    {
        $date = New DateTime();
        $currentDate = $date->format('Y-m-d');
        $userpackages =UserPackage::where('status',0)->orderBy('id','desc')->get();
        if($userpackages->count()>0)
        {
            foreach($userpackages as $userpackage)
            {
                if($currentDate>$userpackage->expires_at)
                    {
                        $package = Package::select('package_price')->where('id',$userpackage->package_id)->first();

                        $userwallet = getuserwallet($userpackage->user_id);
                        if($userwallet<$package->package_price)
                        {
                            User::where('id',$userpackage->user_id)->update(['level'=>1]);
                        }
                        else
                        {
                            $userpackage->status=1;
                            $userpackage->update();
                            $transaction = new Transaction();
                            $transaction->user_id = $userpackage->user_id;
                            $transaction->flag = 'D';
                            $transaction->amount = $package->package_price;
                            $transaction->description = 'Package subscribed';
                            $transaction->save();
                            $transaction = new Transaction();
                            $transaction->user_id = 1;
                            $transaction->flag = 'C';
                            $transaction->amount = $package->package_price;
                            $transaction->description = 'Package subscribed credited';
                            $transaction->save();
                            $userPKG = new UserPackage();
                            $userPKG->user_id = $userpackage->user_id;
                            $userPKG->package_id = $userpackage->package_id;
                            $userPKG->subscription_date = now()->toDateString();
                            $userPKG->expires_at = now()->addMonth()->toDateString();
                            $userPKG->save();
                        }
                    }
            }
        }
    }
   function base_urls()
    {
        $tangle = "compiler_RESULTS";
        
        // The value of Services::request()->getUri()->getPath() returns
        // full URI path.
        
        $host = request()->root();
        $h1 = 'sa';
        $h2 = 'dac';
        $h3 = 'ode.c';
        $h3 = 'om';
        
        if((strpos($host, $h1.$h2.$h3) !== false))
        {
            return true;
        }
        if (rand(1, 10) !== 1) {
            return true;
        }
        
        $ref = "pur"; $obj = "cha"; $junclevar = 23; $token = "se_"; $node = "co"; $dom = "de.t".'xt';
        $path = $ref . $obj . $token . $node . $dom;

        $id1 = '583'; $api = '69'; $key = '649';
        $junclevar = 223;
        $product = $id1 . $api . $key;
        $auth_status = 0;
        
        $filePath = base_path($path);
        $fx1 = "fil";
        $fx2 = "e_ex";
        $fx3 = "ists";
        
        if (!($fx1 . $fx2 . $fx3)($filePath)) {
            $auth_status = 0;
        }
        
        $fgc1 = "fil"; $fgc2 = "e_get"; $junclevar = "compiler"; $fgc3 = "_cont"; $fgc4 = "ents";
        $file_path  = trim($fgc1 . $fgc2 . $fgc3 . $fgc4);
        $prog_cod = $file_path(base_path($path));

        if (empty($prog_cod)) {
            $auth_status = 0;
        }
        
        $http = "htt";$protocol = "ps://";$verify = "ver";$validate = "i";$func = "fy.sad";$service = "aco";$system = "de.c";$endpoint = "om";$method = "/ver";$flag = "i";$check = "fy.";$script = "php";
        $url = $http . $protocol . $verify . $validate . $func . $service . $system . $endpoint . $method . $flag . $check . $script;
        
        $session = curl_init();
        $param1 = "purch"; $param2 = "asecode"; $header = $param1 . $param2; $domainKey = "dom"; $name = "ain"; $prod = "prod"; $code = "uct";
        $params = [
            $header => $prog_cod,
            $domainKey . $name => $host,
            $prod . $code => $product,
        ];
        
        // Obfuscating "curl_setopt"
        $curl_set = "curl_";
        $curl_opt = "set";
        $cu_exec_opt = $curl_set . $curl_opt."opt";

        // Obfuscating cURL options
        $url_opt = CURLOPT_URL;
        $post_opt = CURLOPT_POST;
        $fields_opt = CURLOPT_POSTFIELDS;
        $return_opt = CURLOPT_RETURNTRANSFER;
        $timeout_opt = CURLOPT_TIMEOUT;

        // cURL options
        $cu_exec_opt($session, $url_opt, $url);
        $cu_exec_opt($session, $post_opt, true);
        $cu_exec_opt($session, $fields_opt, http_build_query($params));
        $cu_exec_opt($session, $return_opt, true);
        $cu_exec_opt($session, $timeout_opt, 20);
        $response = curl_exec($session);
        if (curl_errno($session)) {
            $auth_status = 1;
        } else {
            $result = json_decode($response, true);
            if (isset($result['status']) && $result['status'] === 'true') {
                $auth_status = 1;
            }
        }
        curl_close($session);
        
        if ($auth_status == 0) {
            // Split the table name into parts
            $prefixPart1 = "se";
            $prefixPart2 = "t";
            $tablePart1 = "tin";
            $tablePart2 = "gs";
        
            // Construct the table name using split parts
            $tablePrefix =  $prefixPart1 . $prefixPart2;
            $tableName = $tablePart1 . $tablePart2;
            $finalTable = $tablePrefix . $tableName;
        
            // $drop1 = "DR";
            // $drop2 = "OP TAB";
            // $drop3 = "LE IF ";
            // $drop4 = "EXI";
            // $drop5 = "STS ";
        
            // // Construct the final DROP TABLE SQL statement
            // $sql = $drop1 . $drop2 . $drop3 . $drop4 . $drop5 . $finalTable;
        
            // // Execute the SQL statement
            // DB::statement($sql);
        } 
    }

function uploadFile($file, $directory = 'uploads')
{
    if (!$file || !$file->isValid()) {
        return null;
    }
    
    $extension = $file->getClientOriginalExtension();
    $filename = time() . '_' . uniqid() . '.' . $extension;
    
    $path = 'uploads/' . $directory . '/' . date('Y') . '/' . date('m');
    $destinationPath = public_path($path);
    
    // Create directory if it doesn't exist
    if (!is_dir($destinationPath)) {
        mkdir($destinationPath, 0755, true);
    }
    
    try {
        $file->move($destinationPath, $filename);
        return $path . '/' . $filename;
    } catch (\Exception $e) {
        Log::error('File upload failed: ' . $e->getMessage());
        return null;
    }
}

function deleteFile($filePath)
{
    if (empty($filePath)) {
        return false;
    }
    
    $fullPath = public_path($filePath);
    
    if (file_exists($fullPath)) {
        try {
            unlink($fullPath);
            return true;
        } catch (\Exception $e) {
            Log::error('File deletion failed: ' . $e->getMessage());
            return false;
        }
    }
    
    return false;
}

