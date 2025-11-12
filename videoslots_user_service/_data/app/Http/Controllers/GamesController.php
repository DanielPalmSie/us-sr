<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MicroGames;
use App\Models\GameTagCon;

class GamesController extends Controller
{
    protected $mg;

    public function __construct(){
        $this->mg = phive('MicroGames');
    }

    public function request(Request $request){

        $games = $this->mg->getAllGames('', '*', "device_type = 'flash'", true);

//        $games = collect($games);

        $filter = $this->filter($request->all());

        return array($filter);
    }

    public function filter($data){


        $query = MicroGames::query();

        if(!empty($data['name'])){
            $query->where("game_name", "like", "%{$data['name']}%");
        }


        if(!empty($data['providers'])){
            $query->whereIn('operator', $data['providers']);
        }

        if(!empty($data['types'])){
            $query->whereIn('tag', $data['types']);
        }

        if(!empty($data['lines'])){
            $query->whereIn('num_lines', $data['lines']);
        }

        if(!empty($data['features'])){
            $features = GameTagCon::whereIn('tag_id', $data['features'])->whereIn('tag_id', $initial_collection->pluck('id')->toArray())->groupBy('game_id')->get();
            if($features){
                $ids = $features->pluck('game_id')->toArray();
                $initial_collection = $initial_collection->whereIn('id', $ids);
            }
        }

        $games = $query->get();

        return $games;


    }
}
