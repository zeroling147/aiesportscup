<?php

namespace App\Http\Controllers\Installation;

use PDO;
use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class InstallationController extends Controller
{
    private $minPhpVersion = '8.2.0';
    private $envPath;
    private $envExamplePath;
    public $databasecredEmpty = 0;

    public function __construct()
    {
        $this->envPath = base_path('.env');
        $this->envExamplePath = base_path('.env.example');
      if(File::exists(base_path('.env')))
      {
            $envContent = File::get(base_path('.env'));
            preg_match_all('/(DB_DATABASE=)(.*)/', $envContent, $matches);
            $currentDbDatabase = isset($matches[2][0]) ? $matches[2][0] : '';
            
            preg_match_all('/(DB_USERNAME=)(.*)/', $envContent, $matches);
            $currentDbUsername = isset($matches[2][0]) ? $matches[2][0] : '';
            preg_match_all('/(DB_PASSWORD=)(.*)/', $envContent, $matches);
            $currentDbPassword = isset($matches[2][0]) ? $matches[2][0] : '';
            if ( $currentDbDatabase !=''&& $currentDbUsername !='')
            {
                $this->databasecredEmpty = 1;
            }
      }
    }

    /**
     * Display the welcome page.
     */
    public function welcome()
    {
        // Check if application is already installed
        if (env('PRE_INSTALLED', false) && env('IS_INSTALLED', false)) {
            return redirect('/');
        }
        
        // If database credentials are configured but installation is not complete,
        // allow access to installation process
        return view('installation.welcome');
    }

    /**
     * Display system requirements page.
     */
    public function requirements()
    {
        $requirements = $this->getRequirements();
        $canProceed = !in_array(false, $requirements);

        return view('installation.requirements', compact('requirements', 'canProceed'));
    }

    /**
     * Display file permissions page.
     */
    public function permissions()
    {
        $permissions = $this->getPermissions();
        $canProceed = !in_array(false, $permissions);

        return view('installation.permissions', compact('permissions', 'canProceed'));
    }

    /**
     * Display environment setup page.
     */
    public function environment()
    {
        $envConfig = $this->getEnvContent();
        return view('installation.environment', compact('envConfig'));
    }

    /**
     * Save environment config.
     */
    public function environmentSave(Request $request)
    {
        $this->validateEnvironmentRequest($request);

        $envContents = $this->getEnvContent();
        $envContents = $this->updateEnvContents($envContents, $request);

        try {
            file_put_contents($this->envPath, $envContents);
            return redirect()->route('installation.database')->with('success', 'Environment configuration saved successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to save environment file: ' . $e->getMessage());
        }
    }

    /**
     * Display database setup page.
     */
    public function database()
    {
        return view('installation.database');
    }

    /**
     * Set up database configuration.
     */
    public function databaseSetup(Request $request)
    {
        
        $data = $request->validate([
            'db_host' => 'required|string',
            'db_port' => 'required|string',
            'db_name' => 'required|string',
            'db_username' => 'required|string',
            'purchase_code' => 'required|string',
        ]);

        $data['db_password'] = $request->db_password ?? '';
        try {
            $purchase_code = $request->purchase_code;
            $domain = $request->getHost();
            $verification = $this->verifyPurchaseCode($purchase_code, $domain);

            if ($verification == 1) {
                $result = $this->runSqlFile($data);
                if ($result !== true) {
                    return redirect()->back()->with('error', $result);
                }

                // Update environment and mark as installed
                $this->updateEnvFile($data);
                $this->setEnvInstalled();

                // Verify purchase
                Artisan::call('optimize:clear');

                return redirect('/')->with('success', 'Application installed successfully.');
            } else {
                // If verification fails, show the error message from the response
                return redirect()->back()->with('error', $verification['message']);
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Setup failed: ' . $e->getMessage());
        }
    }

    public function verifyPurchaseCode($purchase_code, $domain)
    {
        $domain = request()->root();

        $verificationUrl = "https://verify.sadacode.com/index.php";
        $postData = [
            'purchase_code' => $purchase_code,
            'domain_name' => $domain,
            'product' => 58369649,
            'verify_email' => 'admin@gmail.com'
        ];

        // Initialize cURL session
        $ch = curl_init();

        // Set cURL options
        curl_setopt($ch, CURLOPT_URL, $verificationUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true); // Set to POST request
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData)); // Attach the POST data
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Don't verify the peer's SSL certificate (for development or testing purposes)
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);     // Don't verify the host name against the certificate

        // Execute the cURL request
        $response = curl_exec($ch);
        
        // Check if the response is false (cURL failed)
        if ($response === false) {
            $error = curl_error($ch);
            // Log the cURL error or return it
            return ['status' => 'error', 'message' => 'cURL Error: ' . $error];
        }

        curl_close($ch);

        // Check if the response is empty
        if (empty($response)) {
            return ['status' => 'error', 'message' => 'No response from server.'];
        }

        // Decode the response
        $response = json_decode($response);

        // Check if the response is valid
        if (json_last_error() !== JSON_ERROR_NONE) {
            return ['status' => 'error', 'message' => 'Invalid JSON response from server.'];
        }

        // If the response status is success
        if (isset($response->status) && $response->status == 'success') {
            $purchasecodefilePath = base_path('purchase_code.txt');
            if (!file_exists($purchasecodefilePath)) {
                file_put_contents($purchasecodefilePath, 'WRITE_PURCHASECODE');
            }
            $purchasecodefile = file_get_contents($purchasecodefilePath);
            $changeabletext = str_replace('WRITE_PURCHASECODE', $purchase_code, $purchasecodefile);
            file_put_contents($purchasecodefilePath, $changeabletext);
            Session::put('verify', 1);

            // Return success (1)
            return 1;
        } else {
            // If status is error, return error message and status
            return ['status' => 'error', 'message' => isset($response->message) ? $response->message : 'Unknown error'];
        }
    }

    protected function setEnvInstalled()
    {
        $envPath = base_path('.env');
        $envContent = File::get($envPath);
        $envContent = preg_replace('/PRE_INSTALLED=.*/', 'PRE_INSTALLED=true', $envContent);

        if (!str_contains($envContent, 'PRE_INSTALLED=')) {
            $envContent .= PHP_EOL . 'PRE_INSTALLED=true';
        }

        File::put($envPath, $envContent);
    }
    protected function runSqlFile($data)
    {
        $sqlPath = base_path('bracktix.sql');
        $sql = File::get($sqlPath);

        try {
            $db = new \mysqli($data['db_host'], $data['db_username'], $data['db_password'], $data['db_name'], $data['db_port']);
            
            if ($db->connect_error) {
                return "Connection failed: " . $db->connect_error;
            }

            $multiQuery = $db->multi_query($sql);

            while ($db->more_results()) {
                $db->next_result();
            }

            $db->close();
        } catch (\Exception $e) {
            return "Database connection error: " . $e->getMessage();
        }

        return true;
    }
    protected function updateEnvFile($data)
    {
        $envPath = base_path('.env');
        $envContent = File::get($envPath);

        $envContent = preg_replace('/DB_HOST=.*/', 'DB_HOST=' . $data['db_host'], $envContent);
        $envContent = preg_replace('/DB_PORT=.*/', 'DB_PORT=' . $data['db_port'], $envContent);
        $envContent = preg_replace('/DB_DATABASE=.*/', 'DB_DATABASE=' . $data['db_name'], $envContent);
        $envContent = preg_replace('/DB_USERNAME=.*/', 'DB_USERNAME=' . $data['db_username'], $envContent);
        $envContent = preg_replace('/DB_PASSWORD=.*/', 'DB_PASSWORD=' . $data['db_password'], $envContent);

        File::put($envPath, $envContent);
    }



    /**
     * Display import page.
     */
    public function import()
    {
        return view('installation.import');
    }

    /**
     * Process database import.
     */
    public function importProcess(Request $request)
    {
        try {
            // Run migrations
            // Artisan::call('migrate:fresh', ['--force' => true]);
            
            // Import SQL file if needed
            if ($request->has('use_sql_file') && $request->use_sql_file) {
                $sqlPath = base_path('bracktix.sql');
                
                if (File::exists($sqlPath)) {
                    DB::unprepared(file_get_contents($sqlPath));
                } else {
                    return redirect()->back()->with('error', 'SQL file not found!');
                }
            }

            Artisan::call('db:seed', ['--force' => true]);
            
            // Clear cache
            Artisan::call('optimize:clear');

            return redirect()->route('installation.settings')->with('success', 'Database setup completed successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Database import failed: ' . $e->getMessage());
        }
    }

    /**
     * Display settings page.
     */
    public function settings()
    {
        return view('installation.settings');
    }

    /**
     * Save application settings.
     */
    public function settingsSave(Request $request)
    {
        $this->validateSettingsRequest($request);

        try {
            // Update app name in environment file
            $this->updateEnvironmentFile([
                'APP_NAME' => '"'.$request->app_name.'"',
                'APP_URL' => $request->app_url,
            ]);

            // Create admin user
            $user = User::create([
                'name' => $request->admin_name,
                'email' => $request->admin_email,
                'password' => Hash::make($request->admin_password),
                'account_verified_at' => now(),
            ]);

            // Assign admin role
            if (Schema::hasTable('roles')) {
                $user->assignRole('admin');
            }

            // Set application as installed
            $this->updateEnvironmentFile(['IS_INSTALLED' => 'true']);

            // Generate app key if not set
            if (env('APP_KEY') == '') {
                Artisan::call('key:generate', ['--force' => true]);
            }

            // Final optimizations
            Artisan::call('optimize:clear');
            Artisan::call('optimize');
            
            return redirect()->route('installation.complete')->with('success', 'Installation completed successfully!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to save settings: ' . $e->getMessage());
        }
    }

    /**
     * Display completed installation page.
     */
    public function complete()
    {
        if (!env('IS_INSTALLED')) {
            return redirect()->route('installation.welcome');
        }

        return view('installation.complete');
    }

    /**
     * Backward compatibility with original code
     */
    public function step6()
    {
        if (!env('IS_INSTALLED')) {
            return redirect()->route('installation.welcome');
        }
        
        return view('installation.complete');
    }

    /**
     * Validate environment configuration request.
     */
    private function validateEnvironmentRequest(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:50',
            'app_url' => 'required|url',
            'app_environment' => 'required|in:local,production,development,testing',
            'app_debug' => 'required|in:true,false',
        ]);
    }

    /**
     * Validate database configuration request.
     */
    private function validateDatabaseRequest(Request $request)
    {
        $request->validate([
            'db_host' => 'required|string',
            'db_port' => 'required|numeric',
            'db_name' => 'required|string',
            'db_username' => 'required|string',
            'db_password' => 'nullable|string',
        ]);
    }

    /**
     * Validate settings request.
     */
    private function validateSettingsRequest(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:50',
            'app_url' => 'required|url',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|max:255',
            'admin_password' => 'required|string|min:8|confirmed',
        ]);
    }

    /**
     * Check database connection.
     */
    private function checkDatabaseConnection($host, $port, $database, $username, $password)
    {
        $dsn = "mysql:host=$host;port=$port;dbname=$database";
        $connection = new PDO($dsn, $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        
        return $connection;
    }

    /**
     * Get contents of .env file.
     */
    private function getEnvContent()
    {
        if (file_exists($this->envPath)) {
            return file_get_contents($this->envPath);
        }

        if (file_exists($this->envExamplePath)) {
            return file_get_contents($this->envExamplePath);
        }

        throw new Exception("No .env or .env.example file found!");
    }

    /**
     * Update environment file contents.
     */
    private function updateEnvContents($envContents, $request)
    {
        $envContents = $this->setEnvValue($envContents, 'APP_NAME', '"'.$request->app_name.'"');
        $envContents = $this->setEnvValue($envContents, 'APP_URL', $request->app_url);
        $envContents = $this->setEnvValue($envContents, 'APP_ENV', $request->app_environment);
        $envContents = $this->setEnvValue($envContents, 'APP_DEBUG', $request->app_debug);
        
        return $envContents;
    }

    /**
     * Set a specific environment value in contents.
     */
    private function setEnvValue($envContents, $key, $value)
    {
        $pattern = "/^$key=.*/m";
        if (preg_match($pattern, $envContents)) {
            return preg_replace($pattern, "$key=$value", $envContents);
        }
        
        return $envContents . "\n$key=$value\n";
    }

    /**
     * Update environment file with an array of key-value pairs.
     */
    private function updateEnvironmentFile($data)
    {
        if (!file_exists($this->envPath)) {
            if (file_exists($this->envExamplePath)) {
                copy($this->envExamplePath, $this->envPath);
            } else {
                touch($this->envPath);
            }
        }

        $envContents = file_get_contents($this->envPath);

        foreach ($data as $key => $value) {
            $envContents = $this->setEnvValue($envContents, $key, $value);
        }

        file_put_contents($this->envPath, $envContents);
    }

    /**
     * Get system requirements.
     */
    private function getRequirements()
    {
        $phpVersion = phpversion();
        
        return [
            'php' => version_compare($phpVersion, $this->minPhpVersion, '>='),
            'pdo' => extension_loaded('pdo'),
            'mbstring' => extension_loaded('mbstring'),
            'tokenizer' => extension_loaded('tokenizer'),
            'xml' => extension_loaded('xml'),
            'curl' => extension_loaded('curl'),
            'zip' => extension_loaded('zip'),
            'gd' => extension_loaded('gd'),
            'fileinfo' => extension_loaded('fileinfo'),
            'openssl' => extension_loaded('openssl'),
        ];
    }

    /**
     * Get directory permissions.
     */
    private function getPermissions()
    {
        return [
            'storage' => is_writable(storage_path()),
            'bootstrap/cache' => is_writable(base_path('bootstrap/cache')),
            '.env' => is_writable(base_path('.env')) || is_writable(base_path()),
            'public' => is_writable(public_path()),
        ];
    }
}