<?php

namespace LaravelVisitorAnalytics\LaravelVisitorAnalytics\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    public $timestamps = false; 
    protected $fillable = ['user_id', 'ip_address', 'user_agent', 'url', 'method','device','platform','browser'];
}
