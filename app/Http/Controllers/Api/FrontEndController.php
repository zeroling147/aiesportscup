<?php

namespace App\Http\Controllers\Api;

use App\Models\ContactUs;
use App\Models\Game;
use App\Models\Banner;
use App\Models\Region;
use Illuminate\Http\Request;
use Kreait\Firebase\Factory;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use App\Models\Blog;

class FrontEndController extends Controller
{
    public function getGames(Request $request)
    {
        $limit = $request->limit??10;
        $offset = $request->offset?? 0;

        $games = Game::limit($limit)->offset($offset)->get();
        if(count($games)>0)
        {
            foreach($games as $game)
            {
                $game['game_logo'] = getMedia($game->game_logo);
                $game['game_image'] = getMedia($game->game_image);
            }
            return response()->json(['status'=>200,'message'=>'Games fetch successfully','data'=>$games], 200 );

        }
        return response()->json(['status'=>200,'message'=>'Games not found','data'=>$games], 200 );

    }
    public function getRegions(Request $request)
    {
        $offset = (!empty($request->offset))?$request->offset:0;
        $limit = (!empty($request->limit))?$request->limit:6;
        $regions = $regions = Region::select(['id','name'])->offset($offset)->limit($limit)->get();
        if(!empty($regions))
        {
            return response()->json(['status'=>200,'message'=>'Fetch region data successfully','data'=>$regions], 200);
        }
        return response()->json(['status'=>200,'message'=>'Regions does not exist'], 200);


    }
    public function getBanners(Request $request)
    {
        $offset = (!empty($request->offset))?$request->offset:0;
        $limit = (!empty($request->limit))?$request->limit:6;
        $banners  = Banner::where('status',1)->offset($offset)->limit($limit)->get();
        if(!empty($banners))
        {
            foreach($banners as $banner)
            {
                $banner['image'] = getMedia($banner->image);
            }
            return response()->json(['status'=>200,'message'=>'Fetch successfully','data'=>$banners], 200);
        }
        return response()->json(['status'=>200,'message'=>'Regions does not exist'], 200);


    }
    public function getBlogs(Request $request)
    {
        $limit = $request->limit ?? 10;
        $offset = $request->offset ?? 0;
        $search = $request->search ?? null;

        $blog = new Blog();
        $blogs = $blog->getBlogs($offset, $limit, $search);
        
        if(count($blogs) > 0) {
            return response()->json([
                'status' => 200,
                'message' => 'Blogs fetched successfully',
                'data' => $blogs
            ], 200);
        }
        
        return response()->json([
            'status' => 200,
            'message' => 'No blogs found',
            'data' => []
        ], 200);
    }
    
    public function getBlogDetails(Request $request, $blogId)
    {
        $blog = new Blog();
        $blogData = $blog->blogDetails($blogId);
        
        if(!empty($blogData)) {
            return response()->json([
                'status' => 200,
                'message' => 'Blog details fetched successfully',
                'data' => $blogData
            ], 200);
        }
        
        return response()->json([
            'status' => 404,
            'message' => 'Blog not found',
            'data' => null
        ], 404);
    }
    public function sendPushNotification(Request $request)
    {
        $request->validate([
            'device_token' => 'required',
            'title' => 'required|string',
            'body' => 'required|string'
        ]);

        try {
            // Initialize Firebase Messaging inside the method

            // Initialize Firebase
            $factory = (new Factory)->withServiceAccount(base_path(env('FIREBASE_CREDENTIALS')));
            $messaging = $factory->createMessaging();

            // Get request data
            $deviceToken = $request->device_token;
            $title = $request->title;
            $body = $request->body;
            $data = $request->input('data', []);

            // Log token and title
            Log::info("Device Token: $deviceToken");
            Log::info("Title: $title, Body: $body");

            // Create Notification
            $notification = Notification::create($title, $body);

            // Create Cloud Message
            $message = CloudMessage::withTarget('token', $deviceToken)
                ->withNotification($notification)
                ->withData($data);

            // Send notification
            $response = $messaging->send($message);

            // Log Firebase response
            Log::info('FCM Response:', ['response' => $response]);

        // Log Firebase response

            return response()->json(['success' => true, 'message' => 'Notification sent successfully!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    public function contactUs(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required',
            'message'=>'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 400,
                'message' => $validator->errors()
            ], 200);
        }
        $contactUs = New ContactUs();
        $contactUs->name = $request->name;
        $contactUs->email = $request->email;
        $contactUs->message = $request->message;
        $contactUs->save();
        return response()->json(['status' => 200, 'message' => 'Message sent successfully']);

    }



}
