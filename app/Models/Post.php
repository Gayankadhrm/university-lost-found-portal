<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $guarded = [];

   
    public function getWhatsappLinkAttribute()
    {
        
        $number = preg_replace('/[^0-9]/', '', $this->phone);

        
        if (substr($number, 0, 1) === '0') {
            return '94' . substr($number, 1);
        }

       
        if (substr($number, 0, 2) !== '94') {
            return '94' . $number;
        }

        return $number;
    }
}
