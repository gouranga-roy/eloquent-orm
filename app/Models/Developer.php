<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Developer extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'birth_year',
        'bangla',
        'english',
        'math',
        'science',
        'social_sce',
        'relation',
        'status'
    ];

    protected $hidden = ['first_name', 'last_name', 'created_at', 'updated_at'];

    protected $appends = ['full_name', 'total_marks', 'time_ago'];

    public function getFullNameAttribute() {
        $fullName = $this->first_name . ' ' . $this->last_name;
        return $fullName;
    }

    public function getTotalMarksAttribute() {
        $marks = $this->bangla + $this->english + $this->bangla + $this->math + $this->science + $this->social_sce + + $this->relation;             
        return  $marks;
    }



    // Add data function
    public function fullName() {
        $fullName = $this->first_name . ' ' . $this->last_name;
        return $fullName;
    }

    public function totalMark() {
        $marks = $this->bangla + $this->english + $this->bangla + $this->math + $this->science + $this->social_sce + + $this->relation;
        return  $marks;
    }



    function getTimeAgoAttribute() {
        $time_ago = $this -> created_at;
        $time = is_numeric($time_ago) ? $time_ago : strtotime($time_ago);
        $diff = time() - $time;

        if ($diff < 60) {
            return "Just now";
        } elseif ($diff < 3600) {
            $mins = floor($diff / 60);
            return $mins == 1 ? "1 min ago" : "$mins mins ago";
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours == 1 ? "1 hour ago" : "$hours hours ago";
        } elseif ($diff < 172800) {
            // Yesterday
            return "Yesterday at " . date("g:i A", $time);
        } elseif ($diff < 604800) {
            // Within the last week
            return date("l \\a\\t g:i A", $time); // Example: Monday at 5:30 PM
        } elseif (date("Y", $time) == date("Y")) {
            // Within this year
            return date("M j \\a\\t g:i A", $time); // Example: Aug 10 at 5:30 PM
        } else {
            // Older than this year
            return date("M j, Y \\a\\t g:i A", $time); // Example: Aug 10, 2023 at 5:30 PM
        }
    }
   
}
