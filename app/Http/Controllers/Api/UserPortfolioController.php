<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\Package;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\CssSelector\Parser\Reader;

class UserPortfolioController extends Controller
{
    public function myPortfolio(Request $request)
    {
        $user = $request->user();
        $offset= !empty($request->offset)?$request->offset:0;
        $limit= !empty($request->limit)?$request->limit:6;
        $portfolios = Portfolio::where('user_id',$user->id)->limit($limit)->offset($offset)->get();
        if(!empty($portfolios))
        {
            foreach($portfolios as $portfolio)
            {
                $portfolio['media'] = (!empty($portfolio->media))?asset($portfolio->media):"";
                $portfolio['thumbnail'] = ($portfolio['media_type']==2)?getMedia($portfolio->thumbnail):null;
            }
            return response()->json(['status'=>200,'message'=>'My Portfolio fetch successfully','data'=>$portfolios], 200);
        }
        return response()->json(['status'=>400,'message'=>'My Port folio not found '], 200);
    }
    public function usersPortfolio(Request $request)
    {
        $user = $request->user();
        $user_id = $request->user_id;
        if(empty($user_id))
        {
            $user_id = $user->id;
        }
        $offset= !empty($request->offset)?$request->offset:0;
        $limit= !empty($request->limit)?$request->limit:6;
        $portfolios = Portfolio::where('user_id',$user_id)->limit($limit)->offset($offset)->get();
        if(!empty($portfolios))
        {
            foreach($portfolios as $portfolio)
            {
                $portfolio['media'] = (!empty($portfolio->media))?asset($portfolio->media):"";
                $portfolio['thumbnail'] = ($portfolio['media_type']==2)?getMedia($portfolio->thumbnail):null;
            }
            return response()->json(['status'=>200,'message'=>'users Portfolio fetch successfully','data'=>$portfolios], 200);
        }
        return response()->json(['status'=>400,'message'=>'User Port folio not found '], 200);
    }
    public function createPortfolio(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'=>'required',
            'media'=>'required'
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $user = $request->user();
        $userpackage  = $user->package;

        $portfolio = Portfolio::where('user_id',$user->id)->count();
        
        if($portfolio>=$userpackage->portfolio_media)
        {
            return response()->json(['status'=>400,'message'=>'Your portfolio limit is exceeded upgrade plan to create more portfolios.'], 200);
        }
        $user = $request->user();

        $portfolio = New Portfolio();
        $portfolio->user_id = $user->id;
        $portfolio->title = $request->title;
        $portfolio->description = $request->description;
        $portfolio->media_type = $request->media_type??0;
        $portfolio->link = str_replace(' ', '-', strtolower($request->title))."-".date("His");
        $media = $request->file('media');
        if(!empty($media))
        {
            $portfolio->media = storeMedia($media,'portfolio_media');
        }
        $thumbnail = $request->file('thumbnail');
        if(!empty($thumbnail))
        {
            $portfolio->thumbnail = storeMedia($thumbnail,'portfolio_thumbnail');
        }
        $portfolio->save();
        $portfoliodetails = $portfolio->portfolioDetails($portfolio->id);
        return response()->json(['status'=>200,'message'=>'Portfolio is added Successfully','data'=>$portfoliodetails], 200);
    }
    public function getPortFolioByUserId(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id'=>'required',
        ]);
        if($validator->fails()){
            return response()->json(['validation_error'=>$validator->errors()], 200);
        }
        $user_id = $request->user_id;
        $limit = $request->limit??10;
        $offset = $request->offset??0;

        $portfolioimages = Portfolio::where(['user_id'=>$user_id,'media_type'=>1])->limit($limit)->offset($offset)->get();
        $data['image'] = (!empty($portfolioimages) && count($portfolioimages)>0)? $this->arrangportfolios($portfolioimages):$portfolioimages;
        $portfoliovideos = Portfolio::where(['user_id'=>$user_id,'media_type'=>2])->limit($limit)->offset($offset)->get();
        $data['videos'] = (!empty($portfoliovideos) && count($portfoliovideos)>0)? $this->arrangportfolios($portfoliovideos):$portfoliovideos;

        return response()->json(['status'=>200,'message'=>"Portfolio data fetch successfully",'data'=>$data], 200);
    }
    public function arrangportfolios($portfolios)
    {
            foreach($portfolios as $portfolio)
            {
                $portfolio['media'] = getMedia($portfolio->media);
                $portfolio['thumbnail'] = ($portfolio['media_type']==2)?getMedia($portfolio->thumbnail):null;
            }
            return $portfolios;

    }
    public function deletePortfolio(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'portfolio_id'=>'required',

        ]);
        if($validator->fails()){
            return response()->json(['status'=>400,'validation_error'=>$validator->errors()], 200);
        }
        $portfolio_id  =$request->portfolio_id;
        $user = $request->user();
        $portfolio= Portfolio::find($portfolio_id);
        if(empty($portfolio))
        {
            return response()->json(['status'=>400,'message'=>'portfolio not found'], 200);

        }
        if($portfolio->user_id==$user->id)
        {
            $portfolio->delete();
            return response()->json(['status'=>200,'message'=>"Portfolio is deleted"], 200);
        }
        return response()->json(['status'=>401,'message'=>"Un Authenticated"], 200);
    }
    public function updateportfolio(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'portfolio_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['validation_error' => $validator->errors()], 200);
        }
        $portfolio_id = $request->portfolio_id;
        $user = $request->user();
        $portfolio = Portfolio::find($portfolio_id);
        if (empty($portfolio)) {
            return response()->json(['status' => 400, 'message' => 'Portfolio not found'], 200);
        }
        if ($portfolio->user_id != $user->id) {
            return response()->json(['status' => 400, 'message' => 'Unauthorized'], 200);
        }
        $updateData = $request->except(['_token', 'portfolio_id']);

        $media = $request->file('media');
        if (!empty($media)) {
            $updateData['media'] = storeMedia($media, 'portfolio_media');
        }

        Portfolio::where('id', $portfolio_id)->update($updateData);
        return response()->json(['status' => 200, 'message' => 'Portfolio updated successfully'], 200);
    }

}
